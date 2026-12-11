<?php

namespace Tests\Feature;

use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationAndEwalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_online_registration_creates_a_pending_member_and_does_not_log_them_in(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Calon Nasabah',
            'email' => 'calon@example.test',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 10, Jember',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'calon@example.test',
            'role' => 'nasabah',
            'is_active' => 0,
            'registration_status' => 'pending',
            'points_balance' => 0,
        ]);
    }

    public function test_admin_can_approve_an_online_member_registration(): void
    {
        $admin = User::create([
            'name' => 'Admin Penguji',
            'email' => 'admin-approval@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $member = User::create([
            'name' => 'Calon Nasabah',
            'email' => 'calon-approval@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => false,
            'registration_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('members.review-registration', $member), ['status' => 'approved'])
            ->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'is_active' => 1,
            'registration_status' => 'approved',
        ]);
    }

    public function test_ewallet_redemption_uses_fixed_conversion_and_does_not_consume_stock(): void
    {
        $member = User::create([
            'name' => 'Nasabah E-Wallet',
            'email' => 'ewallet-member@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'points_balance' => 1000,
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $ewalletReward = Reward::where('is_system', true)->firstOrFail();

        $this->actingAs($member)
            ->post(route('redemptions.store'), [
                'reward_id' => $ewalletReward->id,
                'ewallet_provider' => 'dana',
                'ewallet_number' => '081234567890',
                'ewallet_amount' => 10000,
            ])->assertRedirect();

        $this->assertDatabaseHas('redemptions', [
            'user_id' => $member->id,
            'reward_id' => $ewalletReward->id,
            'ewallet_provider' => 'dana',
            'ewallet_number' => '081234567890',
            'ewallet_amount' => 10000,
            'total_points' => 1000,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('users', ['id' => $member->id, 'points_balance' => 0]);
        $this->assertDatabaseHas('rewards', ['id' => $ewalletReward->id, 'stock' => 0, 'is_system' => 1]);
    }

    public function test_rejected_ewallet_redemption_refunds_points_without_changing_system_stock(): void
    {
        $admin = User::create([
            'name' => 'Admin Penguji',
            'email' => 'admin-ewallet@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $member = User::create([
            'name' => 'Nasabah E-Wallet',
            'email' => 'ewallet-refund@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'points_balance' => 500,
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $ewalletReward = Reward::where('is_system', true)->firstOrFail();
        $redemption = Redemption::create([
            'user_id' => $member->id,
            'reward_id' => $ewalletReward->id,
            'quantity' => 1,
            'total_points' => 500,
            'status' => 'pending',
            'ewallet_provider' => 'gopay',
            'ewallet_number' => '081234567890',
            'ewallet_amount' => 5000,
        ]);
        $member->decrement('points_balance', 500);

        $this->actingAs($admin)
            ->patch(route('redemptions.status', $redemption), ['status' => 'rejected'])
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $member->id, 'points_balance' => 500]);
        $this->assertDatabaseHas('rewards', ['id' => $ewalletReward->id, 'stock' => 0]);
        $this->assertDatabaseHas('redemptions', ['id' => $redemption->id, 'status' => 'rejected']);
    }
}
