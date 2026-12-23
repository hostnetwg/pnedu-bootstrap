<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class HomepageChristmasCardTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_guest_homepage_shows_native_christmas_card_below_accreditation_banner(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-23 12:00:00', 'Europe/Warsaw'));

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('homepage-christmas-card', false);
        $response->assertSee('Wesołych Świąt', false);
        $response->assertSee('Włącz melodię', false);
        $response->assertSee('js/homepage-christmas-card.js', false);
        $response->assertSee('logo-pne-christmas.png', false);
        $response->assertSee('class="comet"', false);
        $response->assertDontSee('canva.com/design/DAHelAIAcv8', false);

        $html = (string) $response->getContent();
        $bannerPos = strpos($html, 'AKREDYTACJA MAZOWIECKIEGO KURATORA OŚWIATY');
        $cardPos = strpos($html, 'homepage-christmas-card');

        $this->assertNotFalse($bannerPos);
        $this->assertNotFalse($cardPos);
        $this->assertGreaterThan($bannerPos, $cardPos);
    }

    public function test_christmas_card_stays_visible_through_sixth_of_january(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-01-06 23:59:59', 'Europe/Warsaw'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('homepage-christmas-card', false)
            ->assertSee('Wesołych Świąt', false);
    }

    public function test_christmas_card_disappears_after_sixth_of_january(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-01-07 00:00:00', 'Europe/Warsaw'));

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('homepage-christmas-card', false)
            ->assertDontSee('Wesołych Świąt', false)
            ->assertDontSee('js/homepage-christmas-card.js', false)
            ->assertSee('AKREDYTACJA MAZOWIECKIEGO KURATORA OŚWIATY', false);
    }
}
