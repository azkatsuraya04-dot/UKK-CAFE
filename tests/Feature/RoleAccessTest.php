<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pengujian pembatasan route dan aksi berdasarkan peran pengguna. */
class RoleAccessTest extends TestCase
{
    public function test_manager_cannot_update_or_cancel_orders(): void
{
    $cashier = $this->createUser(
        'kasir',
        'kasir-order-owner'
    );

    $manager = $this->createUser(
        'manajer',
        'manager-order-action'
    );

    $order = Order::create([
        'user_id' => $cashier->id,
        'order_date' => now(),
        'table_number' => 1,
        'payment_method' => 'tunai',
        'status' => 'baru',
        'subtotal' => 30000,
        'service_charge' => 1500,
        'tax' => 3150,
        'total' => 34650,
    ]);

    $this->actingAs($manager);

    $this->patch(
        route('orders.status', $order),
        ['status' => 'diproses']
    )->assertForbidden();

    $this->post(
        route('orders.cancel', $order)
    )->assertForbidden();
}

    use RefreshDatabase;

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'name' => 'Pengguna Pengujian',
            'username' => $username,
            'email' => null,
            'password' => 'Password123',
            'role' => $role,
            'must_change_password' => false,
        ]);
    }

    /**
     * Kasir tidak boleh membuka halaman khusus Manajer.
     */
    public function test_cashier_cannot_access_manager_pages(): void
    {
        $cashier = $this->createUser('kasir', 'kasir-role-test');

        $this->actingAs($cashier);

        $restrictedUrls = [
            '/ingredients',
            '/menus',
            '/recipes',
            '/stock-entries',
            '/data-import',
            '/reports/sales',
            '/reports/low-stock',
            '/reports/margin',
        ];

        foreach ($restrictedUrls as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    /**
     * Kasir tidak boleh menjalankan aksi khusus Manajer.
     */
    public function test_cashier_cannot_submit_manager_actions(): void
    {
        $cashier = $this->createUser('kasir', 'kasir-action-test');

        $this->actingAs($cashier);

        $this->post('/ingredients')->assertForbidden();
        $this->post('/menus')->assertForbidden();
        $this->post('/stock-entries')->assertForbidden();
        $this->post('/data-import')->assertForbidden();
    }

    /**
     * Manajer tidak boleh membuka halaman transaksi Kasir.
     */
    public function test_manager_cannot_access_cashier_order_pages(): void
    {
        $manager = $this->createUser('manajer', 'manager-role-test');

        $this->actingAs($manager);

        $this->get('/orders')->assertForbidden();
        $this->get('/orders/create')->assertForbidden();
    }

    /**
     * Manajer tidak boleh membuat pesanan.
     */
    public function test_manager_cannot_create_orders(): void
    {
        $manager = $this->createUser('manajer', 'manager-order-test');

        $this->actingAs($manager);

        $this->post('/orders')->assertForbidden();
    }
}
