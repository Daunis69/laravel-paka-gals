<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_products_and_batches(): void
    {
        $this->seed();

        $this->getJson('/api/products')->assertOk()->assertJsonCount(5);
        $this->getJson('/api/batches')->assertOk()->assertJsonCount(10);
    }

    public function test_guest_cannot_open_admin(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
    }

    public function test_admin_can_login(): void
    {
        User::create(['name' => 'A', 'email' => 'a@a.lv', 'password' => 'secret']);

        $this->post('/login', ['email' => 'a@a.lv', 'password' => 'secret'])
            ->assertRedirect('/admin/products');
    }

    public function test_admin_can_add_batch(): void
    {
        $this->seed();
        $admin = User::first();

        $this->actingAs($admin)->post('/admin/batches', [
            'product_id' => 1,
            'number' => 'K-TEST-1',
            'produced_at' => '2026-12-14',
            'liters' => 100,
            'status' => 'vārīšana',
        ])->assertRedirect('/admin/batches');

        $this->assertDatabaseHas('batches', ['number' => 'K-TEST-1']);
    }
}
