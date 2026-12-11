<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalisdevPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_homepage_renders_seeded_portfolios(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Salisdev')
            ->assertSee('Prontu Servi (Super App)')
            ->assertSee('ZKTeco Biometric Attendance');
    }

    public function test_locale_switcher_updates_session_and_translations(): void
    {
        $this->get('/lang/tet')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Portfóliu Interativu');
    }

    public function test_contact_form_persists_message(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'Maria Gusmao',
            'email' => 'maria@example.com',
            'subject' => 'Enterprise Network Audit',
            'message' => 'We need MikroTik VLAN hardening for our Dili office.',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'maria@example.com',
            'subject' => 'Enterprise Network Audit',
        ]);
    }

    public function test_ai_chat_and_lead_capture_endpoints(): void
    {
        $chatResponse = $this->postJson('/api/chat', [
            'message' => 'I want to request a project quote for a mobile app',
            'history' => [],
        ]);

        $chatResponse->assertOk()
            ->assertJsonStructure(['reply', 'mode', 'show_lead_form'])
            ->assertJson(['show_lead_form' => true]);

        $leadResponse = $this->postJson('/api/leads', [
            'visitor_name' => 'Carlos Pereira',
            'contact_info' => '+670 7700 1122',
            'project_interest' => 'Flutter delivery app for Dili',
            'conversation_summary' => 'Requested quote via Salisdev AI.',
        ]);

        $leadResponse->assertCreated();
        $this->assertDatabaseHas('chat_leads', [
            'visitor_name' => 'Carlos Pereira',
            'status' => 'new',
        ]);
    }

    public function test_admin_can_login_and_access_cms_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $login = $this->post('/admin/login', [
            'email' => 'admin@salisdev.com',
            'password' => 'Salisdev@2026',
        ]);

        $login->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Overview');
    }
}
