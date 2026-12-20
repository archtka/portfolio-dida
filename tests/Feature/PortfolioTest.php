<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check_endpoint_returns_ok(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_home_page_renders_all_portfolio_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Nabila Tajdida');
        $response->assertSee('App Pegawai (HRIS &amp; RESTful API)', false);
        $response->assertSee('TechNova — Road Infrastructure Reporting');
        $response->assertSee('LKMM PENS Facilitators');
    }

    public function test_sub_pages_render_correctly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/about')->assertOk()->assertSee('Politeknik Elektronika Negeri Surabaya');
        $this->get('/projects')->assertOk()->assertSee('App Pegawai (HRIS &amp; RESTful API)', false);
        $this->get('/experience')->assertOk()->assertSee('LKMM PENS Facilitators');
        $this->get('/contact')->assertOk()->assertSee(config('portfolio.email'));
    }

    public function test_project_detail_page_renders_correctly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/projects/app-pegawai')
            ->assertOk()
            ->assertSee('App Pegawai (HRIS &amp; RESTful API)', false)
            ->assertSee('Laravel Sanctum');

        $this->get('/projects/dayoff-pdbl')
            ->assertOk()
            ->assertSee('https://github.com/pens-pbl/dayoff-landing-page')
            ->assertSee('https://dayoff.southeastasia.cloudapp.azure.com/')
            ->assertSee('play.google.com/store/apps/details?id=ac.id.pens.it.labs.dayoff');

        $this->get('/projects/ajakmain-inlife')
            ->assertOk()
            ->assertSee('https://inlife-evoting.vercel.app/');

        $this->get('/projects/autoscore')
            ->assertOk()
            ->assertSee('Frontend Developer');

        $this->get('/projects/technova')
            ->assertOk()
            ->assertSee('3-person team')
            ->assertSee('Fullstack Next.js Developer');

        $this->get('/projects/uts-portal-pens')
            ->assertNotFound();

        $this->get('/projects/does-not-exist')
            ->assertNotFound();
    }

    public function test_contact_form_validates_and_persists_message(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => 'Hi',
            'message' => 'Short',
        ])->assertRedirect('/contact')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->from('/contact')->post('/contact', [
            'name' => 'Hiring Manager',
            'email' => 'hr@company.com',
            'subject' => 'Internship Interview Invitation',
            'message' => 'Hello Nabila, we would love to invite you for a Web Developer internship interview.',
        ])->assertRedirect('/contact')->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'hr@company.com',
            'subject' => 'Internship Interview Invitation',
        ]);
    }
}
