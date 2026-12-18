<?php

namespace Tests\Unit;

use App\Models\ClosedTrainingCase;
use App\Support\TrainerCaseCalendarEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TrainerCaseCalendarEventTest extends TestCase
{
    private ?int $caseId = null;

    private ?int $courseId = null;

    private ?int $instructorId = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::connection('pneadm')->hasTable('closed_training_cases')
            || ! Schema::connection('pneadm')->hasTable('courses')
            || ! Schema::connection('pneadm')->hasTable('instructors')) {
            $this->markTestSkipped('Brak tabel spraw / szkoleń / instruktorów w bazie pneadm.');
        }
    }

    protected function tearDown(): void
    {
        if ($this->courseId !== null) {
            DB::connection('pneadm')->table('courses')->where('id', $this->courseId)->update([
                'closed_training_case_id' => null,
            ]);
            DB::connection('pneadm')->table('courses')->where('id', $this->courseId)->delete();
        }

        if ($this->caseId !== null) {
            DB::connection('pneadm')->table('closed_training_cases')->where('id', $this->caseId)->delete();
        }

        if ($this->instructorId !== null) {
            DB::connection('pneadm')->table('instructors')->where('id', $this->instructorId)->delete();
        }

        parent::tearDown();
    }

    public function test_builds_google_and_ics_from_linked_course_date(): void
    {
        $this->instructorId = (int) DB::connection('pneadm')->table('instructors')->insertGetId([
            'first_name' => 'Ewa',
            'last_name' => 'Kalendarz',
            'email' => 'kalendarz-'.uniqid().'@example.test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->caseId = (int) DB::connection('pneadm')->table('closed_training_cases')->insertGetId([
            'source' => 'manual',
            'status' => 'new',
            'topic' => 'Temat sprawy kalendarza',
            'contact_name' => 'Dyrektor Test',
            'contact_email' => 'dyrektor@example.test',
            'contact_phone' => '501654274',
            'institution' => 'SP Testowa',
            'message' => 'test',
            'instructor_id' => $this->instructorId,
            'start_date' => '2026-03-01 09:00:00',
            'schedule_time_known' => 1,
            'inquired_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->courseId = (int) DB::connection('pneadm')->table('courses')->insertGetId([
            'title' => 'Szkolenie kalendarzowe',
            'description' => 'Opis',
            'start_date' => '2026-03-20 11:00:00',
            'end_date' => '2026-03-20 13:00:00',
            'is_paid' => true,
            'type' => 'online',
            'category' => 'closed',
            'is_active' => true,
            'instructor_id' => $this->instructorId,
            'closed_training_case_id' => $this->caseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $case = ClosedTrainingCase::query()->findOrFail($this->caseId);
        $event = TrainerCaseCalendarEvent::for($case);

        $this->assertNotNull($event);
        $google = $event->googleUrl();
        $this->assertStringContainsString('calendar.google.com/calendar/render?action=TEMPLATE', $google);
        $this->assertStringContainsString(rawurlencode('Szkolenie kalendarzowe [Ewa Kalendarz]'), $google);
        $this->assertStringContainsString('20260320T110000', $google);

        $ics = $event->toIcs();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $ics);
        $this->assertStringContainsString('UID:course-'.$this->courseId.'@pnedu.pl', $ics);
        $this->assertStringContainsString('SUMMARY:Szkolenie kalendarzowe [Ewa Kalendarz]', $ics);
        $this->assertStringContainsString('Placówka: SP Testowa', $ics);
        $this->assertSame('szkolenie-'.$this->courseId.'.ics', $event->filename());
    }

    public function test_returns_null_without_established_date(): void
    {
        $this->caseId = (int) DB::connection('pneadm')->table('closed_training_cases')->insertGetId([
            'source' => 'manual',
            'status' => 'new',
            'topic' => 'Bez terminu',
            'contact_name' => 'Dyrektor',
            'message' => 'test',
            'inquired_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $case = ClosedTrainingCase::query()->findOrFail($this->caseId);

        $this->assertNull(TrainerCaseCalendarEvent::for($case));
    }
}
