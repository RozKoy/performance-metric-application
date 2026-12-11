<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Message Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain user-facing messages grouped by menu,
    | page, and purpose.
    |
    */

    // A
    'auth' => [
        // F
        'forgot_password' => [
            // S
            'sent'     => 'Jika akun dengan email tersebut terdaftar, tautan reset telah dikirim.',
            'subtitle' => 'Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.',

            // T
            'title' => 'Lupa kata sandi?',
        ],

        // L
        'layout' => [
            // D
            'description' => 'Ruang kerja aman untuk melacak metrik performa dan mengambil keputusan dengan percaya diri.',

            // F
            'features' => [
                // L
                'language' => [
                    // D
                    'description' => 'Ganti antara Bahasa Inggris dan Bahasa Indonesia tanpa kehilangan posisi Anda.',

                    // T
                    'title' => 'Dirancang dua bahasa',
                ],

                // S
                'secure' => [
                    // D
                    'description' => 'Pembatasan laju, penguncian akun, dan tautan reset berumur pendek melindungi setiap akun.',

                    // T
                    'title' => 'Keamanan utama',
                ],

                // T
                'theme' => [
                    // D
                    'description' => 'Ikuti tema sistem atau pilih mode terang dan gelap secara manual.',

                    // T
                    'title' => 'Nyaman di segala cahaya',
                ],
            ],

            // T
            'tagline' => 'Ukur yang penting. Tingkatkan yang bisa.',
        ],
        'login' => [
            // F
            'failed' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',

            // S
            'subtitle' => 'Masukkan email dan kata sandi untuk mengakses akun Anda.',
            'success'  => 'Anda berhasil masuk.',

            // T
            'title' => 'Selamat datang kembali',
        ],
        'logout' => [
            // S
            'success' => 'Anda telah keluar.',
        ],

        // M
        'mail' => [
            // R
            'reset_password' => [
                // A
                'action' => 'Reset kata sandi',

                // E
                'expiry' => 'Tautan ini akan kedaluwarsa dalam :minutes menit.',

                // F
                'fallback' => 'Jika tombol tidak berfungsi, salin dan tempel URL ini ke browser Anda:',

                // G
                'greeting' => 'Halo :name,',

                // I
                'ignore' => 'Jika Anda tidak meminta reset kata sandi, tidak ada tindakan lebih lanjut yang diperlukan.',
                'intro'  => 'Kami menerima permintaan untuk mereset kata sandi akun :app Anda.',

                // S
                'subject' => 'Reset kata sandi :app',
            ],
        ],

        // R
        'rate_limited'   => 'Terlalu banyak percobaan. Silakan coba lagi dalam :seconds detik.',
        'reset_password' => [
            // E
            'expired' => 'Tautan reset kata sandi ini sudah kedaluwarsa. Minta tautan baru untuk melanjutkan.',

            // I
            'invalid_token' => 'Tautan reset kata sandi ini tidak valid atau sudah kedaluwarsa.',

            // S
            'subtitle' => 'Tautan reset Anda hanya berlaku dalam waktu singkat.',
            'success'  => 'Kata sandi Anda telah direset. Silakan masuk dengan kata sandi baru.',

            // T
            'title' => 'Buat kata sandi baru',
        ],
    ],

    // C
    'common' => [
        // L
        'language_updated' => 'Bahasa diperbarui.',

        // U
        'unexpected_error' => 'Terjadi kesalahan. Silakan coba lagi.',

        // V
        'validation_error' => 'Periksa kembali kolom yang ditandai lalu coba lagi.',
    ],

    // D
    'dashboard' => [
        // C
        'cards' => [
            // A
            'account' => [
                // D
                'description' => 'Akun Anda aktif dan siap digunakan.',

                // T
                'title' => 'Akun',
            ],

            // L
            'language' => [
                // D
                'description' => 'Ganti antara Bahasa Inggris dan Bahasa Indonesia kapan saja.',

                // T
                'title' => 'Bahasa',
            ],

            // S
            'security' => [
                // D
                'description' => 'Sesi Anda dilindungi dengan proses masuk yang aman dan terverifikasi.',

                // T
                'title' => 'Keamanan',
            ],
        ],

        // S
        'subtitle' => 'Selamat datang kembali, :name.',

        // T
        'title' => 'Dasbor',
    ],
];
