<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FiberOptic extends Model
{
    use HasFactory;

    protected $table = 'fiber_optics';

    protected $fillable = [
        'badan_usaha',
        'alamat_perusahaan',
        'penanggung_jawab',
        'no_telepon',
        'email',
        'site_id',
        'latitude_awal',
        'longitude_awal',
        'latitude_akhir',
        'longitude_akhir',
        'alamat_jalur',
        'panjang_bentang',
        'jumlah_tiang',
        'tipe_jaringan',
        'jumlah_core',
        'diameter_kabel',
        'warna_pengenal_tiang',
        'keterangan',
        'pdf_surat_permohonan',
        'excel_koordinat',
    ];
}
