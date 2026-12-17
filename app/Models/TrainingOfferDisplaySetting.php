<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Odczyt opcji kolejności ofert z bazy pneadm.
 */
class TrainingOfferDisplaySetting extends Model
{
    public const SINGLETON_ID = 1;

    protected $connection = 'pneadm';

    protected $table = 'training_offer_display_settings';

    protected $casts = [
        'random_order' => 'boolean',
    ];

    public static function randomOrderEnabled(): bool
    {
        try {
            $row = static::query()->find(self::SINGLETON_ID);

            return (bool) ($row?->random_order);
        } catch (Throwable) {
            return false;
        }
    }
}
