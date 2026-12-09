<?php

return [
    'cuti' => [
        // Role yang diperbolehkan mengajukan cuti (dicek secara case-insensitive)
        'allowed_roles' => [
            'Super Admin',
            'Rektor',
            'Dekan',
            'BAAK',
            'BAUK',
            'Akademik',
            'Kemahasiswaan',
            'Kepegawaian',
            'LPM',
            'LPPM',
            'Dosen',
            'Tendik',
            'Karyawan',
            'Kajur',
            'Kaprodi',
            'Kadep',
            'Guru Besar',
        ],

        // Kuota standar Cuti Tahunan
        'annual_quota_days' => 12, // Maksimal 12 hari per tahun
        'annual_monthly_limit_days' => 2, // Maksimal 2 hari per bulan

        // Daftar jenis cuti beserta ketentuannya
        'types' => [
            'Cuti Tahunan' => [
                'label' => 'Cuti Tahunan',
                'counts_toward_annual_quota' => true,
                'max_days_per_request' => 2,
                'description' => 'Memotong kuota tahunan (Maks. 12 hari/tahun dan maks. 2 hari/bulan).',
            ],
            'Cuti Hamil / Melahirkan' => [
                'label' => 'Cuti Hamil / Melahirkan',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 90,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 90 hari).',
            ],
            'Cuti Menemani Istri Hamil / Melahirkan' => [
                'label' => 'Cuti Menemani Istri Hamil / Melahirkan',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 3,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 3 hari per pengajuan).',
            ],
            'Cuti Menikah' => [
                'label' => 'Cuti Menikah',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 3,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 3 hari).',
            ],
            'Cuti Menikahkan / Khitanan / Baptis Anak' => [
                'label' => 'Cuti Menikahkan / Khitanan / Baptis Anak',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 2,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 2 hari).',
            ],
            'Cuti Keluarga Meninggal Dunia' => [
                'label' => 'Cuti Keluarga Meninggal Dunia',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 3,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 3 hari).',
            ],
            'Cuti Sakit' => [
                'label' => 'Cuti Sakit',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 14,
                'description' => 'Cuti tambahan di luar kuota tahunan.',
            ],
            'Cuti Ibadah (Haji / Umrah / Keagamaan)' => [
                'label' => 'Cuti Ibadah (Haji / Umrah / Keagamaan)',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 45,
                'description' => 'Cuti tambahan di luar kuota tahunan.',
            ],
            'Cuti Alasan Penting' => [
                'label' => 'Cuti Alasan Penting',
                'counts_toward_annual_quota' => false,
                'max_days_per_request' => 5,
                'description' => 'Cuti tambahan di luar kuota tahunan (Maks. 5 hari).',
            ],
        ],
    ],

    'absensi' => [
        // Role yang dapat melakukan absensi masuk/keluar & melihat total jam kerja minggu ini di dashboard
        'allowed_roles' => ['Tendik', 'Dosen'],

        // Titik pusat kampus dari https://maps.app.goo.gl/JWE2za3YVhLSn2Rq7 (Universitas Cipta Wacana)
        'campus_name' => 'Universitas Cipta Wacana (CWCU)',
        'maps_url' => 'https://maps.app.goo.gl/JWE2za3YVhLSn2Rq7',
        'campus_latitude' => -8.0228469,
        'campus_longitude' => 112.6244538,
        'max_radius_meters' => 150,
    ],
];
