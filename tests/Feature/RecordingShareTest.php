<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseRecordingShareLink;
use App\Models\CourseVideo;
use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RecordingShareTest extends TestCase
{
    use DatabaseTransactions;

    /** @var list<string> */
    protected $connectionsToTransact = ['pneadm'];

    private const VIDEO_ID = 'abcdefghijk';

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-01 18:00:00', 'Europe/Warsaw'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_unknown_token_is_not_found(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        $this->get('/nagranie/'.str_repeat('a', 48))->assertNotFound();
    }

    public function test_open_link_shows_the_player_and_counts_each_playback(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        $token = str_repeat('b', 48);
        $course = $this->seedCourse();
        $link = $this->seedLink($course, $token);
        $participantsBefore = Participant::query()->where('course_id', $course->id)->count();

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee('Nagranie szkolenia', false)
            ->assertSee('Dostęp do nagrania: ', false)
            ->assertSee('SP Testowa', false)
            ->assertSee('(link wygasa: 20.12.2026)', false)
            ->assertSee('Pełny ekran', false)
            ->assertSee('fs=0', false)
            ->assertDontSee('allowfullscreen', false)
            ->assertSee('Zaloguj się', false)
            ->assertSee('Rejestracja', false)
            ->assertSee('Zamknij', false)
            ->assertSee('noindex', false)
            ->assertSee(self::VIDEO_ID, false)
            ->assertDontSee('Hasło', false);

        $this->post(route('recording-share.play', ['token' => $token]))->assertNoContent();
        $this->post(route('recording-share.play', ['token' => $token]))->assertNoContent();

        $this->assertSame(2, $link->fresh()->play_count);
        $this->assertSame($participantsBefore, Participant::query()->where('course_id', $course->id)->count());
    }

    public function test_vimeo_embed_hides_the_provider_fullscreen_button(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        Http::fake([
            'vimeo.com/*' => Http::response(['thumbnail_url' => 'https://i.vimeocdn.com/video/poster.jpg'], 200),
        ]);

        $token = str_repeat('i', 48);
        $course = $this->seedCourse();
        CourseVideo::query()->where('course_id', $course->id)->delete();
        CourseVideo::query()->create([
            'course_id' => $course->id,
            'video_url' => 'https://vimeo.com/76979871',
            'platform' => 'vimeo',
            'title' => 'Nagranie Vimeo',
            'order' => 1,
        ]);
        $this->seedLink($course, $token);

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee('fullscreen=0', false)
            ->assertSee('Pełny ekran', false)
            ->assertDontSee('allowfullscreen', false);
    }

    public function test_password_hides_the_video_until_it_is_entered(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        $token = str_repeat('c', 48);
        $course = $this->seedCourse();
        $link = $this->seedLink($course, $token, 'haslo-szkoly');

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee('Dostęp do nagrania: ', false)
            ->assertSee('SP Testowa', false)
            ->assertSee('(link wygasa: 20.12.2026)', false)
            ->assertDontSee('Pełny ekran', false)
            ->assertDontSee('fullscreen=0', false)
            ->assertSee('Zaloguj się', false)
            ->assertSee('Wpisz hasło od szkoły', false)
            ->assertDontSee(self::VIDEO_ID, false)
            ->assertDontSee('>Zamknij<', false);

        $this->post(route('recording-share.play', ['token' => $token]))->assertForbidden();
        $this->assertSame(0, $link->fresh()->play_count);

        $this->post(route('recording-share.unlock', ['token' => $token]), [
            'password' => 'zle-haslo',
        ])->assertRedirect(route('recording-share.show', ['token' => $token]))
            ->assertSessionHasErrors('password');

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertDontSee(self::VIDEO_ID, false);

        $this->post(route('recording-share.unlock', ['token' => $token]), [
            'password' => 'haslo-szkoly',
        ])->assertRedirect(route('recording-share.show', ['token' => $token]));

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee(self::VIDEO_ID, false);

        $this->post(route('recording-share.play', ['token' => $token]))->assertNoContent();
        $this->assertSame(1, $link->fresh()->play_count);
    }

    public function test_expired_revoked_and_removed_course_do_not_reveal_the_video(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        $course = $this->seedCourse();

        $expiredToken = str_repeat('d', 48);
        $this->seedLink($course, $expiredToken, null, '2026-11-30');
        $this->get(route('recording-share.show', ['token' => $expiredToken]))
            ->assertOk()
            ->assertSee('Link stracił ważność', false)
            ->assertDontSee(self::VIDEO_ID, false);
        $this->post(route('recording-share.play', ['token' => $expiredToken]))->assertForbidden();

        $revokedToken = str_repeat('e', 48);
        $revoked = $this->seedLink($course, $revokedToken);
        $revoked->forceFill(['revoked_at' => now()])->save();
        $this->get(route('recording-share.show', ['token' => $revokedToken]))
            ->assertOk()
            ->assertSee('Ten link został wyłączony', false)
            ->assertDontSee(self::VIDEO_ID, false);

        $removedToken = str_repeat('f', 48);
        $removedCourse = $this->seedCourse();
        $this->seedLink($removedCourse, $removedToken);
        $removedCourse->forceFill(['deleted_at' => now()])->save();
        $this->get(route('recording-share.show', ['token' => $removedToken]))->assertNotFound();
    }

    public function test_link_still_works_until_the_end_of_the_expiry_day(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        Carbon::setTestNow(Carbon::parse('2026-12-01 23:30:00', 'Europe/Warsaw'));
        $token = str_repeat('g', 48);
        $course = $this->seedCourse();
        $this->seedLink($course, $token, null, '2026-12-01');

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee(self::VIDEO_ID, false);

        Carbon::setTestNow(Carbon::parse('2026-12-02 00:05:00', 'Europe/Warsaw'));

        $this->get(route('recording-share.show', ['token' => $token]))
            ->assertOk()
            ->assertSee('Link stracił ważność 01.12.2026', false)
            ->assertDontSee(self::VIDEO_ID, false);
    }

    public function test_share_link_is_not_in_the_sitemap(): void
    {
        if (! $this->pneadmReady()) {
            $this->markTestSkipped('Brak tabeli linków do nagrania.');
        }

        config(['seo.block_search_indexing' => false]);
        $token = str_repeat('h', 48);
        $course = $this->seedCourse();
        $this->seedLink($course, $token);

        $response = $this->get('/sitemap.xml');
        if ($response->status() === 404) {
            $this->markTestSkipped('Sitemap zablokowany w tym środowisku.');
        }

        $response->assertOk();
        $this->assertStringNotContainsString('/nagranie/'.$token, $response->getContent());
    }

    private function seedCourse(): Course
    {
        $course = Course::query()->create([
            'title' => 'Rada pedagogiczna — nagranie',
            'description' => 'Opis',
            'start_date' => Carbon::parse('2026-11-20 09:00:00', 'Europe/Warsaw'),
            'end_date' => Carbon::parse('2026-11-20 12:00:00', 'Europe/Warsaw'),
            'is_paid' => true,
            'type' => 'online',
            'category' => 'closed',
            'is_active' => true,
            'certificate_format' => '{nr}/PNE',
        ]);

        CourseVideo::query()->create([
            'course_id' => $course->id,
            'video_url' => 'https://www.youtube.com/watch?v='.self::VIDEO_ID,
            'platform' => 'youtube',
            'title' => 'Nagranie rady',
            'order' => 1,
        ]);

        return $course;
    }

    private function seedLink(Course $course, string $token, ?string $password = null, string $expiresOn = '2026-12-20'): CourseRecordingShareLink
    {
        return CourseRecordingShareLink::query()->create([
            'course_id' => $course->id,
            'school_name' => 'SP Testowa',
            'token' => $token,
            'password_hash' => $password !== null ? Hash::make($password) : null,
            'expires_on' => $expiresOn,
            'play_count' => 0,
        ]);
    }

    private function pneadmReady(): bool
    {
        try {
            return Schema::connection('pneadm')->hasTable('courses')
                && Schema::connection('pneadm')->hasTable('course_videos')
                && Schema::connection('pneadm')->hasTable('course_recording_share_links')
                && Schema::connection('pneadm')->hasColumn('courses', 'deleted_at');
        } catch (\Throwable) {
            return false;
        }
    }
}
