<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_menampilkan_hello_world(): void
    {
        $this->get('/')->assertOk()->assertSee('Hello World!')->assertViewIs('home');
    }

    public function test_closure_route_mengembalikan_teks(): void
    {
        $response = $this->get('/helo')->assertOk();
        $this->assertSame('Hello World', $response->getContent());
    }

    public function test_controller_mengirim_data_ke_view(): void
    {
        $this->get('/hello')->assertOk()->assertViewIs('hello')->assertViewHas('pesan', 'Hello World')->assertSee(app()->version());
    }

    public function test_route_berparameter(): void
    {
        $this->get('/sapa/Bima')->assertOk()->assertSee('Halo, Bima!');
        $this->get('/sapa')->assertOk()->assertSee('Halo, Pengunjung!');
    }

    public function test_parameter_selain_huruf_ditolak(): void
    {
        $this->get('/sapa/<script>')->assertNotFound();
    }

    public function test_halaman_produk_mengambil_data_dari_model(): void
    {
        $this->get('/products')->assertOk()->assertSee('Belum ada produk');

        $this->seed(ProductSeeder::class);

        $this->get('/products')->assertOk()
            ->assertViewIs('product.display')
            ->assertSee('View display product siap', false)
            ->assertSeeInOrder(['Buku Tulis A5', 'Mouse Wireless', 'Pulpen Gel Hitam', 'Tas Ransel Laptop'])
            ->assertSee('Rp245.000');
    }

    public function test_route_yang_tidak_ada(): void
    {
        $this->get('/tidak-ada')->assertNotFound();
    }
}
