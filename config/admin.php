<?php

return [

    // Hanya email di daftar ini yang boleh masuk ke /admin (login Google). Huruf besar/kecil diabaikan.
    // Sengaja ditulis di kode, bukan di .env, supaya tidak bisa melebar karena salah isi konfigurasi.
    'allowed_emails' => [
        'azzula4@gmail.com',
        'azzularivin4@gmail.com',
    ],

];
