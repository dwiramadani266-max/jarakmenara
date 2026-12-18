<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $table = 'places';

    protected $fillable = [
        'provider',
        'alamat',
        'desa',
        'kecamatan',
        'tinggi',
        'jumlah_penyewa',
        'jumlah_kaki',
        'tahun',
        'pemilik_lahan',
        'masa_sewa',
        'tanggal_mulai_sewa',
        'tanggal_survei',
        'lama_sewa_lahan',
        'penanggung_jawab',
        'email',
        'no_telepon',
        'tgl_rekomendasi_surat',
        'no_surat_pengantar',
        'no_surat_rekomendasi',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'tanggal_mulai_sewa' => 'date',
        'tanggal_survei' => 'date',
        'tgl_rekomendasi_surat' => 'date',
        'tinggi' => 'float',
        'lama_sewa_lahan' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected $appends = [
        'tanggal_berakhir_sewa',
        'sisa_hari_sewa',
        'status_sewa',
    ];

    /**
     * Hitung tanggal berakhir masa sewa lahan = tanggal mulai sewa + lama sewa (tahun).
     */
    public function getTanggalBerakhirSewaAttribute(): ?Carbon
    {
        if (!$this->tanggal_mulai_sewa || empty($this->lama_sewa_lahan) || (int)$this->lama_sewa_lahan <= 0) {
            return null;
        }

        return Carbon::parse($this->tanggal_mulai_sewa)->addYears((int) $this->lama_sewa_lahan);
    }

    /**
     * Hitung selisih sisa hari sewa dari hari ini.
     * Bernilai negatif jika sudah lewat tanggal berakhir.
     */
    public function getSisaHariSewaAttribute(): ?int
    {
        $berakhir = $this->tanggal_berakhir_sewa;
        if (!$berakhir) {
            return null;
        }

        return (int) Carbon::today()->diffInDays($berakhir, false);
    }

    /**
     * Tentukan status masa sewa:
     * - 'Data belum lengkap' jika tanggal mulai sewa atau lama sewa kosong
     * - 'Berakhir' jika sudah melewati tanggal berakhir (sisa hari < 0)
     * - 'Segera Berakhir' jika sisa hari <= ambang batas config (default 90 hari)
     * - 'Aktif' jika sisa hari > ambang batas config
     */
    public function getStatusSewaAttribute(): string
    {
        if (!$this->tanggal_mulai_sewa || empty($this->lama_sewa_lahan) || (int)$this->lama_sewa_lahan <= 0) {
            return 'Data belum lengkap';
        }

        $sisa = $this->sisa_hari_sewa;
        if ($sisa < 0) {
            return 'Berakhir';
        }

        $warningThreshold = config('menara.sewa_warning_days', 90);
        if ($sisa <= $warningThreshold) {
            return 'Segera Berakhir';
        }

        return 'Aktif';
    }

    /**
     * Helper representasi badge warna status sewa (Bootstrap & Tailwind compatible).
     */
    public function getStatusSewaBadgeAttribute(): array
    {
        return match ($this->status_sewa) {
            'Aktif' => [
                'label'     => 'Aktif',
                'bs_badge'  => 'badge bg-success',
                'tw_badge'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'color'     => '#198754',
                'icon'      => 'fas fa-check-circle',
            ],
            'Segera Berakhir' => [
                'label'     => 'Segera Berakhir',
                'bs_badge'  => 'badge bg-warning text-dark',
                'tw_badge'  => 'bg-amber-100 text-amber-800 border-amber-200',
                'color'     => '#ffc107',
                'icon'      => 'fas fa-exclamation-triangle',
            ],
            'Berakhir' => [
                'label'     => 'Berakhir',
                'bs_badge'  => 'badge bg-danger',
                'tw_badge'  => 'bg-rose-100 text-rose-800 border-rose-200',
                'color'     => '#dc3545',
                'icon'      => 'fas fa-times-circle',
            ],
            default => [
                'label'     => 'Data belum lengkap',
                'bs_badge'  => 'badge bg-secondary',
                'tw_badge'  => 'bg-slate-100 text-slate-700 border-slate-200',
                'color'     => '#6c757d',
                'icon'      => 'fas fa-question-circle',
            ],
        };
    }

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Services\StatistikService::clearHomeStatsCache();
        });

        static::deleted(function () {
            \App\Services\StatistikService::clearHomeStatsCache();
        });
    }
}
