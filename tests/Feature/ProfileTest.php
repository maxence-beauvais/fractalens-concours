<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_page(): void
    {
        $user = User::factory()->create();

        $this->get(route('profile.show'))->assertRedirect(route('login'));
        $this->get(route('users.edit', $user))->assertRedirect(route('login'));
        $this->put(route('users.update', $user))->assertRedirect(route('login'));
    }

    public function test_user_can_see_their_profile(): void
    {
        $user = User::factory()->create(['name' => 'Alan Turing']);

        $this->actingAs($user)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Mon profil')
            ->assertSee('Alan Turing')
            ->assertSee('Mot de passe actuel');
    }

    public function test_user_can_update_their_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('users.update', $user), ['name' => 'Nouveau nom', 'email' => 'nouveau@example.com'])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('status', 'profile-information-updated');

        $this->assertSame('Nouveau nom', $user->fresh()->name);
        $this->assertSame('nouveau@example.com', $user->fresh()->email);
    }

    public function test_profile_update_is_validated(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->put(route('users.update', $user), ['name' => '', 'email' => $other->email])
            ->assertSessionHasErrorsIn('updateProfileInformation', ['name', 'email']);
    }

    public function test_user_cannot_edit_the_profile_of_another_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create(['name' => 'Nom initial']);

        $this->actingAs($user)->get(route('users.edit', $other))
            ->assertForbidden()
            ->assertSee('Accès refusé');
        $this->actingAs($user)
            ->put(route('users.update', $other), ['name' => 'Piraté', 'email' => $other->email])
            ->assertForbidden();

        $this->assertSame('Nom initial', $other->fresh()->name);
    }

    public function test_admin_can_edit_the_profile_of_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        $this->actingAs($admin)->get(route('users.edit', $other))->assertOk();
        $this->actingAs($admin)
            ->put(route('users.update', $other), ['name' => 'Modifié par admin', 'email' => $other->email])
            ->assertRedirect(route('users.edit', $other));

        $this->assertSame('Modifié par admin', $other->fresh()->name);
    }

    public function test_admin_sees_the_list_of_users(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        $this->actingAs($admin)->get(route('profile.show'))
            ->assertSee('Gestion des utilisateurs')
            ->assertSee(route('users.edit', $other));
    }

    public function test_user_can_update_their_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('profile.show'))
            ->put(route('user-password.update'), [
                'current_password' => 'password',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('status', 'password-updated');

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_password_is_not_updated_with_a_wrong_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('user-password.update'), [
                'current_password' => 'wrong-password',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_registration_cannot_grant_the_admin_role(): void
    {
        $this->post(route('register'), [
            'name' => 'Pirate',
            'email' => 'pirate@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'admin' => true,
        ]);

        $this->assertFalse(User::firstWhere('email', 'pirate@example.com')->isAdmin());
    }

    public function test_a_test_administrator_account_is_seeded(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(User::firstWhere('email', 'admin@fractalens.test')->isAdmin());
    }
}
