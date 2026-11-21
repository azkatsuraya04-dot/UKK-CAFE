<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Pengujian registrasi, login, logout, dan ganti password Pelanggan melalui API. */
class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_with_phone_number(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Pelanggan Test',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'manager',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.role', 'pelanggan')
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'phone', 'role'],
            ]);

        $user = User::where('phone', '081234567890')->firstOrFail();

        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertSame('pelanggan', $user->role);
    }

    public function test_registration_rejects_duplicate_phone(): void
    {
        $this->createUser();

        $this->postJson('/api/register', [
            'name' => 'Pelanggan Kedua',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertUnprocessable();
    }

    public function test_registration_rejects_invalid_phone(): void
    {
        foreach (['08123ABC', '081234567'] as $phone) {
            $this->postJson('/api/register', [
                'name' => 'Pelanggan Test',
                'phone' => $phone,
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])->assertUnprocessable();
        }
    }

    public function test_customer_can_login_with_phone_number(): void
    {
        $this->createUser();

        $this->postJson('/api/login', [
            'phone' => '081234567890',
            'password' => 'password123',
        ])->assertOk()
          ->assertJsonPath('user.role', 'pelanggan')
          ->assertJsonStructure(['token', 'user']);
    }

    public function test_staff_cannot_login_through_customer_api(): void
    {
        $this->createUser('kasir');

        $this->postJson('/api/login', [
            'phone' => '081234567890',
            'password' => 'password123',
        ])->assertUnauthorized();
    }

    public function test_customer_can_logout(): void
    {
        $user = $this->createUser();
        $token = $user->createToken('android')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_customer_can_change_password(): void
    {
        $user = $this->createUser();
        $token = $user->createToken('android')->plainTextToken;

        $this->withToken($token)
            ->putJson('/api/password', [
                'current_password' => 'password123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertOk()
            ->assertJsonPath('must_change_password', false);

        $user->refresh();

        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertFalse(Hash::check('password123', $user->password));
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    private function createUser(string $role = 'pelanggan'): User
    {
        return User::create([
            'name' => 'Pelanggan Test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => $role,
            'must_change_password' => false,
        ]);
    }
}
