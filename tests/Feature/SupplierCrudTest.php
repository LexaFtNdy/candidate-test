<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['email' => 'admin@example.com']);
        $this->user = User::factory()->create(['email' => 'user@gmail.com']);
    }

    public function test_guests_cannot_access_suppliers()
    {
        $response = $this->get('/suppliers');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_users_can_view_suppliers()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->actingAs($this->user)->get('/suppliers');
        $response->assertStatus(200);
        $response->assertSee($supplier->name);
    }

    public function test_non_admins_cannot_create_suppliers()
    {
        $response = $this->actingAs($this->user)->post('/suppliers', [
            'name' => 'New Supplier'
        ]);
        
        $response->assertStatus(403); // Forbidden by SupplierPolicy
    }

    public function test_admins_can_create_suppliers()
    {
        $response = $this->actingAs($this->admin)->post('/suppliers', [
            'name' => 'New Supplier'
        ]);
        
        $response->assertRedirect('/suppliers');
        $this->assertDatabaseHas('suppliers', ['name' => 'New Supplier']);
    }

    public function test_admins_can_delete_suppliers()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->actingAs($this->admin)->delete('/suppliers/' . $supplier->id);
        
        $response->assertRedirect('/suppliers');
        $this->assertSoftDeleted('suppliers', ['id' => $supplier->id]);
    }
}
