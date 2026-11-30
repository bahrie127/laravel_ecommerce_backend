<?php

use Illuminate\Support\Facades\Route;

// Tidak ada panel web: login hanya di app. Halaman demo (unduh APK, coba di browser, akun demo) juga dibuka lewat
// /login dan /masuk supaya tautan demo sama dengan proyek lain.
Route::view('/', 'welcome');
Route::view('/login', 'welcome');
Route::view('/masuk', 'welcome');

Route::get('/coba/{app}', function (string $app) {
    $apps = config('demo.apps');
    abort_unless(isset($apps[$app]) && file_exists(public_path($apps[$app]['path'].'/index.html')), 404);
    $other = array_key_first(array_diff_key($apps, [$app => true]));

    return view('coba', ['app' => $apps[$app] + ['other_url' => "/coba/{$other}", 'other_name' => $apps[$other]['name']]]);
})->whereIn('app', ['pembeli', 'penjual']);
