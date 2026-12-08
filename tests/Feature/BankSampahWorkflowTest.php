<?php

namespace Tests\Feature;

use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankSampahWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Petugas Admin',
            'email' => 'admin-workflow@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function createMember(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Nasabah Contoh',
            'email' => 'nasabah-workflow@example.test',
            'password' => 'password123',
            'role' => 'nasabah',
            'points_balance' => 0,
            'is_active' => true,
        ], $overrides));
    }

    private function createWasteType(bool $categoryActive = true): WasteType
    {
        $category = WasteCategory::create([
            'name' => 'Plastik ' . uniqid(),
            'description' => 'Kategori pengujian',
            'is_active' => $categoryActive,
        ]);

        return WasteType::create([
            'waste_category_id' => $category->id,
            'name' => 'Botol PET ' . uniqid(),
            'points_per_kg' => 100,
            'description' => 'Jenis pengujian',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_record_deposit_and_points_are_added_to_member_balance(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $wasteType = $this->createWasteType();

        $this->actingAs($admin)->post(route('deposits.store'), [
            'user_id' => $member->id,
            'waste_type_id' => $wasteType->id,
            'weight_kg' => '1.25',
            'deposited_at' => now()->toDateString(),
            'notes' => 'Uji setoran',
        ])->assertRedirect(route('deposits.index'));

        $this->assertDatabaseHas('deposits', [
            'user_id' => $member->id,
            'waste_type_id' => $wasteType->id,
            'total_points' => 125,
        ]);
        $this->assertSame(125, (int) $member->fresh()->points_balance);
    }

    public function test_deposit_cannot_use_waste_type_under_inactive_category(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $wasteType = $this->createWasteType(categoryActive: false);

        $this->actingAs($admin)->from(route('deposits.create'))
            ->post(route('deposits.store'), [
                'user_id' => $member->id,
                'waste_type_id' => $wasteType->id,
                'weight_kg' => '1.00',
                'deposited_at' => now()->toDateString(),
            ])
            ->assertRedirect(route('deposits.create'))
            ->assertSessionHasErrors('waste_type_id');

        $this->assertDatabaseCount('deposits', 0);
        $this->assertSame(0, (int) $member->fresh()->points_balance);
    }

    public function test_nasabah_cannot_open_admin_deposit_management(): void
    {
        $member = $this->createMember();

        $this->actingAs($member)
            ->get(route('deposits.index'))
            ->assertForbidden();
    }

    public function test_redemption_approval_and_completion_keep_balance_and_stock_consistent(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember(['points_balance' => 1000]);
        $reward = Reward::create([
            'name' => 'Tumbler Uji',
            'description' => 'Hadiah pengujian',
            'points_required' => 500,
            'stock' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($member)->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 1,
        ])->assertRedirect();

        $redemption = Redemption::firstOrFail();
        $this->assertSame(500, (int) $member->fresh()->points_balance);
        $this->assertSame(1, (int) $reward->fresh()->stock);

        $this->actingAs($admin)->patch(route('redemptions.status', $redemption), [
            'status' => 'approved',
        ])->assertRedirect();

        $this->actingAs($admin)->patch(route('redemptions.status', $redemption), [
            'status' => 'completed',
        ])->assertRedirect();

        $this->assertSame('completed', $redemption->fresh()->status);
        $this->assertSame(500, (int) $member->fresh()->points_balance);
        $this->assertSame(1, (int) $reward->fresh()->stock);
    }

    public function test_rejected_redemption_refunds_points_and_stock_once(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember(['points_balance' => 1000]);
        $reward = Reward::create([
            'name' => 'Voucher Uji',
            'description' => 'Hadiah pengujian',
            'points_required' => 400,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($member)->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 2,
        ])->assertRedirect();

        $redemption = Redemption::firstOrFail();
        $this->assertSame(200, (int) $member->fresh()->points_balance);
        $this->assertSame(1, (int) $reward->fresh()->stock);

        $this->actingAs($admin)->patch(route('redemptions.status', $redemption), [
            'status' => 'rejected',
        ])->assertRedirect();

        $this->assertSame(1000, (int) $member->fresh()->points_balance);
        $this->assertSame(3, (int) $reward->fresh()->stock);
        $this->assertSame('rejected', $redemption->fresh()->status);

        $this->actingAs($admin)->from(route('redemptions.index'))
            ->patch(route('redemptions.status', $redemption), [
                'status' => 'rejected',
            ])
            ->assertRedirect(route('redemptions.index'))
            ->assertSessionHasErrors('status');

        $this->assertSame(1000, (int) $member->fresh()->points_balance);
        $this->assertSame(3, (int) $reward->fresh()->stock);
    }
}
