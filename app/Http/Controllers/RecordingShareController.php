<?php

namespace App\Http\Controllers;

use App\Models\CourseRecordingShareLink;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RecordingShareController extends Controller
{
    public function show(Request $request, string $token): View
    {
        $link = $this->findLink($token);
        $denial = $this->denial($link);

        if ($denial !== null) {
            return view('recording-share.unavailable', $this->viewContext($link, [
                'message' => $denial,
            ]));
        }

        if ($link->hasPassword() && ! $this->unlocked($request, $link)) {
            return view('recording-share.gate', $this->viewContext($link, [
                'token' => $token,
            ]));
        }

        return view('recording-share.player', $this->viewContext($link, [
            'token' => $token,
            'videos' => $link->course->videos,
            'playUrl' => route('recording-share.play', ['token' => $token]),
        ]));
    }

    public function unlock(Request $request, string $token): View|\Illuminate\Http\RedirectResponse
    {
        $link = $this->findLink($token);
        $denial = $this->denial($link);

        if ($denial !== null) {
            return view('recording-share.unavailable', $this->viewContext($link, [
                'message' => $denial,
            ]));
        }

        if (! $link->hasPassword()) {
            return redirect()->route('recording-share.show', ['token' => $token]);
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'max:100'],
        ], [
            'password.required' => 'Wpisz hasło.',
        ]);

        if (! Hash::check($data['password'], (string) $link->password_hash)) {
            return redirect()
                ->route('recording-share.show', ['token' => $token])
                ->withErrors(['password' => 'Hasło jest nieprawidłowe.']);
        }

        $request->session()->put($this->sessionKey($link), true);

        return redirect()->route('recording-share.show', ['token' => $token]);
    }

    public function play(Request $request, string $token): Response
    {
        $link = $this->findLink($token);

        if ($this->denial($link) !== null) {
            abort(403);
        }

        if ($link->hasPassword() && ! $this->unlocked($request, $link)) {
            abort(403);
        }

        CourseRecordingShareLink::query()->whereKey($link->id)->update([
            'play_count' => DB::raw('play_count + 1'),
            'last_played_at' => now(),
        ]);

        return response()->noContent();
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function viewContext(CourseRecordingShareLink $link, array $extra = []): array
    {
        return array_merge([
            'courseTitle' => $link->course?->plainTitle('Szkolenie') ?? 'Szkolenie',
            'schoolName' => trim((string) $link->school_name),
            'expiresOn' => $link->expires_on?->format('d.m.Y') ?? '',
        ], $extra);
    }

    private function findLink(string $token): CourseRecordingShareLink
    {
        $link = CourseRecordingShareLink::query()
            ->where('token', $token)
            ->with(['course.videos'])
            ->first();

        if ($link === null || $link->course === null || $link->course->getAttribute('deleted_at') !== null) {
            abort(404);
        }

        return $link;
    }

    private function denial(CourseRecordingShareLink $link): ?string
    {
        if ($link->isRevoked()) {
            return 'Ten link został wyłączony.';
        }

        if ($link->isExpired()) {
            return 'Link stracił ważność '.$link->expires_on?->format('d.m.Y').'.';
        }

        if ($link->course->videos->isEmpty()) {
            return 'Nagranie nie jest jeszcze dostępne.';
        }

        return null;
    }

    private function unlocked(Request $request, CourseRecordingShareLink $link): bool
    {
        return (bool) $request->session()->get($this->sessionKey($link));
    }

    private function sessionKey(CourseRecordingShareLink $link): string
    {
        return 'recording_share_unlocked_'.$link->id;
    }
}
