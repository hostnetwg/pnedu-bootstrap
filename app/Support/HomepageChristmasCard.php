<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Świąteczna karta na stronie głównej.
 * Widoczna do końca 6 stycznia 2027 (czas polski); od 7 stycznia znika sama.
 */
final class HomepageChristmasCard
{
    public const TIMEZONE = 'Europe/Warsaw';

    public const HIDE_FROM = '2027-01-07 00:00:00';

    public static function isVisible(?CarbonInterface $now = null): bool
    {
        $now = ($now ?? Carbon::now(self::TIMEZONE))->copy()->timezone(self::TIMEZONE);

        return $now->lt(Carbon::parse(self::HIDE_FROM, self::TIMEZONE));
    }
}
