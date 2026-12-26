<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Analyze
    |--------------------------------------------------------------------------
    */

    'analyze' => [
        'title' => 'Analisis Kuis',
        'users_taken' => 'Pengguna yang Mengikuti Kuis',
        'latest_taken' => 'Berikut adalah daftar pengguna terbaru yang mengikuti kuis',
        'attempts_chart' => 'Grafik Percobaan',
        'question' => 'Pertanyaan',
        'correct' => 'Benar',
        'attempts' => 'Jumlah Percobaan',
        'most_chosen' => 'Paling Banyak Dipilih',
    ],

    /*
    |--------------------------------------------------------------------------
    | Publishing
    |--------------------------------------------------------------------------
    */

    'publish' => [
        'title' => 'Publikasi Kuis',

        'quiz_link' => [
            'title' => 'Tautan Kuis',
            'description' => 'Dapatkan URL yang mengarah ke kuis Anda sehingga dapat dibagikan di mana saja.',
            'allow_url' => 'Izinkan akses melalui URL kuis',
            'copy_share' => 'Salin dan bagikan URL ini melalui email, media sosial, website, blog, dan lainnya.',
        ],

        'access_code' => [
            'title' => 'Kode Akses',
            'description' => 'Buat kode akses untuk dibagikan kepada pengguna yang diizinkan mengikuti kuis.',
            'url' => 'Kode Akses',
            'provide_code' => 'Berikan kode ini kepada responden agar dapat mengakses kuis ini',
        ],

        'private_quiz' => [
            'title' => 'Kuis Privat',
            'description' => 'Atur kuis menjadi privat sehingga hanya pengguna yang diizinkan atau memiliki kode akses yang dapat mengikuti kuis',
        ],

        'download_pdf' => [
            'title' => 'Unduh PDF',
            'description' => 'Buat file PDF.',
            'print_download' => 'Cetak atau unduh kuis Anda dalam format PDF',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    'configuration' => [
        'title' => 'Konfigurasi Kuis',

        'publish_quiz' => [
            'title' => 'Publikasikan Kuis',
            'description' => 'Atur kuis menjadi dipublikasikan agar muncul dalam daftar kuis',
        ],

        'private_quiz' => [
            'title' => 'Kuis Privat',
            'description' => 'Atur kuis menjadi privat sehingga hanya pengguna yang diizinkan atau memiliki kode akses yang dapat memainkan kuis',
        ],

        'replayable_quiz' => [
            'title' => 'Kuis Dapat Diulang',
            'description' => 'Pengguna dapat mengulang kuis tanpa batas',
        ],

        'shuffle_questions' => [
            'title' => 'Acak Pertanyaan',
            'description' => 'Acak urutan pertanyaan',
        ],

        'shuffle_options' => [
            'title' => 'Acak Pilihan jawaban',
            'description' => 'Acak urutan pilihan jawaban',
        ],

        'show_questions' => [
            'title' => 'Tampilkan Pertanyaan',
            'description' => 'Tampilkan pratinjau pertanyaan pada halaman detail kuis',
        ],

        'show_review' => [
            'title' => 'Tampilkan Review',
            'description' => 'Tampilkan review pada halaman hasil setelah menyelesaikan kuis',
        ],

        'display_mode' => 'Mode Tampilan',
        'difficulty' => 'Tingkat Kesulitan',

        'expire_quiz' => [
            'title' => 'Kedaluwarsa Kuis',
            'description' => 'Setel kuis kedaluwarsa',
        ],

        'max_attempt' => [
            'title' => 'Percobaan Maksimal',
            'description' => 'Atur angka 0 untuk percobaan tak terbatas.',
        ],

        'theme_color' => [
            'title' => 'Warna Tema',
            'description' => 'Pilih warna tema untuk kuis',
        ],

        'limit_time' => 'Batas waktu (detik)',

        'grades' => [
            'title' => 'Nilai',
            'value' => 'Nilai',
            'unit' => 'Satuan',
            'description' => 'Tentukan rentang nilai berdasarkan poin atau persentase',
            'grade_unit' => 'Satuan Grade',
            'select_unit' => 'Pilih satuan',
            'from' => 'Dari',
            'not_less_than' => 'tidak kurang dari',
            'grade' => 'Grade',
            'descriptive_grade' => 'Deskripsi grade',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Manajemen Pertanyaan
    |--------------------------------------------------------------------------
    */

    'manage' => [
        'title' => 'Kelola Pertanyaan',
        'add_question' => 'Tambah soal',
    ],

    'import_csv' => 'Impor Soal',
    'import_csv_description' => 'Unggah file CSV berisi soal dan pilihan jawaban.',

    'question_bank' => [
        'title' => 'Bank Soal',
        'show_question' => 'Menampilkan pertanyaan dari:',
        'search_quiz_placeholder' => 'Ketik minimal 2 karakter untuk mencari kuis...',
        'search_question_placeholder' => 'Ketik untuk mencari di bank soal...',
    ],

    /*
    |--------------------------------------------------------------------------
    | Form Pertanyaan
    |--------------------------------------------------------------------------
    */

    'fields' => [
        'question' => 'Pertanyaan',
        'explanation' => 'Penjelasan',
        'hint' => 'Petunjuk',
        'type' => 'Tipe',
        'difficulty' => 'Kesulitan',
        'points' => 'Poin',
        'time' => 'Waktu',
        'options' => 'Soal',
        'question_text' => 'Teks Pertanyaan',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Skor
    |--------------------------------------------------------------------------
    */

    'scoring' => [
        'enable_correct_only' => 'Aktifkan skor hanya untuk jawaban benar',
        'points_correct' => 'Poin untuk jawaban benar',
        'points_incorrect' => 'Poin untuk jawaban salah',
    ],

    /*
    |--------------------------------------------------------------------------
    | Profile page
    |--------------------------------------------------------------------------
    */

    'profile' => [
        'joined' => 'Bergabung',
        'statistics' => 'Statistik',
        'edit_profile' => 'Ubah profile',
        'create_quiz' => 'Buat Kuis',
        'taken_quiz' => 'Ambil Kuis',
        'bookmarks' => 'Bookmark',
        'total_points' => 'Total Point',
        'see_all' => 'Lihat Semua',
        'warning_taken' => 'Kamu belum pernah mengambil kuis.',
        'warning_quizzes' => 'Kamu belum pernah membuat kuis.',
    ],

    'all_quizzes' => 'Daftar kuis',
    'back_quizzes' => 'Ke daftar kuis',
];
