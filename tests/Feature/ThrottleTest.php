<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_throttled_after_five_attempts_per_email(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'victim@example.com', 'password' => 'x'])
                ->assertStatus(302);
        }

        $this->post('/login', ['email' => 'Victim@example.com', 'password' => 'x'])
            ->assertStatus(429);
    }

    public function test_login_is_throttled_per_ip_across_emails(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        for ($i = 0; $i < 20; $i++) {
            $this->post('/login', ['email' => "user{$i}@example.com", 'password' => 'x'])
                ->assertStatus(302);
        }

        $this->post('/login', ['email' => 'another@example.com', 'password' => 'x'])
            ->assertStatus(429);
    }

    public function test_registration_is_throttled_after_ten_attempts(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        for ($i = 0; $i < 10; $i++) {
            $this->post('/reg/submit', [])->assertStatus(302);
        }

        $this->post('/reg/submit', [])->assertStatus(429);
    }
}
