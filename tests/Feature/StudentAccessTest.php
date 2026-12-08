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

    public function test_login_redirects_by_role(): void
    {
        $president = User::factory()->create(['role' => 'president']);
        $prOfficer = User::factory()->create(['role' => 'pr_officer']);

        $this->post('/login', ['email' => $president->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->post('/logout');
        auth()->logout();

        $this->post('/login', ['email' => $prOfficer->email, 'password' => 'password'])
            ->assertRedirect('/home');
    }
}
