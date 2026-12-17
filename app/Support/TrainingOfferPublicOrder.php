<?php

namespace App\Support;

use App\Models\TrainingOfferDisplaySetting;
use Illuminate\Database\Eloquent\Builder;

final class TrainingOfferPublicOrder
{
    /**
     * Ręczna kolejność albo losowa, ta sama w całej wizycie (stronicowanie i dociąganie karuzeli).
     *
     * @param  Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return Builder<\Illuminate\Database\Eloquent\Model>
     */
    public static function apply(Builder $query): Builder
    {
        if (! TrainingOfferDisplaySetting::randomOrderEnabled()) {
            return $query->orderBy('sort_order')->orderBy('title');
        }

        $seed = session('training_offers_random_seed');
        if (! is_int($seed) || $seed < 1) {
            $seed = random_int(1, 2147483646);
            session(['training_offers_random_seed' => $seed]);
        }

        return $query->orderByRaw('CRC32(CONCAT(training_offers.id, '.$seed.'))')
            ->orderBy('training_offers.id');
    }
}
