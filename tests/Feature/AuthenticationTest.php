<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_registration_creates_one_user_and_ignores_submitted_role(): void
    {
        $this->post(route('register.store'), [
            'nim' => '20260001',
            'name' => 'Mahasiswa FindIt',
            'email' => 'student@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('student.dashboard'));

        $user = User::where('nim', '20260001')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());
    }

    public function test_user_can_login_with_nim_and_logout(): void
    {
        $user = User::factory()->create([
            'nim' => '20260002',
            'password' => 'password123',
            'role' => 'student',
        ]);

        $this->post(route('login'), [
            'nim' => '20260002',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_seeded_demo_user_can_log_in_with_nim(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login'), [
            'nim' => '20260000',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs(User::where('nim', '20260000')->firstOrFail());
    }

    public function test_login_rejects_an_invalid_password(): void
    {
        User::factory()->create([
            'nim' => '20260003',
            'password' => 'password123',
        ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'nim' => '20260003',
                'password' => 'incorrect',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('nim');

        $this->assertGuest();
    }

    public function test_dashboards_are_limited_to_the_matching_role(): void
    {
        $student = User::factory()->create([
            'nim' => '20260004',
            'role' => 'student',
        ]);
        $admin = User::factory()->create([
            'nim' => '20260005',
            'role' => 'admin',
        ]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertRedirect(route('student.dashboard'));
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('student.dashboard'))->assertOk();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('ADMIN OVERVIEW')
            ->assertSee(route('items.create'), false)
            ->assertDontSee('module-grid');
        $this->get(route('student.dashboard'))->assertForbidden();
    }
}
