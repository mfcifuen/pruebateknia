<?php

namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionFlowTest extends TestCase {
    use RefreshDatabase;

    public function test_transfer_success() {
        $sender = User::factory()->create(['balance' => 1000]);
        $receiver = User::factory()->create();
        
        $this->actingAs($sender)->postJson('/api/transactions', [
            'receiver_email' => $receiver->email, 'amount' => 100
        ])->assertStatus(201);
        
        $this->assertDatabaseHas('users', ['id' => $sender->id, 'balance' => 900]);
    }

    public function test_crud_user_creation() {
        $admin = User::factory()->create();
        $this->actingAs($admin)->postJson('/api/users', [
            'name' => 'Test', 'email' => 'new@test.com', 
            'password' => '12345678', 'password_confirmation' => '12345678', 'balance' => 0
        ])->assertStatus(201);
    }
}
