<?php

namespace App\Services;

use App\Models\Place;
use App\Models\TiangFo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StatistikService
{
    /**
     * Get home statistics from local database with caching.
     */
    public static function getHomeStats(): array
    {
        return Cache::remember('statistik_home', 3600, function () {
            $totalMenara = Place::count();

            $totalTiangFo = TiangFo::count();

            $totalProviderMenara = Place::whereNotNull('provider')
                ->whereRaw("TRIM(LOWER(provider)) != ''")
                ->whereRaw("TRIM(LOWER(provider)) != '-'")
                ->distinct()
                ->count(DB::raw("TRIM(LOWER(provider))"));

            $totalProviderFo = TiangFo::whereNotNull('nama_provider')
                ->whereRaw("TRIM(LOWER(nama_provider)) != ''")
                ->whereRaw("TRIM(LOWER(nama_provider)) != '-'")
                ->distinct()
                ->count(DB::raw("TRIM(LOWER(nama_provider))"));

            return [
                'total_menara' => $totalMenara,
                'total_tiang_fo' => $totalTiangFo,
                'total_provider_menara' => $totalProviderMenara,
                'total_provider_fo' => $totalProviderFo,
                'source' => 'local',
            ];
        });
    }

    /**
     * Clear statistics cache manually or via Model Events.
     */
    public static function clearHomeStatsCache(): void
    {
        Cache::forget('statistik_home');
    }
}



