<?php

namespace App\Support;

use App\Models\ClosedTrainingCase;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Linki kalendarza Google / plik .ics (Apple) dla ustalonego terminu sprawy w panelu trenera.
 * Treść zbliżona do maili ze sprawy w ADM (CourseCalendarEventBuilder::caseEmail*).
 */
class TrainerCaseCalendarEvent
{
    public function __construct(
        private readonly ClosedTrainingCase $case,
        private readonly Carbon $start,
        private readonly Carbon $end,
        private readonly ?Course $course = null,
        private readonly ?Instructor $instructor = null,
        private readonly ?string $place = null,
    ) {}

    public static function for(ClosedTrainingCase $case): ?self
    {
        $course = Course::query()
            ->where('closed_training_case_id', $case->id)
            ->whereNull('deleted_at')
            ->first();

        $start = null;
        $end = null;

        if ($course?->start_date) {
            $start = $course->start_date->copy();
            $end = $course->end_date
                ? $course->end_date->copy()
                : $course->start_date->copy()->addHours(2);
        } elseif ($case->start_date) {
            $start = $case->start_date->copy();
            $end = $case->end_date
                ? $case->end_date->copy()
                : $case->start_date->copy()->addHours(2);
        }

        if ($start === null) {
            return null;
        }

        if ($end->lessThanOrEqualTo($start)) {
            $end = $start->copy()->addHours(2);
        }

        $instructor = null;
        $instructorId = $course?->instructor_id ?? $case->instructor_id;
        if ($instructorId) {
            $instructor = Instructor::query()->find($instructorId);
        }

        $place = null;
        if ($course && strtolower((string) $course->type) === 'offline') {
            $place = self::placeForCourse((int) $course->id);
        }

        return new self($case, $start, $end, $course, $instructor, $place);
    }

    public function googleUrl(): string
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => $this->title(),
            'dates' => $this->templateDatesString(),
            'details' => $this->description(),
            'ctz' => $this->timezone(),
        ];

        if ($this->place !== null && $this->isOffline()) {
            $params['location'] = $this->place;
        }

        return 'https://calendar.google.com/calendar/render?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    public function toIcs(): string
    {
        $uid = $this->course
            ? 'course-'.$this->course->id.'@pnedu.pl'
            : 'closed-training-case-'.$this->case->id.'@pnedu.pl';

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//PNE//Szkolenie//PL',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$uid,
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$this->zonedStart()->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$this->zonedEnd()->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$this->icsEscape($this->title()),
        ];

        $description = $this->description();
        if ($description !== '') {
            $lines[] = 'DESCRIPTION:'.$this->icsEscape($description);
        }

        if ($this->place !== null && $this->isOffline()) {
            $lines[] = 'LOCATION:'.$this->icsEscape($this->place);
        }

        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", array_map($this->foldIcsLine(...), $lines))."\r\n";
    }

    public function filename(): string
    {
        if ($this->course) {
            return 'szkolenie-'.$this->course->id.'.ics';
        }

        return 'sprawa-'.$this->case->id.'.ics';
    }

    private function title(): string
    {
        $title = $this->plainTitle() ?: 'Szkolenie';

        if ($this->instructor) {
            $name = trim((string) $this->instructor->full_name);
            if ($name !== '') {
                $title .= ' ['.$name.']';
            }
        }

        return $title;
    }

    private function plainTitle(): string
    {
        if ($this->course) {
            $title = strip_tags(html_entity_decode((string) ($this->course->title ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $title = trim(preg_replace('/\s+/u', ' ', $title) ?? '');
            if ($title !== '') {
                return $title;
            }
        }

        return trim((string) $this->case->topic);
    }

    private function description(): string
    {
        $lines = [
            'Szkolenie: '.($this->plainTitle() ?: 'Szkolenie'),
            'Termin: '.$this->scheduleLabel(),
        ];

        $institution = trim((string) $this->case->institution);
        if ($institution !== '') {
            $lines[] = 'Placówka: '.$institution;
        }

        if ($this->isOffline() && $this->place !== null) {
            $lines[] = 'Miejsce: '.$this->place;
        }

        $contact = $this->contactLines();
        if ($contact !== []) {
            $lines[] = '';
            $lines[] = 'Kontakt:';
            array_push($lines, ...$contact);
        }

        return implode("\n", $lines);
    }

    /**
     * @return list<string>
     */
    private function contactLines(): array
    {
        $lines = [];
        $name = trim((string) $this->case->contact_name);
        if ($name !== '') {
            $lines[] = 'Osoba: '.$name;
        }

        $phone = PhoneDisplay::format($this->case->contact_phone);
        if ($phone !== '') {
            $lines[] = 'Telefon: '.$phone;
        }

        $email = trim((string) $this->case->contact_email);
        if ($email !== '') {
            $lines[] = 'E-mail: '.$email;
        }

        return $lines;
    }

    private function scheduleLabel(): string
    {
        $start = $this->zonedStart();
        $label = $start->format('d.m.Y').' r., godz. '.$start->format('H:i');
        $end = $this->zonedEnd();

        if ($start->isSameDay($end)) {
            if ($end->format('H:i') !== $start->format('H:i')) {
                $label .= '–'.$end->format('H:i');
            }
        } else {
            $label .= ' – '.$end->format('d.m.Y').' r., godz. '.$end->format('H:i');
        }

        return $label;
    }

    private function templateDatesString(): string
    {
        return $this->zonedStart()->format('Ymd\THis').'/'.$this->zonedEnd()->format('Ymd\THis');
    }

    private function timezone(): string
    {
        return (string) config('app.timezone', 'Europe/Warsaw');
    }

    private function zonedStart(): Carbon
    {
        return $this->start->copy()->timezone($this->timezone());
    }

    private function zonedEnd(): Carbon
    {
        return $this->end->copy()->timezone($this->timezone());
    }

    private function isOffline(): bool
    {
        if ($this->course) {
            return strtolower((string) $this->course->type) === 'offline';
        }

        return $this->case->preferred_format === 'onsite';
    }

    private static function placeForCourse(int $courseId): ?string
    {
        $location = DB::connection('pneadm')
            ->table('course_locations')
            ->where('course_id', $courseId)
            ->whereNull('deleted_at')
            ->first();

        if ($location === null) {
            return null;
        }

        $parts = array_values(array_filter([
            trim((string) ($location->location_name ?? '')),
            trim((string) ($location->address ?? '')),
            trim(trim((string) ($location->postal_code ?? '')).' '.trim((string) ($location->post_office ?? ''))),
        ], static fn (string $part): bool => $part !== ''));

        return $parts === [] ? null : implode(', ', $parts);
    }

    private function icsEscape(string $value): string
    {
        return str_replace(
            ['\\', "\r\n", "\n", "\r", ';', ','],
            ['\\\\', '\\n', '\\n', '', '\\;', '\\,'],
            $value
        );
    }

    private function foldIcsLine(string $line): string
    {
        $limit = 75;
        if (strlen($line) <= $limit) {
            return $line;
        }

        $parts = [];
        $offset = 0;
        $length = strlen($line);
        $first = true;

        while ($offset < $length) {
            $chunkLimit = $first ? $limit : $limit - 1;
            $take = min($chunkLimit, $length - $offset);
            if ($offset + $take < $length) {
                while ($take > 1 && (ord($line[$offset + $take]) & 0xC0) === 0x80) {
                    $take--;
                }
            }

            $chunk = substr($line, $offset, $take);
            $parts[] = $first ? $chunk : ' '.$chunk;
            $offset += $take;
            $first = false;
        }

        return implode("\r\n", $parts);
    }
}
