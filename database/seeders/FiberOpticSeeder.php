<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FiberOptic;

class FiberOpticSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'badan_usaha' => 'PT Telkom Indonesia Tbk',
                'alamat_perusahaan' => 'Jl. Pahlawan No. 12, Tulungagung',
                'penanggung_jawab' => 'Budi Santoso',
                'no_telepon' => '081234567890',
                'email' => 'contact@telkom.co.id',
                'site_id' => 'FO-TLG-001',
                'latitude_awal' => -8.066500,
                'longitude_awal' => 111.902100,
                'latitude_akhir' => -8.072100,
                'longitude_akhir' => 111.915200,
                'alamat_jalur' => 'Jl. Raya Kedungwaru - Ngantru',
                'panjang_bentang' => 1500,
                'jumlah_tiang' => 30,
                'tipe_jaringan' => 'Udara',
                'jumlah_core' => 48,
                'diameter_kabel' => 14.5,
                'warna_pengenal_tiang' => 'Merah',
                'keterangan' => 'Jalur utama FO Feeder Kedungwaru',
            ],
            [
                'badan_usaha' => 'PT Indosat Tbk (Indosat Ooredoo Hutchison)',
                'alamat_perusahaan' => 'Jl. Sudirman No. 45, Tulungagung',
                'penanggung_jawab' => 'Rina Wijaya',
                'no_telepon' => '085712345678',
                'email' => 'info@ioh.co.id',
                'site_id' => 'FO-TLG-002',
                'latitude_awal' => -8.060100,
                'longitude_awal' => 111.898000,
                'latitude_akhir' => -8.068500,
                'longitude_akhir' => 111.908500,
                'alamat_jalur' => 'Jl. Ahmad Yani Timur - Alun-Alun',
                'panjang_bentang' => 1200,
                'jumlah_tiang' => 24,
                'tipe_jaringan' => 'Ducting',
                'jumlah_core' => 96,
                'diameter_kabel' => 18.0,
                'warna_pengenal_tiang' => 'Kuning',
                'keterangan' => 'Kabel ducting bawah tanah ring pusat kota',
            ],
            [
                'badan_usaha' => 'PT XL Axiata Tbk',
                'alamat_perusahaan' => 'Jl. Diponegoro No. 88, Tulungagung',
                'penanggung_jawab' => 'Hendra Kurniawan',
                'no_telepon' => '081809876543',
                'email' => 'corp@xl.co.id',
                'site_id' => 'FO-TLG-003',
                'latitude_awal' => -8.075000,
                'longitude_awal' => 111.885000,
                'latitude_akhir' => -8.081000,
                'longitude_akhir' => 111.892000,
                'alamat_jalur' => 'Jl. KH Abdul Fattah - Mangunsari',
                'panjang_bentang' => 850,
                'jumlah_tiang' => 17,
                'tipe_jaringan' => 'Udara',
                'jumlah_core' => 24,
                'diameter_kabel' => 12.0,
                'warna_pengenal_tiang' => 'Biru',
                'keterangan' => 'Segmen jaringan akses Tulungagung Selatan',
            ],
            [
                'badan_usaha' => 'PT Smartfren Telecom Tbk',
                'alamat_perusahaan' => 'Jl. Basuki Rahmat No. 15, Tulungagung',
                'penanggung_jawab' => 'Agus Pratama',
                'no_telepon' => '08812345678',
                'email' => 'support@smartfren.com',
                'site_id' => 'FO-TLG-004',
                'latitude_awal' => -8.055000,
                'longitude_awal' => 111.910000,
                'latitude_akhir' => -8.062000,
                'longitude_akhir' => 111.921000,
                'alamat_jalur' => 'Jl. Mayor Sujadi - Ploso',
                'panjang_bentang' => 1100,
                'jumlah_tiang' => 22,
                'tipe_jaringan' => 'Udara',
                'jumlah_core' => 24,
                'diameter_kabel' => 12.5,
                'warna_pengenal_tiang' => 'Hijau',
                'keterangan' => 'Jalur aerial distribusi timur',
            ],
            [
                'badan_usaha' => 'PT Biznet Networks',
                'alamat_perusahaan' => 'Jl. Supriadi No. 22, Tulungagung',
                'penanggung_jawab' => 'Dian Kusuma',
                'no_telepon' => '081122334455',
                'email' => 'sales@biznetnetworks.com',
                'site_id' => 'FO-TLG-005',
                'latitude_awal' => -8.068000,
                'longitude_awal' => 111.890000,
                'latitude_akhir' => -8.079000,
                'longitude_akhir' => 111.899000,
                'alamat_jalur' => 'Jl. Panglima Sudirman - Boyolangu',
                'panjang_bentang' => 1400,
                'jumlah_tiang' => 28,
                'tipe_jaringan' => 'Ducting',
                'jumlah_core' => 48,
                'diameter_kabel' => 15.0,
                'warna_pengenal_tiang' => 'Oranye',
                'keterangan' => 'Kabel jaringan broadband area perkantoran',
            ],
        ];

        foreach ($samples as $sample) {
            FiberOptic::create($sample);
        }
    }
}
