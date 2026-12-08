<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_role_cannot_view_student_records(): void
    {
        $user = User::factory()->create(['role' => 'pr_officer']);

        $this->actingAs($user)->get('/user/1')->assertForbidden();
        $this->actingAs($user)->get('/dashboard')->assertForbidden();
    }

    public function test_authorized_roles_can_view_student_records(): void
    {
        foreach (['president', 'education_coordinator'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get('/user/1')->assertOk();
        }
    }
}
