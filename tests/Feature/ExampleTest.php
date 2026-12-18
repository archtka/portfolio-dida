<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_all_portfolio_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Nabila Tajdida');
        $response->assertSee('App Pegawai (HRIS &amp; RESTful API)', false);
        $response->assertSee('TechNova (Pelaporan Infrastruktur Jalan)');
        $response->assertSee('Pemandu LKMM PENS');
        $response->assertSee('nblatajdida@gmail.com');
    }

    public function test_project_detail_page_renders_correctly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/projects/app-pegawai')
            ->assertOk()
            ->assertSee('App Pegawai (HRIS &amp; RESTful API)', false)
            ->assertSee('Laravel Sanctum');

        $this->get('/projects/tidak-ada')
            ->assertNotFound();
    }

    public function test_contact_form_validates_and_persists_message(): void
    {
        $this->from('/')->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'subject' => 'Hi',
            'message' => 'Pendek',
        ])->assertRedirect('/')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->from('/')->post('/contact', [
            'name' => 'HRD Perusahaan',
            'email' => 'hrd@company.com',
            'subject' => 'Undangan Interview Magang',
            'message' => 'Halo Nabila, kami tertarik mengundang Anda untuk wawancara posisi Web Developer.',
        ])->assertRedirect('/#selv-deck')->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'hrd@company.com',
            'subject' => 'Undangan Interview Magang',
        ]);
    }
}
