<?php

return [
    /**
     * Batas minimum jarak antar menara telekomunikasi (dalam meter).
     * Digunakan pada mode 'Cek Lokasi Usulan Menara Baru' oleh Admin.
     * CATATAN: Nilai default 200 meter ini merupakan nilai konfigurasi awal sementara,
     * dan harus dikonfirmasi/disesuaikan kembali dengan regulasi instansi terkait (Diskominfo / Perda Penataan Menara Telekomunikasi).
     */
    'min_jarak_menara_m' => (float) env('MIN_JARAK_MENARA_M', 200),

    /**
     * Ambang batas sisa masa sewa lahan (dalam hari).
     * Jika sisa masa sewa <= nilai ini, status sewa menjadi 'Segera Berakhir'.
     */
    'sewa_warning_days' => (int) env('SEWA_WARNING_DAYS', 90),
];
