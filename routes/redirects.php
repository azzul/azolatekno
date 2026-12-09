<?php

use Illuminate\Support\Facades\Route;

// Daftar redirect 301 ada di config/redirects.php. File ini dimuat paling atas routes/web.php
// supaya menang atas route /layanan/{slug} dan catch-all /{slug_content}.
foreach (config('redirects.map', []) as $from => $to) {
    Route::redirect($from, $to, 301);
}
