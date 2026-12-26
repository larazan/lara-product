<?php

return [
    'title' => 'Panduan Membuat Soal Matematika dengan KaTeX',
    'heading' => 'Cara Membuat Soal Matematika Menggunakan KaTeX',
    'intro_1' => 'Fitur pembuat soal kami telah dilengkapi dengan integrasi KaTeX (LaTeX) untuk memudahkan penulisan rumus matematika, fisika, dan kimia secara presisi.',
    'intro_2' => 'Anda dapat menulis rumus matematika baik di dalam kalimat (inline) maupun di baris baru secara terpisah (block display). Simak langkah-langkah penggunaannya di bawah ini.',
    'section_title' => 'Langkah-Langkah Penulisan Rumus',
    'steps' => [
        '1' => 'Untuk membuat rumus di dalam kalimat (Inline), apit sintaks LaTeX menggunakan satu tanda dollar ($). Contoh: $x^2 + y^2 = r^2$.',
        '2' => 'Untuk membuat rumus di baris terpisah (Block), apit sintaks LaTeX menggunakan dua tanda dollar ($$). Contoh: $$\\int_{0}^{\\pi} \\sin(x)dx$$.',
        '3' => 'Gunakan sintaks \\frac{pembilang}{penyebut} untuk membuat bentuk pecahan matematika.',
        '4' => 'Untuk menyusun matriks atau sistem persamaan, gunakan lingkungan \\begin{bmatrix}...\\end{bmatrix} atau \\begin{cases}...\\end{cases}.',
        '5' => 'Tekan tombol Preview untuk melihat hasil tampilan visual rumus sebelum menyimpan soal.',
        '6' => 'Simpan soal Anda dan rumus KaTeX akan dirender secara otomatis pada lembar ujian siswa.'
    ],
    'cheatsheet_title' => 'Referensi Sintaks LaTeX (Matematika & Fisika)',
    'cheatsheet_intro' => 'Berikut adalah daftar lengkap sintaks LaTeX yang paling sering digunakan untuk menyusun soal Matematika dan Fisika:',
    'categories' => [
        'algebra' => 'Matematika Dasar & Aljabar',
        'trigonometry' => 'Trigonometri & Geometri',
        'calculus' => 'Kalkulus & Analisis',
        'matrices' => 'Matriks & Sistem Persamaan',
        'physics' => 'Simbol Fisika & Vektor',
        'greek' => 'Huruf Yunani (Greek Letters)'
    ],
    'footer' => 'Selamat mencoba! Jika Anda mengalami kesulitan dalam format sintaks LaTeX, Anda bisa memanfaatkan tombol bantuan matematika yang tersedia di toolbar editor.'
];
