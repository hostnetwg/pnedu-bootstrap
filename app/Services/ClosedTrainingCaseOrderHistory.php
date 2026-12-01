<?php

namespace App\Services;

use App\Models\ClosedTrainingCaseEvent;
use App\Models\Course;
use App\Models\FormOrder;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Dopisuje do historii sprawy szkolenia zamkniętego fakt przesłania formularza zamówienia.
 */
class ClosedTrainingCaseOrderHistory
{
    public function recordOrderSubmitted(Course $course, FormOrder $order): void
    {
        $caseId = (int) ($course->closed_training_case_id ?? 0);
        if ($caseId <= 0) {
            return;
        }

        try {
            $marker = 'formularz zamówienia #'.$order->id;
            $alreadyLogged = ClosedTrainingCaseEvent::query()
                ->where('closed_training_case_id', $caseId)
                ->where('event_type', ClosedTrainingCaseEvent::TYPE_UPDATED)
                ->where('body', 'like', '%'.$marker.'%')
                ->exists();

            if ($alreadyLogged) {
                return;
            }

            $date = $order->order_date
                ? $order->order_date->timezone('Europe/Warsaw')->format('d.m.Y H:i')
                : now('Europe/Warsaw')->format('d.m.Y H:i');

            ClosedTrainingCaseEvent::query()->create([
                'closed_training_case_id' => $caseId,
                'user_id' => null,
                'event_type' => ClosedTrainingCaseEvent::TYPE_UPDATED,
                'body' => 'Szkoła przesłała '.$marker.' (data '.$date.').',
                'happened_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::warning('ClosedTrainingCaseOrderHistory: nie udało się zapisać wpisu historii sprawy', [
                'course_id' => $course->id,
                'form_order_id' => $order->id,
                'closed_training_case_id' => $caseId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
