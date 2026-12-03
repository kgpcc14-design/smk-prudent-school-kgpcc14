<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    public function test_home_page_loads_with_tanaman_menu_and_without_qr(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SMK PRUDENT SCHOOL');
        $response->assertSee('Tanaman');
        $response->assertSee('Kumis Kucing');
        $response->assertSee('+62 857-7404-8128');
        $response->assertSee('images/school/alumni-dkv.jpg');
        $response->assertSee('videos/keseharian-perusahaan.mp4');
        $response->assertSee('docs/struktur-perusahaan-kgpcc014.pdf');
        $response->assertDontSee('QR Tanaman');
        $response->assertDontSee('Studio QR Code');
    }

    public function test_tanaman_catalog_page_loads_all_plants_without_qr(): void
    {
        $response = $this->get(route('plants.index'));

        $response->assertStatus(200);
        $response->assertSee('Ensiklopedia Tanaman');
        $response->assertDontSee('QR Code');

        foreach (config('plants', []) as $plant) {
            $response->assertSee($plant['name']);
            $response->assertSee($plant['code']);
        }
    }

    public function test_each_plant_detail_page_loads_without_qr_and_unknown_returns_404(): void
    {
        foreach (config('plants', []) as $plant) {
            $response = $this->get(route('plants.show', $plant['slug']));

            $response->assertStatus(200);
            $response->assertSee($plant['name']);
            $response->assertSee($plant['latin_name']);
            $response->assertDontSee('detail-qr-canvas');
        }

        $this->get(route('plants.show', 'tanaman-tidak-ada'))->assertStatus(404);
    }
}
