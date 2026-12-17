<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_admin_registration_is_unavailable(): void
    {
        $this->get('/admin/register')->assertNotFound();
        $this->post('/admin/register', [])->assertNotFound();
    }

    public function test_authenticated_user_can_view_all_users(): void
    {
        $admin = User::factory()->create();
        $otherUser = User::factory()->create([
            'name' => 'User Kedua',
            'email' => 'userkedua@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->email)
            ->assertSee($otherUser->email);
    }

    public function test_user_can_update_own_profile_and_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee($user->email);

        $response = $this->actingAs($user)->put(route('admin.profile.update'), [
            'name' => 'Nama Diperbarui',
            'email' => 'profilbaru@example.com',
            'current_password' => 'password123',
            'password' => 'password456',
            'password_confirmation' => 'password456',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));

        $user->refresh();
        $this->assertSame('Nama Diperbarui', $user->name);
        $this->assertSame('profilbaru@example.com', $user->email);
        $this->assertTrue(Hash::check('password456', $user->password));
    }

    public function test_user_cannot_delete_the_account_currently_in_use(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->delete(route('admin.users.destroy', $user))
            ->assertSessionHas('error', 'Akun yang sedang digunakan tidak dapat dihapus.');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_authenticated_user_can_update_and_delete_another_user(): void
    {
        $admin = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.users.update', $otherUser), [
            'name' => 'User Dikelola',
            'email' => 'dikelola@example.com',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $otherUser->id,
            'name' => 'User Dikelola',
            'email' => 'dikelola@example.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $otherUser))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
    }

    public function test_guest_cannot_open_user_management_or_profile(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.profile.edit'))->assertRedirect(route('admin.login'));
    }
}
