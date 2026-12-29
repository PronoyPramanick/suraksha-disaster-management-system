<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VolunteerTask;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_assigns_and_only_the_assignee_updates_status(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create(['role' => 'admin']);
        $volunteer = User::factory()->create(['role' => 'volunteer']);
        $other = User::factory()->create(['role' => 'volunteer']);
        $citizen = User::factory()->create(['role' => 'citizen']);
        $data = ['title' => 'Deliver water', 'type' => 'Relief', 'location' => 'Sylhet', 'priority' => 'High',
            'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'), 'assigned_to' => $volunteer->id];

        $this->actingAs($citizen)->get(route('volunteer-tasks.index'))->assertForbidden();
        $this->actingAs($volunteer)->post(route('volunteer-tasks.store'), $data)->assertForbidden();
        $this->actingAs($admin)->post(route('volunteer-tasks.store'), ['assigned_to' => $citizen->id] + $data)->assertSessionHasErrors('assigned_to');
        $this->actingAs($admin)->post(route('volunteer-tasks.store'), $data)->assertSessionHasNoErrors();

        $task = VolunteerTask::firstOrFail();
        $this->actingAs($other)->patch(route('volunteer-tasks.status', $task), ['status' => 'Completed'])->assertForbidden();
        $this->actingAs($volunteer)->get(route('volunteer-tasks.index'))->assertOk()->assertSee('Deliver water');
        $this->actingAs($volunteer)->patch(route('volunteer-tasks.status', $task), ['status' => 'Completed'])->assertSessionHasNoErrors();
        $this->assertNotNull($task->fresh()->completed_at);
        $this->actingAs($admin)->get(route('volunteer-tasks.index'))->assertOk()->assertSee('Completed (1)');
    }
}
