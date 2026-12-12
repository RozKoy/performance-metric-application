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
        // A
        'activation' => [
            // E
            'expired' => 'Tautan aktivasi ini sudah kedaluwarsa. Minta administrator mengirim tautan baru.',

            // I
            'invalid_token' => 'Tautan aktivasi ini tidak valid atau sudah kedaluwarsa.',

            // S
            'subtitle' => 'Buat kata sandi untuk mengaktifkan akun Anda dan masuk.',
            'success'  => 'Akun Anda telah diaktifkan. Silakan masuk dengan kata sandi baru Anda.',

            // T
            'title' => 'Aktifkan akun Anda',
        ],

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
            'failed'   => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
            'inactive' => 'Akun ini belum diaktifkan. Gunakan tautan aktivasi yang telah dikirim ke email Anda.',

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
            // A
            'activation' => [
                // A
                'action' => 'Aktifkan akun',

                // E
                'expiry' => 'Tautan ini akan kedaluwarsa dalam :minutes menit.',

                // F
                'fallback' => 'Jika tombol tidak berfungsi, salin dan tempel URL ini ke browser Anda:',

                // G
                'greeting' => 'Halo :name,',

                // I
                'ignore' => 'Jika Anda tidak mengharapkan undangan ini, tidak ada tindakan lebih lanjut yang diperlukan.',
                'intro'  => 'Akun telah dibuat untuk Anda di :app. Atur kata sandi Anda untuk mengaktifkannya.',

                // S
                'subject' => 'Aktifkan akun :app Anda',
            ],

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

        // P
        'pagination' => 'Menampilkan :from sampai :to dari :total hasil.',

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

    // M
    'management' => [
        // R
        'roles' => [
            // C
            'create' => [
                'subtitle' => 'Pilih nama, deskripsi, dan izin yang diberikan oleh peran ini.',
                'title'    => 'Buat peran',
            ],

            // D
            'delete' => [
                'confirm'   => 'Hapus peran ":name"? Tindakan ini tidak dapat dibatalkan.',
                'in_use'    => 'Peran ini diberikan kepada :count pengguna. Hapus peran dari pengguna tersebut sebelum menghapusnya.',
                'protected' => 'Peran ini dilindungi dan tidak dapat dihapus.',
                'success'   => 'Peran berhasil dihapus.',
            ],

            // E
            'edit' => [
                'forbidden' => 'Hanya super admin yang dapat mengubah peran yang dilindungi ini.',
                'protected' => 'Peran ini dilindungi. Nama dan deskripsinya dapat diubah, tetapi izinnya tetap.',
                'subtitle'  => 'Perbarui nama, deskripsi, dan izin peran.',
                'title'     => 'Ubah peran',
            ],

            // I
            'index' => [
                'description' => 'Tentukan apa yang dapat diakses setiap peran dan siapa yang dapat mengelola ruang kerja Anda.',
                'empty'       => 'Belum ada peran yang dibuat.',
                'title'       => 'Manajemen peran',
            ],

            // P
            'permissions_hint' => 'Pilih tindakan yang diizinkan untuk peran ini.',

            // S
            'store' => [
                'success' => 'Peran berhasil dibuat.',
            ],

            // U
            'update' => [
                'success' => 'Peran berhasil diperbarui.',
            ],
        ],

        // U
        'users' => [
            // C
            'create' => [
                'subtitle' => 'Tambahkan pengguna dan berikan satu atau beberapa peran. Tautan aktivasi akan dikirim melalui email.',
                'title'    => 'Buat pengguna',
            ],

            // D
            'delete' => [
                'confirm'              => 'Hapus akun :name? Tindakan ini tidak dapat dibatalkan.',
                'last_super_admin'     => 'Super admin terakhir tidak dapat dihapus.',
                'self'                 => 'Anda tidak dapat menghapus akun Anda sendiri.',
                'success'              => 'Pengguna berhasil dihapus.',
                'super_admin_required' => 'Hanya super admin yang dapat menghapus akun super admin.',
            ],

            // E
            'edit' => [
                'locked_hint' => 'Akun ini sedang terkunci. Buka kuncinya dari daftar pengguna setelah menyimpan perubahan.',
                'subtitle'    => 'Perbarui detail akun dan peran pengguna ini.',
                'title'       => 'Ubah pengguna',
            ],

            // F
            'form' => [
                'activation_hint' => 'Pengguna baru dimulai dalam status nonaktif. Kami akan mengirim tautan aktivasi agar mereka dapat membuat kata sandi sendiri.',
            ],

            // I
            'index' => [
                'description' => 'Kelola akun, berikan peran, aktifkan pengguna, dan selesaikan akun yang terkunci.',
                'empty'       => 'Tidak ada pengguna yang cocok dengan pencarian Anda.',
                'title'       => 'Manajemen pengguna',
            ],

            // R
            'roles_hint' => 'Berikan setidaknya satu peran untuk menentukan apa yang dapat diakses pengguna ini.',

            // S
            'status' => [
                'activated'   => 'Pengguna diaktifkan. Tautan aktivasi telah dikirim.',
                'deactivated' => 'Pengguna dinonaktifkan.',
                'self'        => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ],
            'store' => [
                'success' => 'Pengguna berhasil dibuat. Tautan aktivasi telah dikirim.',
            ],
            'super_admin_required' => 'Hanya super admin yang dapat mengelola peran super admin.',

            // U
            'unlock' => [
                'not_locked' => 'Akun ini tidak terkunci.',
                'success'    => 'Akun berhasil dibuka kuncinya.',
            ],
            'update' => [
                'last_super_admin' => 'Super admin terakhir harus tetap memiliki peran super admin.',
                'success'          => 'Pengguna berhasil diperbarui.',
            ],
        ],
    ],
];
