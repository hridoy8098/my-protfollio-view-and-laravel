<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_admin_login_page_can_be_rendered(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Auth/Login')
                ->has('appName')
            );
    }

    public function test_guests_are_redirected_from_the_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    public function test_an_admin_can_log_in_and_open_the_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('SecureAdmin@123'),
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'SecureAdmin@123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Dashboard')
                ->has('stats')
                ->has('recentUsers')
            );
    }

    public function test_a_non_admin_user_cannot_log_in_to_the_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('NormalUser@123'),
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'NormalUser@123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_non_admin_user_is_blocked_by_the_admin_middleware(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_an_admin_can_update_their_profile(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/profile', [
                'name' => 'Updated Admin',
                'email' => $admin->email,
                'job_title' => 'Lead Developer',
                'phone' => '+8801700000000',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Updated Admin',
            'job_title' => 'Lead Developer',
            'phone' => '+8801700000000',
        ]);
    }

    public function test_an_admin_can_update_only_their_profile_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'name' => 'Photo Admin',
            'email' => 'photo-admin@example.com',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/profile', [
                'avatar' => UploadedFile::fake()->image('avatar.jpg'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $admin->refresh();

        $this->assertNotNull($admin->avatar_path);
        $this->assertSame('Photo Admin', $admin->name);
        $this->assertSame('photo-admin@example.com', $admin->email);
        Storage::disk('public')->assertExists($admin->avatar_path);
    }

    public function test_an_admin_can_log_out(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
