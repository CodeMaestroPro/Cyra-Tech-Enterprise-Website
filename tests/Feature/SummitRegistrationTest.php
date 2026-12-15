<?php

namespace Tests\Feature;

use App\Models\SummitRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SummitRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_available(): void
    {
        $this->get('/forum')->assertOk()->assertSee('Participant Registration Form');
    }

    public function test_registration_is_saved(): void
    {
        $this->post('/forum', $this->payload())
            ->assertRedirect('/forum')->assertSessionHas('summit_success');

        $this->assertDatabaseHas('summit_registrations', ['email' => 'participant@example.com', 'declaration' => true]);
        $registration = SummitRegistration::firstOrFail();
        $this->assertSame(['Education & EdTech'], $registration->interests);
        // SQLite does not enforce VARCHAR lengths, so check the MySQL limit explicitly.
        $this->assertLessThanOrEqual(40, strlen($registration->reference));
        $this->assertMatchesRegularExpression('/^FORUM-2026-[0-9A-HJKMNP-TV-Z]{26}$/', $registration->reference);
    }

    public function test_conditional_details_are_required(): void
    {
        $this->post('/forum', array_replace($this->payload(), [
            'category' => 'Other', 'interests' => ['Other'], 'has_showcase' => '1',
        ]))->assertSessionHasErrors(['category_other', 'interest_other', 'showcase_description']);
        $this->assertDatabaseCount('summit_registrations', 0);
    }

    public function test_invalid_submission_is_not_saved(): void
    {
        $this->post('/forum', array_replace($this->payload(), [
            'email' => 'invalid', 'category' => 'invalid', 'interests' => ['invalid'], 'declaration' => '0',
        ]))->assertSessionHasErrors(['email', 'category', 'interests.0', 'declaration']);
        $this->assertDatabaseCount('summit_registrations', 0);
    }

    private function payload(): array
    {
        return [
            'full_name' => 'Test Participant', 'phone' => '+2348001234567',
            'email' => 'participant@example.com', 'location' => 'Makurdi',
            'category' => 'Student / Young Talent', 'interests' => ['Education & EdTech'],
            'has_showcase' => '0', 'declaration' => '1',
        ];
    }
}
