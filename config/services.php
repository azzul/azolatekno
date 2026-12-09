<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'google_recaptcha' => [
    'sitekey' => env('NOCAPTCHA_SITEKEY'),
    'secret' => env('NOCAPTCHA_SECRET'),
    ],

    'google_pagespeed' => [
        // Dipakai tool "Cek Kecepatan & Core Web Vitals". Ambil gratis di
        // https://console.cloud.google.com/apis/credentials (aktifkan "PageSpeed Insights API"),
        // lalu isi GOOGLE_PAGESPEED_API_KEY di .env. Tanpa key, tool ini menampilkan pesan error.
        'key' => env('GOOGLE_PAGESPEED_API_KEY'),
    ],

    // Kunci untuk membuka /sitemap dan /llms (regenerate file) tanpa login: /sitemap?key=...
    'sitemap_regen_key' => env('SITEMAP_REGEN_KEY'),

    // Login /admin lewat Google. Buat OAuth Client (Web application) di https://console.cloud.google.com/apis/credentials
    // lalu isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di .env. Authorized redirect URI harus sama persis dengan
    // GOOGLE_REDIRECT_URI, contoh: https://azolatekno.com/admin/oauth/google/callback
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', rtrim(env('CANONICAL_URL', 'https://azolatekno.com'), '/') . '/admin/oauth/google/callback'),
    ],

    'unsplash' => [
        // Dipakai tool "Cari Foto Gratis untuk Konten". Daftar gratis di
        // https://unsplash.com/developers, buat App, salin "Access Key",
        // lalu isi UNSPLASH_ACCESS_KEY di .env. Tanpa key, tool ini menampilkan pesan error.
        'key' => env('UNSPLASH_ACCESS_KEY'),
    ],

    'urlhaus' => [
        // Dipakai tool "Cek Keamanan Link". Auth-Key gratis: login di
        // https://auth.abuse.ch/ (pakai akun Google/GitHub/LinkedIn/X),
        // generate "Auth-Key" di bagian Optional, lalu isi URLHAUS_AUTH_KEY
        // di .env. Tanpa key, tool ini menampilkan pesan error.
        'key' => env('URLHAUS_AUTH_KEY'),
    ],
];
