<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\PneadmCourseSurveyLink;
use App\Models\SurveyResponse;
use App\Models\SurveySetting;
use App\Services\NativeSurveyDuplicateGuard;
use App\Services\NativeSurveySubmissionService;
use App\Support\SurveyAvatarPresets;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExternalSurveyGateController extends Controller
{
    private const REC_SESSION_PREFIX = 'native_survey_recommendation.';

    public const PREFILL_SESSION_PREFIX = 'survey_gate_prefill.';

    /**
     * Imię i e-mail z formularza rejestracji zaświadczenia, żeby ankieta i rekomendacja były uzupełnione.
     */
    public static function rememberRespondent(string $token, string $email, string $name): void
    {
        $token = strtolower(trim($token));
        if ($token === '') {
            return;
        }

        session([
            self::PREFILL_SESSION_PREFIX.$token => [
                'email' => strtolower(trim($email)),
                'name' => trim($name),
                'created_at' => now()->timestamp,
            ],
        ]);
    }

    public function __construct(
        private readonly NativeSurveyDuplicateGuard $duplicateGuard,
    ) {}

    /**
     * Bramka ankiet — external redirect albo formularz natywny.
     */
    public function visit(Request $request, string $token): RedirectResponse|View
    {
        $link = $this->findLink($token);

        if (! $link->isAvailableNow()) {
            return view('survey-gate-unavailable', [
                'surveyTitle' => $link->title,
                'opensAt' => $link->opens_at,
                'closesAt' => $link->closes_at,
                'active' => $link->is_active,
            ]);
        }

        if ($link->isNative()) {
            return $this->showNativeForm($request, $link);
        }

        $destination = trim((string) ($link->url ?? ''));
        if ($destination === '' || ! filter_var($destination, FILTER_VALIDATE_URL)) {
            abort(503, 'Konfiguracja ankiety jest niekompletna.');
        }

        return redirect()->away($destination);
    }

    public function submit(Request $request, string $token, NativeSurveySubmissionService $submissionService): RedirectResponse
    {
        $link = $this->findLink($token);

        if (! $link->isAvailableNow() || ! $link->isNative()) {
            return redirect()->route('survey.gate.visit', ['token' => $token]);
        }

        $survey = $link->survey;
        if (! $survey) {
            abort(503, 'Ankieta natywna nie jest jeszcze przygotowana.');
        }

        if (filled($request->input('website'))) {
            return redirect()->route('survey.gate.thanks', ['token' => $token]);
        }

        $identity = $this->resolveIdentity($request, $link);

        if (! $link->is_anonymous && blank($identity['respondent_email'] ?? null) && blank($identity['respondent_id'] ?? null)) {
            throw ValidationException::withMessages([
                'respondent_email' => 'Podaj adres e-mail, abyśmy mogli powiązać odpowiedź z uczestnictwem.',
            ]);
        }

        if ($this->duplicateGuard->shouldBlockSubmit($request, $link, $survey, $identity)) {
            if (! $link->is_anonymous && $this->duplicateGuard->hasHardDuplicate($survey, $identity)) {
                throw ValidationException::withMessages([
                    'respondent_email' => 'Dla tego adresu e-mail / konta ankieta została już wypełniona.',
                ]);
            }

            return redirect()->route('survey.gate.already', ['token' => $token]);
        }

        $response = $submissionService->submit(
            $survey,
            (array) $request->input('answers', []),
            $identity,
        );

        $this->duplicateGuard->queueSoftCookie((int) $survey->id);
        $this->putRecommendationSession($token, $response);

        return redirect()->route('survey.gate.recommend', ['token' => $token]);
    }

    public function already(string $token): View
    {
        $link = $this->findLink($token);

        return view('survey-already-submitted', [
            'surveyTitle' => $link->title ?: 'Ankieta',
            'isAnonymous' => (bool) $link->is_anonymous,
        ]);
    }

    public function recommend(string $token): RedirectResponse|View
    {
        $link = $this->findLink($token);
        $ctx = $this->getRecommendationSession($token);

        if (! $ctx) {
            return redirect()->route('survey.gate.thanks', ['token' => $token]);
        }

        $user = Auth::user();
        $prefillName = $ctx['prefill_name']
            ?: trim(collect([$user?->first_name ?? null, $user?->last_name ?? null])->filter()->implode(' '));

        $course = Course::query()->find($link->course_id);
        $enabledAvatars = SurveySetting::getSettings()->enabledAvatarPresets();

        return view('survey-recommendation', [
            'link' => $link,
            'token' => $link->public_token,
            'surveyTitle' => $link->title ?: 'Ankieta',
            'courseTitle' => $course?->title
                ? strip_tags(html_entity_decode($course->title, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                : null,
            'prefillName' => $prefillName,
            'avatarPresetsByGroup' => SurveyAvatarPresets::optionsByGroup($enabledAvatars),
            'defaultAvatarPreset' => SurveyAvatarPresets::defaultKeyAmong($enabledAvatars),
        ]);
    }

    public function submitRecommendation(
        Request $request,
        string $token,
        NativeSurveySubmissionService $submissionService,
    ): RedirectResponse {
        $link = $this->findLink($token);
        $ctx = $this->getRecommendationSession($token);

        if (! $ctx) {
            return redirect()->route('survey.gate.thanks', ['token' => $token]);
        }

        $survey = $link->survey;
        $response = SurveyResponse::query()->find($ctx['response_id'] ?? 0);

        if (! $survey || ! $response) {
            $this->forgetRecommendationSession($token);

            return redirect()->route('survey.gate.thanks', ['token' => $token]);
        }

        if (filled($request->input('website'))) {
            $this->forgetRecommendationSession($token);

            return redirect()->route('survey.gate.thanks', ['token' => $token, 'rec' => 1]);
        }

        $enabledAvatars = SurveySetting::getSettings()->enabledAvatarPresets();

        $request->merge([
            'avatar_mode' => $request->hasFile('avatar') ? 'upload' : 'preset',
        ]);

        $request->validate([
            'quote' => ['required', 'string', 'max:1000'],
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'author_city' => ['nullable', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'avatar_mode' => ['nullable', Rule::in(['preset', 'upload'])],
            'avatar_preset' => ['nullable', 'string', Rule::in(array_merge($enabledAvatars, [SurveyAvatarPresets::NONE]))],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'quote.required' => 'Napisz krótką rekomendację — to najważniejsze pole.',
            'author_name.required' => 'Podaj imię i nazwisko (lub imię), które możemy pokazać przy opinii.',
            'rating.required' => 'Wybierz ocenę ogólną (liczbę gwiazdek).',
            'avatar.image' => 'Awatar musi być obrazem (JPG, PNG lub WebP).',
            'avatar.max' => 'Awatar może mieć maksymalnie 2 MB.',
        ]);

        // Wariant B: wysłanie formularza = zgoda na publikację (po moderacji w adm).
        $submissionService->storeTestimonial(
            $survey,
            $response,
            [
                'quote' => $request->input('quote'),
                'author_name' => $request->input('author_name'),
                'author_role' => $request->input('author_role'),
                'author_city' => $request->input('author_city'),
                'rating' => $request->input('rating'),
                'publish_consent' => true,
                'avatar_mode' => $request->input('avatar_mode', 'preset'),
                'avatar_preset' => $request->input('avatar_preset', SurveyAvatarPresets::NONE),
            ],
            $request->file('avatar'),
        );

        $this->forgetRecommendationSession($token);

        return redirect()->route('survey.gate.thanks', ['token' => $token, 'rec' => 1]);
    }

    public function skipRecommendation(string $token): RedirectResponse
    {
        $this->forgetRecommendationSession($token);

        return redirect()->route('survey.gate.thanks', ['token' => $token]);
    }

    public function thanks(Request $request, string $token): View
    {
        $link = $this->findLink($token);

        return view('survey-native-thanks', [
            'surveyTitle' => $link->title ?: 'Ankieta',
            'sharedRecommendation' => $request->boolean('rec'),
        ]);
    }

    private function findLink(string $token): PneadmCourseSurveyLink
    {
        $normalized = strtolower(trim($token));
        $link = PneadmCourseSurveyLink::query()
            ->where('public_token', $normalized)
            ->first();

        if (! $link) {
            abort(404);
        }

        return $link;
    }

    private function showNativeForm(Request $request, PneadmCourseSurveyLink $link): View
    {
        $survey = $link->survey()->with('questions')->first();
        if (! $survey || $survey->questions->isEmpty()) {
            abort(503, 'Ankieta natywna nie jest jeszcze przygotowana. Spróbuj później lub skontaktuj się z organizatorem.');
        }

        $identityHint = $this->resolveIdentity($request, $link);
        if ($this->duplicateGuard->shouldBlockForm($request, $link, $survey, $identityHint)) {
            return view('survey-already-submitted', [
                'surveyTitle' => $link->title ?: ($survey->title ?? 'Ankieta'),
                'isAnonymous' => (bool) $link->is_anonymous,
            ]);
        }

        $user = Auth::user();
        $fromRegistration = $this->registrationPrefill((string) $link->public_token);
        $accountEmail = $user?->email ? strtolower(trim((string) $user->email)) : null;
        $prefillEmail = $accountEmail;
        if ($prefillEmail === null && ! $link->is_anonymous && filled($fromRegistration['email'] ?? null)) {
            $prefillEmail = strtolower(trim((string) $fromRegistration['email']));
        }
        $prefillName = trim(collect([$user?->first_name ?? null, $user?->last_name ?? null])->filter()->implode(' '));
        if ($prefillName === '' && filled($fromRegistration['name'] ?? null)) {
            $prefillName = trim((string) $fromRegistration['name']);
        }
        $course = Course::query()->find($link->course_id);
        $questions = $survey->questions->where('question_type', '!=', 'testimonial')->values();
        $usesAccountEmail = ! (bool) $link->is_anonymous && filled($accountEmail);

        return view('survey-native-form', [
            'link' => $link,
            'survey' => $survey,
            'course' => $course,
            'questions' => $questions,
            'isAnonymous' => (bool) $link->is_anonymous,
            'usesAccountEmail' => $usesAccountEmail,
            'prefillEmail' => $prefillEmail,
            'prefillName' => $prefillName,
            'token' => $link->public_token,
        ]);
    }

    private function putRecommendationSession(string $token, SurveyResponse $response): void
    {
        $user = Auth::user();
        $prefillName = trim(collect([$user?->first_name ?? null, $user?->last_name ?? null])->filter()->implode(' '));
        if ($prefillName === '') {
            $prefillName = trim((string) ($this->registrationPrefill($token)['name'] ?? ''));
        }

        session([
            self::REC_SESSION_PREFIX.strtolower(trim($token)) => [
                'response_id' => $response->id,
                'survey_id' => $response->survey_id,
                'prefill_name' => $prefillName,
                'created_at' => now()->timestamp,
            ],
        ]);
    }

    /**
     * @return array{response_id: int, survey_id: int, prefill_name?: string, created_at?: int}|null
     */
    private function getRecommendationSession(string $token): ?array
    {
        $key = self::REC_SESSION_PREFIX.strtolower(trim($token));
        $ctx = session($key);

        if (! is_array($ctx) || empty($ctx['response_id'])) {
            return null;
        }

        // Sesja ważna 2 godziny
        if (! empty($ctx['created_at']) && (now()->timestamp - (int) $ctx['created_at']) > 7200) {
            session()->forget($key);

            return null;
        }

        return $ctx;
    }

    /**
     * @return array{email?: string, name?: string, created_at?: int}|null
     */
    private function registrationPrefill(string $token): ?array
    {
        $key = self::PREFILL_SESSION_PREFIX.strtolower(trim($token));
        $ctx = session($key);

        if (! is_array($ctx)) {
            return null;
        }

        if (! empty($ctx['created_at']) && (now()->timestamp - (int) $ctx['created_at']) > 7200) {
            session()->forget($key);

            return null;
        }

        return $ctx;
    }

    private function forgetRecommendationSession(string $token): void
    {
        session()->forget(self::REC_SESSION_PREFIX.strtolower(trim($token)));
    }

    /**
     * @return array{respondent_id: ?string, participant_id: ?int, respondent_email: ?string}
     */
    private function resolveIdentity(Request $request, PneadmCourseSurveyLink $link): array
    {
        if ($link->is_anonymous) {
            return [
                'respondent_id' => null,
                'participant_id' => null,
                'respondent_email' => null,
            ];
        }

        $fromRequest = strtolower(trim((string) $request->input('respondent_email', '')));
        $fromAccount = Auth::user()?->email
            ? strtolower(trim((string) Auth::user()->email))
            : '';
        // Zalogowany: zawsze e-mail z konta (ignoruj ewentualne podmienie w POST).
        $email = $fromAccount !== '' ? $fromAccount : $fromRequest;
        $participantId = null;

        if ($email !== '') {
            $participantId = Participant::query()
                ->where('course_id', $link->course_id)
                ->whereRaw('LOWER(email) = ?', [$email])
                ->value('id');
        }

        return [
            'respondent_id' => $email !== '' ? $email : (Auth::id() ? 'user:'.Auth::id() : null),
            'participant_id' => $participantId ? (int) $participantId : null,
            'respondent_email' => $email !== '' ? $email : null,
        ];
    }
}
