<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAndAdminTest extends TestCase
{
    public function test_homepage_is_accessible_and_admin_is_hidden(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('WIN');
        $response->assertSee('SOLUTIONS');
        $response->assertSee('Trusted Real Estate');
        $response->assertSee('Construction Partner');
        $response->assertDontSee('/admin');
        $response->assertDontSee('Operations ERP');
        $response->assertDontSee('Admin Panel');
    }

    public function test_properties_catalog_is_accessible(): void
    {
        $response = $this->get('/properties');
        $response->assertStatus(200);
        $response->assertSee('Verified Properties For Sale');
    }

    public function test_projects_page_is_accessible(): void
    {
        $response = $this->get('/projects');
        $response->assertStatus(200);
        $response->assertSee('Land Development Projects');
        $response->assertSee('FT Cabana Mailapitiya');
    }

    public function test_project_detail_and_downloads_work(): void
    {
        $project = Project::where('code', 'PRJ-CAB-001')->first();
        $this->assertNotNull($project);

        $response = $this->get('/projects/' . $project->code);
        $response->assertStatus(200);
        $response->assertSee($project->name);

        $pdfResponse = $this->get('/projects/' . $project->id . '/download-pdf');
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->get('/projects/' . $project->id . '/download-excel');
        $excelResponse->assertStatus(200);
    }

    public function test_lead_inquiry_submission_creates_record(): void
    {
        $response = $this->post('/inquiry', [
            'customer_name' => 'Test Investor',
            'customer_phone' => '077 000 1122',
            'customer_email' => 'investor@test.lk',
            'budget' => 35000000,
            'notes' => 'Interested in Kandy cabana development project.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('brokerage_leads', [
            'customer_name' => 'Test Investor',
            'customer_phone' => '077 000 1122',
        ]);
    }

    public function test_admin_login_screen_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('Sign in');
    }
}
