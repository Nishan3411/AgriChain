<?php

namespace Tests\Feature;

use App\Models\Farmer;
use App\Models\Consumer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_consumer_can_register_with_password_confirmation(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Consumer',
            'email' => 'consumer@example.com',
            'phone' => '1234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'consumer',
        ]);

        $response->assertRedirect(route('login.form'));
        $this->assertDatabaseHas('consumers', [
            'email' => 'consumer@example.com',
        ]);
    }

    public function test_farmer_login_sets_session_and_redirects(): void
    {
        $farmer = Farmer::create([
            'name' => 'Farmer One',
            'email' => 'farmer@example.com',
            'phone' => '555',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => $farmer->email,
            'password' => 'secret123',
            'role' => 'farmer',
        ]);

        $response->assertRedirect(route('farmer.dashboard'));
        $response->assertSessionHas('farmer_id', $farmer->id);
    }

    public function test_protected_dashboards_redirect_without_session(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login.form'));
        $this->get(route('farmer.dashboard'))->assertRedirect(route('login.form'));
        $this->get(route('consumer.dashboard'))->assertRedirect(route('login.form'));
    }
}
