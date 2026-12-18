<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiangFo extends Model
{
    use HasFactory;

    protected $table = 'tiang_fo';

    protected $fillable = [
        'nama_provider',
        'jaringan_id',
        'latitude',
        'longitude',
        'panjang_bentang',
        'jumlah_tiang',
        'tipe_jaringan',
        'jumlah_core',
        'diameter_kabel',
        'warna_pengenal_tiang',
        'keterangan',
        'deskripsi',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Services\StatistikService::clearHomeStatsCache();
        });

        static::deleted(function () {
            \App\Services\StatistikService::clearHomeStatsCache();
        });
    }

    /**
     * Auto-generate deskripsi dari field data.
     */
    public static function buildDeskripsi(array $data): string
    {
        $diameter = $data['diameter_kabel'] ?? 0;
        $diameterStr = $diameter ? ($diameter . ' mm') : '-';

        return "Nama Provider: " . ($data['nama_provider'] ?? '-') . "\n"
             . "Jaringan ID: " . ($data['jaringan_id'] ?? '-') . "\n"
             . "Lat: " . ($data['latitude'] ?? '-') . "\n"
             . "Long: " . ($data['longitude'] ?? '-') . "\n"
             . "Panjang Bentang (m): " . (($data['panjang_bentang'] ?? 0) . ' m') . "\n"
             . "Jumlah Tiang: " . ($data['jumlah_tiang'] ?? 0) . "\n"
             . "Type Jaringan: " . ($data['tipe_jaringan'] ?? 'Udara') . "\n"
             . "Jumlah Core: " . ($data['jumlah_core'] ?? 0) . "\n"
             . "Diameter Kabel (mm): " . $diameterStr . "\n"
             . "Warna Pengenal Tiang: " . ($data['warna_pengenal_tiang'] ?? '-') . "\n"
             . "Keterangan: " . ($data['keterangan'] ?? '-');
    }
}
