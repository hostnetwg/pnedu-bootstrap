<?php

namespace Tests\Unit;

use App\Models\ClosedTrainingCase;
use App\Models\ClosedTrainingCaseEvent;
use App\Models\Instructor;
use App\Services\TrainerScheduleService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TrainerScheduleServiceTest extends TestCase
{
    private ?int $caseId = null;

    private ?int $courseId = null;

    private ?int $instructorId = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::connection('pneadm')->hasTable('closed_training_cases')
            || ! Schema::connection('pneadm')->hasTable('closed_training_case_events')
            || ! Schema::connection('pneadm')->hasColumn('courses', 'closed_training_case_id')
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
            if (Schema::connection('pneadm')->hasTable('trainer_portal_notifications')) {
                DB::connection('pneadm')->table('trainer_portal_notifications')
                    ->where('closed_training_case_id', $this->caseId)
                    ->delete();
            }
            DB::connection('pneadm')->table('closed_training_case_events')
                ->where('closed_training_case_id', $this->caseId)
                ->delete();
            DB::connection('pneadm')->table('closed_training_cases')->where('id', $this->caseId)->delete();
        }

        if ($this->instructorId !== null) {
            DB::connection('pneadm')->table('instructors')->where('id', $this->instructorId)->delete();
        }

        parent::tearDown();
    }

    public function test_established_schedule_prefers_linked_course_date(): void
    {
        $this->seedLinkedCase(
            caseStart: '2026-03-10 09:00:00',
            courseStart: '2026-03-15 10:00:00',
        );

        $case = ClosedTrainingCase::query()->findOrFail($this->caseId);
        $schedule = app(TrainerScheduleService::class)->establishedSchedule($case);

        $this->assertTrue($schedule['linked']);
        $this->assertSame('course', $schedule['source']);
        $this->assertSame('2026-03-15 10:00', $schedule['start']?->format('Y-m-d H:i'));
        $this->assertTrue($schedule['proposal_differs']);
        $this->assertSame('2026-03-10 09:00', $schedule['proposal_start']?->format('Y-m-d H:i'));
    }

    public function test_record_allows_proposal_when_linked_to_course_without_changing_course(): void
    {
        Mail::fake();

        $this->seedLinkedCase(
            caseStart: '2026-03-15 10:00:00',
            courseStart: '2026-03-15 10:00:00',
        );

        $case = ClosedTrainingCase::query()->findOrFail($this->caseId);
        $instructor = Instructor::query()->findOrFail($this->instructorId);
        $proposed = Carbon::parse('2026-04-02 12:30:00', config('app.timezone'));

        $result = app(TrainerScheduleService::class)->record($case, $instructor, $proposed, 'Po konsultacji z dyrekcją.', false);

        $this->assertTrue($result['date_changed']);
        $this->assertTrue($result['linked_course']);

        $case->refresh();
        $this->assertSame('2026-04-02 12:30:00', $case->start_date?->format('Y-m-d H:i:s'));

        $courseStart = DB::connection('pneadm')->table('courses')->where('id', $this->courseId)->value('start_date');
        $this->assertSame('2026-03-15 10:00:00', Carbon::parse($courseStart)->format('Y-m-d H:i:s'));

        $event = ClosedTrainingCaseEvent::query()
            ->where('closed_training_case_id', $this->caseId)
            ->where('event_type', 'updated')
            ->latest('id')
            ->first();

        $this->assertNotNull($event);
        $this->assertStringContainsString('zaproponował nowy termin', (string) $event->body);
        $this->assertStringContainsString('powiązana ze szkoleniem', (string) $event->body);
    }

    private function seedLinkedCase(string $caseStart, string $courseStart): void
    {
        $this->instructorId = (int) DB::connection('pneadm')->table('instructors')->insertGetId([
            'first_name' => 'Anna',
            'last_name' => 'Trener',
            'email' => 'trener-schedule-'.uniqid().'@example.test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->caseId = (int) DB::connection('pneadm')->table('closed_training_cases')->insertGetId([
            'source' => 'manual',
            'status' => 'new',
            'topic' => 'Termin z powiązanego szkolenia',
            'contact_name' => 'Dyrektor',
            'message' => 'test',
            'instructor_id' => $this->instructorId,
            'start_date' => $caseStart,
            'schedule_time_known' => 1,
            'show_in_trainer_panel' => 1,
            'inquired_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->courseId = (int) DB::connection('pneadm')->table('courses')->insertGetId([
            'title' => 'Szkolenie zamknięte test terminu trenera',
            'description' => 'Opis',
            'start_date' => $courseStart,
            'end_date' => Carbon::parse($courseStart)->addHours(2),
            'is_paid' => true,
            'type' => 'online',
            'category' => 'closed',
            'is_active' => true,
            'instructor_id' => $this->instructorId,
            'closed_training_case_id' => $this->caseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
