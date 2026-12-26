<?php

return [

    // general
    'category' => 'Kategori',
    'points' => 'Poin',
    'questions' => 'Soal',
    'time' => 'Waktu',
    'published' => 'Dibuat',
    'please_login' => 'Login dulu untuk mulai Kuis',
    'start_quiz' => 'Mulai Kuis',
    'take_quiz' => 'Ambil Kuis',
    'all' => 'Semua',

    /*
    |--------------------------------------------------------------------------
    | Pembuatan Kuis
    |--------------------------------------------------------------------------
    */

    'create' => [
        'title' => 'Tambah Kuis Baru',
        'new' => 'Buat Kuis',
        'add_question' => 'Tambah pertanyaan',
    ],

    'edit' => [
        'title' => 'Ubah Kuis',
    ],

    'delete' => [
        'title' => 'Hapus Kuis',
    ],

    'fields' => [
        'category' => 'Kategori',
        'type' => 'Tipe',
        'title' => 'Judul',
        'description' => 'Deskripsi',
        'tags' => 'Tag',
        'difficulty' => 'Tingkat Kesulitan',
        'display_mode' => 'Mode Tampilan',
        'locale' => 'Bahasa',
        'time' => 'Waktu',
    ],


    'instruction' => 'Petunjuk Kuis',
    'instruction_desc' => 'Silakan baca petunjuk berikut sebelum memulai kuis.',
    'instruction_info' => 'Pastikan Anda berada di tempat yang nyaman, koneksi internet stabil, dan jangan menutup browser selama kuis berlangsung.',

    'number_of_questions' => 'Soal',
    'time_limit' => 'Durasi',
    'attempts_allowed' => 'Percobaan',
    'passmark' => 'Nilai',
    'unlimited' => 'Tidak terbatas',
    'limited' => 'Terbatas',
    'display_mode' => 'Display Mode',

    'display_all_on_one_page' => 'Satu halaman',
    'display_one_on_one_page' => 'Satu per satu',
    'question_shuffle' => 'Pertanyaan diacak',
    'option_shuffle' => 'Pilihan jawaban diacak',
    'can_go_back' => 'Anda dapat kembali dan mengubah jawaban',
    'correct_score' => 'Skor Benar',
    'wrong_score' => 'Skor Salah',

    'continue' => 'Lanjut',

    'passed' => [
        'title' => 'Selamat',
        'message' => 'Kamu berhasil melewati batas kelulusan',
        'score' => 'Skor kamu',
        'continue' => 'Lanjutkan',
    ],

    'correct' => 'Benar',
    'unanswered' => 'Kosong',
    'incorrect' => 'Salah',

    //
    'question_count' => 'Jumlah Soal',
    'duration' => 'Durasi',
    'select_mode' => 'Pilih Mode Pengerjaan',

    'test_mode' => [
        'title' => 'Mode Ujian',
        'description' => 'Menggunakan timer resmi. Pembahasan lengkap tersedia setelah menyelesaikan seluruh soal.',
    ],

    'practice_mode' => [
        'title' => 'Mode Latihan',
        'description' => 'Tanpa timer. Jawaban, kunci, dan pembahasan tampil segera setelah Anda konfirmasi tiap soal.',
    ],

    'quiz_mode' => [
        'all' => [
            'title' => 'Semua Soal Sekaligus',
            'description' => 'Seluruh soal ditampilkan dalam satu halaman panjang (scroll down).',
        ],
        'one_by_one' => [
            'title' => 'Satu Per Satu',
            'description' => 'Menampilkan satu soal per halaman dengan tombol Next.',
        ],
        'cbt' => [
            'title' => 'Mode CBT (Computer Based Test)',
            'description' => 'Simulasi ujian resmi dengan timer, nomor soal grid, dan proteksi layar.',
        ],
    ]
];
