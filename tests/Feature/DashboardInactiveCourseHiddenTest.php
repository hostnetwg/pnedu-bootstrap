<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardInactiveCourseHiddenTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_course_is_hidden_on_szkolenia_list(): void
    {
        if (! $this->pneadmTablesAvailable()) {
            $this->markTestSkipped('Brak tabel pneadm w środowisku testowym.');
        }

        $email = 'inactive.course.'.uniqid('', true).'@example.test';
        $activeTitle = 'Szkolenie aktywne '.uniqid();
        $inactiveTitle = 'Szkolenie nieaktywne '.uniqid();
        $createdIds = [];

        try {
            $active = $this->seedCourse($activeTitle, true);
            $inactive = $this->seedCourse($inactiveTitle, false);
            $createdIds = [$active->id, $inactive->id];

            Participant::query()->create([
                'course_id' => $active->id,
                'order' => 1,
                'first_name' => 'Anna',
                'last_name' => 'Aktywna',
                'email' => $email,
            ]);
            Participant::query()->create([
                'course_id' => $inactive->id,
                'order' => 1,
                'first_name' => 'Anna',
                'last_name' => 'Nieaktywna',
                'email' => $email,
            ]);

            $user = User::factory()->create([
                'email' => $email,
                'email_verified_at' => now(),
            ]);

            $response = $this->actingAs($user)->get(route('dashboard.szkolenia'));

            $response->assertOk();
            $response->assertSee($activeTitle, false);
            $response->assertDontSee($inactiveTitle, false);
        } finally {
            Participant::query()->where('email', $email)->delete();
            if ($createdIds !== []) {
                Course::query()->whereIn('id', $createdIds)->delete();
            }
        }
    }

    private function seedCourse(string $title, bool $active): Course
    {
        return Course::query()->create([
            'title' => $title,
            'description' => 'Test widoczności',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'is_paid' => true,
            'type' => 'online',
            'category' => 'open',
            'is_active' => $active,
            'certificate_format' => '{nr}/PNE',
        ]);
    }

    private function pneadmTablesAvailable(): bool
    {
        try {
            return Schema::connection('pneadm')->hasTable('participants')
                && Schema::connection('pneadm')->hasTable('courses');
        } catch (\Throwable) {
            return false;
        }
    }
}
