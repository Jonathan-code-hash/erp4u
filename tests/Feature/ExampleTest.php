<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_contact_form_submits_to_acerca_de_page(): void
    {
        $this->get('/contactos')
            ->assertOk()
            ->assertSee('action="'.route('acercade.pagina').'"', false);

        $this->get(route('acercade.pagina'))
            ->assertOk()
            ->assertSee('Fernando Bento, MVC');
    }
}
