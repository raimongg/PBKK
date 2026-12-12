<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutingViewTest extends TestCase
{
    public function test_home_route_renders_hello_world_view(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('hello');
        $response->assertSee('Hello, World!');
    }

    public function test_about_route_passes_data_to_view(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertViewIs('about');
        $response->assertSee('Tentang Proyek Ini');
        $response->assertSee('Basic Routing');
    }

    public function test_greet_route_handles_default_parameter_query_and_empty_input(): void
    {
        $this->get('/sapa')
            ->assertStatus(200)
            ->assertViewIs('greet')
            ->assertSee('Halo, Mahasiswa!');

        $this->get('/sapa/Dunia')
            ->assertStatus(200)
            ->assertSee('Halo, Dunia!');

        $this->get('/sapa?nama=Laravel')
            ->assertStatus(200)
            ->assertSee('Halo, Laravel!');

        $this->get('/sapa?nama=')
            ->assertStatus(200)
            ->assertSee('Input nama masih kosong');
    }

    public function test_hello_text_route_returns_plain_text(): void
    {
        $response = $this->get('/hello-text');

        $response->assertStatus(200);
        $response->assertSee('Hello World langsung dari Route Closure (tanpa file View).');
    }
}
