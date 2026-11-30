<?php

namespace Tests\Feature;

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
}
