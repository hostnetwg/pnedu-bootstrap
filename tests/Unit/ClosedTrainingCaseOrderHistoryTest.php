<?php

namespace Tests\Unit;

use App\Models\ClosedTrainingCaseEvent;
use App\Models\Course;
use App\Models\FormOrder;
use App\Services\ClosedTrainingCaseOrderHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ClosedTrainingCaseOrderHistoryTest extends TestCase
{
    private ?int $caseId = null;

    private ?int $courseId = null;

    private ?int $orderId = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::connection('pneadm')->hasTable('closed_training_cases')
            || ! Schema::connection('pneadm')->hasTable('closed_training_case_events')
            || ! Schema::connection('pneadm')->hasColumn('courses', 'closed_training_case_id')
            || ! Schema::connection('pneadm')->hasTable('form_orders')) {
            $this->markTestSkipped('Brak tabel spraw szkoleń zamkniętych / form_orders w bazie pneadm.');
        }
    }

    protected function tearDown(): void
    {
        if ($this->orderId !== null) {
            DB::connection('pneadm')->table('form_orders')->where('id', $this->orderId)->delete();
        }

        if ($this->courseId !== null) {
            DB::connection('pneadm')->table('courses')->where('id', $this->courseId)->update([
                'closed_training_case_id' => null,
            ]);
            DB::connection('pneadm')->table('courses')->where('id', $this->courseId)->delete();
        }

        if ($this->caseId !== null) {
            DB::connection('pneadm')->table('closed_training_case_events')->where('closed_training_case_id', $this->caseId)->delete();
            DB::connection('pneadm')->table('closed_training_cases')->where('id', $this->caseId)->delete();
        }

        parent::tearDown();
    }

    public function test_records_order_submission_once_for_linked_closed_training_case(): void
    {
        $this->caseId = (int) DB::connection('pneadm')->table('closed_training_cases')->insertGetId([
            'source' => 'manual',
            'status' => 'new',
            'topic' => 'Historia zamówienia',
            'contact_name' => 'Dyrektor',
            'message' => 'test',
            'inquired_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->courseId = (int) DB::connection('pneadm')->table('courses')->insertGetId([
            'title' => 'Szkolenie zamknięte test historii',
            'description' => 'Opis',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(3)->addHours(2),
            'is_paid' => true,
            'type' => 'online',
            'category' => 'closed',
            'is_active' => true,
            'closed_training_case_id' => $this->caseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->orderId = (int) DB::connection('pneadm')->table('form_orders')->insertGetId([
            'ident' => '261201-CTORD-'.uniqid(),
            'product_id' => $this->courseId,
            'product_name' => 'Szkolenie zamknięte test historii',
            'orderer_email' => 'szkola@example.test',
            'order_date' => now('UTC'),
            'submission_source' => 'pnedu_order_form',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $course = Course::query()->findOrFail($this->courseId);
        $order = FormOrder::query()->findOrFail($this->orderId);

        $service = app(ClosedTrainingCaseOrderHistory::class);
        $service->recordOrderSubmitted($course, $order);
        $service->recordOrderSubmitted($course, $order);

        $events = ClosedTrainingCaseEvent::query()
            ->where('closed_training_case_id', $this->caseId)
            ->where('event_type', ClosedTrainingCaseEvent::TYPE_UPDATED)
            ->where('body', 'like', '%formularz zamówienia #'.$this->orderId.'%')
            ->get();

        $this->assertCount(1, $events);
        $this->assertStringContainsString('Szkoła przesłała', (string) $events->first()->body);
    }
}
