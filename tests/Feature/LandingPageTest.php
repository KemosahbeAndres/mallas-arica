<?php

namespace Tests\Feature;

use Database\Seeders\FaqSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Mallas Arica Jacob');
        $response->assertSee('Ventanas');
    }

    public function test_el_navbar_enlaza_al_login_del_panel_admin(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ingresar')
            ->assertSee(route('admin.login'), false);
    }

    public function test_el_hero_y_nosotros_destacan_la_antiguedad_de_la_empresa(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeInOrder(['2012', '2012']);
    }

    public function test_la_landing_incluye_schema_local_business_y_faq(): void
    {
        $this->seed(FaqSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('"@type":"LocalBusiness"', false);
        $response->assertSee('"@type":"FAQPage"', false);
    }

    public function test_el_sitemap_responde_como_xml_e_incluye_la_home(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee(url('/'), false);
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
    }

    public function test_robots_txt_referencia_el_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_rutas_antiguas_de_wix_redirigen_301(): void
    {
        $this->get('/page4')->assertRedirect('/#nosotros')->assertStatus(301);
        $this->get('/servicios')->assertRedirect('/#servicios')->assertStatus(301);
        $this->get('/faq')->assertRedirect('/#faq')->assertStatus(301);
    }
}
