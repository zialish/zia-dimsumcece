<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_receives_welcome_notification(): void
    {
        Notification::fake();

        $response = $this->post(route('register.process'), [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/auth');
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role'  => 'Pelanggan',
        ]);

        $user = User::where('email', 'budi@example.com')->first();
        Notification::assertSentTo($user, WelcomeUser::class);
    }

    public function test_login_redirects_by_role_case_insensitively(): void
    {
        $admin = User::factory()->create([
            'email'    => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role'     => 'admin',
        ]);

        $customer = User::factory()->create([
            'email'    => 'customer@example.com',
            'password' => Hash::make('secret123'),
            'role'     => 'Pelanggan',
        ]);

        $this->post(route('login.process'), [
            'email'    => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->post(route('logout'))->assertRedirect('/auth');

        $this->post(route('login.process'), [
            'email'    => $customer->email,
            'password' => 'secret123',
        ])->assertRedirect('/');
    }

    public function test_google_oauth_callback_creates_customer_and_logs_in(): void
    {
        Notification::fake();

        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getEmail')->andReturn('googleuser@example.com');
        $abstractUser->shouldReceive('getName')->andReturn('Google User');
        $abstractUser->shouldReceive('getNickname')->andReturn('guser');

        Socialite::shouldReceive('driver->user')->andReturn($abstractUser);

        $response = $this->get(route('google.callback'));

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@example.com',
            'role'  => 'Pelanggan',
        ]);
    }

    public function test_forgot_and_reset_password_flow_works(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset@example.com',
            'role'  => 'Pelanggan',
        ]);

        $this->post(route('password.email'), ['email' => 'reset@example.com'])
            ->assertSessionHas('success');

        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token'                 => $token,
            'email'                 => 'reset@example.com',
            'password'              => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/auth');
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_customer_can_update_profile_upload_replace_and_delete_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role'     => 'Pelanggan',
            'password' => Hash::make('oldpass123'),
        ]);

        $this->actingAs($user);

        $firstPhoto = UploadedFile::fake()->image('avatar1.jpg', 300, 300);

        $this->put(route('profile.update'), [
            'name'          => 'Nama Baru',
            'email'         => $user->email,
            'phone'         => '08123456789',
            'address'       => 'Jl. Sudirman No. 1',
            'profile_photo' => $firstPhoto,
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('08123456789', $user->phone);
        $this->assertNotNull($user->profile_photo);
        Storage::disk('public')->assertExists($user->profile_photo);

        $oldPath = $user->profile_photo;
        $secondPhoto = UploadedFile::fake()->image('avatar2.png', 300, 300);

        $this->put(route('profile.update'), [
            'name'          => 'Nama Baru',
            'email'         => $user->email,
            'profile_photo' => $secondPhoto,
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($user->profile_photo);

        $currentPath = $user->profile_photo;
        $this->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertNull($user->profile_photo);
        Storage::disk('public')->assertMissing($currentPath);
    }

    public function test_customer_password_change_validates_current_password(): void
    {
        $user = User::factory()->create([
            'role'     => 'Pelanggan',
            'password' => Hash::make('oldpass123'),
        ]);

        $this->actingAs($user);

        $this->put(route('profile.password'), [
            'current_password'      => 'wrongpass',
            'password'              => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('profile.password'), [
            'current_password'      => 'oldpass123',
            'password'              => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }
}
