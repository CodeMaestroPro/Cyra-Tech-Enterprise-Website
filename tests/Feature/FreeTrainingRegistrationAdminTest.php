<?php

namespace Tests\Feature;

use App\Models\FreeTrainingRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreeTrainingRegistrationAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guests_cannot_access_free_training_registrations(): void
    {
        $this->get(route('admin.free-training.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_free_training_registrations(): void
    {
        $user = User::query()->where('email', config('cyra.admin.email'))->firstOrFail();

        FreeTrainingRegistration::query()->create([
            'reference' => 'FTR-CT-001',
            'name' => 'Ada Student',
            'email' => 'ada.student@example.com',
            'phone' => '+234 800 111 2222',
            'date_of_birth' => '2002-04-18',
            'gender' => 'female',
            'state' => 'FCT',
            'city' => 'Abuja',
            'program' => 'ai-automation',
            'skill_level' => 'beginner',
            'has_tech_experience' => false,
            'status' => 'registered',
        ]);

        $this->actingAs($user)
            ->get(route('admin.free-training.index'))
            ->assertOk()
            ->assertViewIs('admin.free-training.index')
            ->assertSee('Free Training')
            ->assertSee('FTR-CT-001')
            ->assertSee('Ada Student')
            ->assertSee('AI Automation');

        $this->actingAs($user)
            ->get(route('admin.free-training.show', 'FTR-CT-001'))
            ->assertOk()
            ->assertSee('Ada Student')
            ->assertSee('AI Automation')
            ->assertSee('Abuja');
    }

    public function test_admin_can_filter_free_training_registrations_by_course(): void
    {
        $user = User::query()->where('email', config('cyra.admin.email'))->firstOrFail();

        $this->createRegistration([
            'reference' => 'FTR-CT-001',
            'name' => 'Ada Student',
            'email' => 'ada.student@example.com',
            'phone' => '+234 800 111 2222',
            'program' => 'ai-automation',
        ]);
        $this->createRegistration([
            'reference' => 'FTR-CT-002',
            'name' => 'Chidi Student',
            'email' => 'chidi.student@example.com',
            'phone' => '+234 800 333 4444',
            'program' => 'cyber-security',
        ]);

        $this->actingAs($user)
            ->get(route('admin.free-training.index', ['program' => 'cyber-security']))
            ->assertOk()
            ->assertSee('Cyber Security applicants')
            ->assertSee('Chidi Student')
            ->assertDontSee('Ada Student')
            ->assertSee('Download Cyber Security PDF')
            ->assertDontSee('Download by course')
            ->assertSee(route('admin.free-training.export', ['program' => 'cyber-security'], false), false);
    }

    public function test_admin_can_download_filtered_free_training_registrations_as_pdf(): void
    {
        $user = User::query()->where('email', config('cyra.admin.email'))->firstOrFail();

        $this->createRegistration([
            'reference' => 'FTR-CT-001',
            'name' => 'Ada Student',
            'email' => 'ada.student@example.com',
            'phone' => '+234 800 111 2222',
            'program' => 'ai-automation',
        ]);
        $this->createRegistration([
            'reference' => 'FTR-CT-002',
            'name' => 'Chidi Student',
            'email' => 'chidi.student@example.com',
            'phone' => '+234 800 333 4444',
            'program' => 'cyber-security',
        ]);

        $all = $this->actingAs($user)->get(route('admin.free-training.export'));
        $all->assertOk();
        $all->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $all->getContent());
        $this->assertStringContainsString('All courses', $all->getContent());
        $this->assertStringContainsString('Ada Student', $all->getContent());
        $this->assertStringContainsString('Chidi Student', $all->getContent());

        $filtered = $this->actingAs($user)->get(route('admin.free-training.export', [
            'program' => 'ai-automation',
        ]));
        $filtered->assertOk();
        $filtered->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Ada Student', $filtered->getContent());
        $this->assertStringNotContainsString('Chidi Student', $filtered->getContent());
        $this->assertStringContainsString('AI Automation', $filtered->getContent());
    }

    public function test_guests_cannot_download_free_training_registrations(): void
    {
        $this->get(route('admin.free-training.export'))
            ->assertRedirect(route('login'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createRegistration(array $overrides): FreeTrainingRegistration
    {
        return FreeTrainingRegistration::query()->create(array_merge([
            'date_of_birth' => '2002-04-18',
            'gender' => 'female',
            'state' => 'FCT',
            'city' => 'Abuja',
            'skill_level' => 'beginner',
            'has_tech_experience' => false,
            'status' => 'registered',
        ], $overrides));
    }
}
