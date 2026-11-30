<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_demo_menampilkan_kedua_app_dan_akun_demo(): void
    {
        foreach (['/', '/login', '/masuk'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Pasar Live — Marketplace Multi-Toko')
                ->assertSee('andi@pasarlive.test')
                ->assertSee('batiklestari@pasarlive.test');
        }
    }

    public function test_coba_di_browser_hanya_tampil_bila_build_web_ada(): void
    {
        $index = public_path('penjual/index.html');
        $existed = File::exists($index);

        if (! $existed) {
            $this->get('/coba/penjual')->assertNotFound();
            File::ensureDirectoryExists(dirname($index));
            File::put($index, '<html></html>');
        }

        try {
            $this->get('/')->assertSee(url('/coba/penjual'));
            $this->get('/coba/penjual')
                ->assertOk()
                ->assertSee(asset('penjual').'/', false)
                ->assertSee('batiklestari@pasarlive.test')
                ->assertSee(url('/coba/pembeli'));
            $this->get('/coba/admin')->assertNotFound();
        } finally {
            if (! $existed) {
                File::deleteDirectory(dirname($index));
            }
        }
    }
}
