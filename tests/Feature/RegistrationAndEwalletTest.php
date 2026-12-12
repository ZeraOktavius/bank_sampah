<?php

namespace Tests\Feature;

use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\QueryException;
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

    public function test_admin_assisted_registration_creates_an_active_member_immediately(): void
    {
        $admin = User::create([
            'name' => 'Admin Pendaftaran',
            'email' => 'admin-pendaftaran@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $this->actingAs($admin)->post(route('members.store'), [
            'name' => 'Nasabah Datang ke Kantor',
            'email' => 'kantor@example.test',
            'phone' => '081234567891',
            'address' => 'Jl. Melati No. 12, Jember',
            'password' => 'password123',
        ])->assertRedirect(route('members.index'))
          ->assertSessionHas('success');

        $member = User::where('email', 'kantor@example.test')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'role' => 'nasabah',
            'is_active' => 1,
            'registration_status' => 'approved',
            'points_balance' => 0,
        ]);

        // Akun yang didaftarkan dan diperiksa langsung oleh petugas
        // tidak perlu melewati antrean persetujuan pendaftaran online.
        $this->assertSame('approved', $member->registration_status);
        $this->assertTrue($member->is_active);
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
    public function test_online_registration_rejects_an_email_that_is_already_registered(): void
    {
        User::create([
            'name' => 'Nasabah Lama',
            'email' => 'sudah-ada@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Nasabah Baru',
            'email' => 'SUDAH-ADA@example.test',
            'phone' => '081234567891',
            'address' => 'Alamat pengujian',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');
    }

    public function test_online_registration_rejects_duplicate_phone_even_when_country_code_format_differs(): void
    {
        User::create([
            'name' => 'Nasabah Lama',
            'email' => 'phone-lama@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Nasabah Baru',
            'email' => 'phone-baru@example.test',
            'phone' => '+62 812-3456-7890',
            'address' => 'Alamat pengujian',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('phone');
    }

    public function test_online_registration_stores_phone_in_a_standard_local_format(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Nasabah Format Nomor',
            'email' => 'format-nomor@example.test',
            'phone' => '+62 812-3456-7890',
            'address' => 'Alamat pengujian',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'format-nomor@example.test',
            'phone' => '081234567890',
        ]);
    }

    public function test_admin_cannot_create_a_member_with_a_phone_number_used_by_another_member(): void
    {
        $admin = User::create([
            'name' => 'Admin Penguji',
            'email' => 'admin-phone@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        User::create([
            'name' => 'Nasabah Lama',
            'email' => 'member-phone@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $this->actingAs($admin)->from(route('members.create'))
            ->post(route('members.store'), [
                'name' => 'Nasabah Baru',
                'email' => 'member-phone-baru@example.test',
                'phone' => '6281234567890',
                'address' => 'Alamat pengujian',
                'password' => 'password123',
            ])->assertRedirect(route('members.create'))
                ->assertSessionHasErrors('phone');
    }

    public function test_database_rejects_a_duplicate_phone_even_if_controller_validation_is_bypassed(): void
    {
        User::create([
            'name' => 'Nasabah Pertama',
            'email' => 'database-phone-1@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);

        $this->expectException(QueryException::class);

        User::create([
            'name' => 'Nasabah Kedua',
            'email' => 'database-phone-2@example.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'role' => 'nasabah',
            'is_active' => true,
            'registration_status' => 'approved',
        ]);
    }

}
