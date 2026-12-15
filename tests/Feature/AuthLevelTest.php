<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLevelTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_shown_to_guests(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_register_page_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->from(route('login'))
            ->post(route('login'), ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('periode.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_gets_403_on_user_management(): void
    {
        $this->actingAs(User::factory()->create(['level' => 'pengguna']))
            ->get(route('user.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_user_management(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('user.index'))
            ->assertOk();
    }

    public function test_admin_can_create_user_with_valid_level(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('user.store'), [
                'name' => 'Budi',
                'email' => 'budi@example.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'level' => 'pengguna',
            ])
            ->assertRedirect(route('user.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@example.test', 'level' => 'pengguna']);
    }

    public function test_user_level_must_be_admin_or_pengguna(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('user.store'), [
                'name' => 'Budi',
                'email' => 'budi@example.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'level' => 'superadmin',
            ])
            ->assertSessionHasErrors('level');
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('user.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_blank_password_keeps_the_old_one_on_update(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['password' => 'lama12345']);
        $oldHash = $target->password;

        $this->actingAs($admin)->put(route('user.update', $target), [
            'name' => 'Nama Baru',
            'email' => $target->email,
            'password' => '',
            'level' => 'pengguna',
        ])->assertRedirect(route('user.index'));

        $this->assertSame($oldHash, $target->fresh()->password);
        $this->assertSame('Nama Baru', $target->fresh()->name);
    }
}
