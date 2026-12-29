<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Bangladesh Relief Network', 'organization_type' => 'NGO', 'contact_person' => 'Amina Rahman',
            'phone' => '+8801700000000', 'email' => 'hello@brn.example', 'website' => 'https://brn.example',
            'office_address' => '12 Relief Road', 'district' => 'Dhaka', 'service_areas' => ['Dhaka', 'Sylhet'],
            'assistance_types' => ['Food Distribution', 'Medical Assistance'], 'description' => 'Emergency response partner.',
            'public_contact_allowed' => true,
        ], $overrides);
    }

    public function test_authenticated_user_can_submit_a_pending_organization(): void
    {
        $user = User::factory()->create(['role' => 'citizen']);
        $this->actingAs($user)->post(route('organizations.store'), $this->data())->assertRedirect(route('organizations.index'));
        $this->assertDatabaseHas('organizations', ['name' => 'Bangladesh Relief Network', 'status' => 'Pending', 'submitted_by' => $user->id]);
    }

    public function test_organization_validation_rejects_missing_name_and_assistance(): void
    {
        $this->actingAs(User::factory()->create())->post(route('organizations.store'), $this->data(['name' => '', 'assistance_types' => []]))->assertSessionHasErrors(['name', 'assistance_types']);
    }

    public function test_admin_can_review_edit_and_delete_organization(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $organization = Organization::create($this->data(['status' => 'Pending', 'submitted_by' => $admin->id]));
        $this->actingAs($admin)->patch(route('admin.organizations.review', $organization), ['status' => 'Verified'])->assertSessionHasNoErrors();
        $this->assertSame('Verified', $organization->fresh()->status);
        $this->actingAs($admin)->put(route('admin.organizations.update', $organization), $this->data(['name' => 'Updated Relief Network']))->assertRedirect();
        $this->assertDatabaseHas('organizations', ['name' => 'Updated Relief Network']);
        $this->actingAs($admin)->delete(route('admin.organizations.destroy', $organization))->assertRedirect();
        $this->assertDatabaseMissing('organizations', ['id' => $organization->id]);
    }

    public function test_public_directory_only_shows_verified_and_supports_search_and_filters(): void
    {
        Organization::create($this->data(['name' => 'Verified Food Aid', 'status' => 'Verified']));
        Organization::create($this->data(['name' => 'Pending Food Aid', 'status' => 'Pending']));
        Organization::create($this->data(['name' => 'Verified Rescue Group', 'status' => 'Verified', 'organization_type' => 'Government', 'assistance_types' => ['Emergency Rescue'], 'district' => 'Chattogram']));

        $this->get(route('organizations.index', ['search' => 'Food', 'type' => 'NGO', 'district' => 'Sylhet', 'assistance' => 'Food Distribution']))
            ->assertOk()->assertSee('Verified Food Aid')->assertDontSee('Pending Food Aid')->assertDontSee('Verified Rescue Group');
    }

    public function test_public_contact_details_are_hidden_when_permission_is_denied(): void
    {
        $organization = Organization::create($this->data(['status' => 'Verified', 'public_contact_allowed' => false]));
        $this->get(route('organizations.show', $organization))->assertOk()->assertDontSee('hello@brn.example')->assertDontSee('+8801700000000')->assertSee('not publicly available');
    }
}
