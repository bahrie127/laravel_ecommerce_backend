<?php

use Illuminate\Support\Facades\Route;

// Tidak ada panel web: login hanya di app. Halaman demo (unduh APK + akun demo) juga dibuka lewat /login dan /masuk
// supaya tautan demo sama dengan proyek lain.
Route::view('/', 'welcome');
Route::view('/login', 'welcome');
Route::view('/masuk', 'welcome');
