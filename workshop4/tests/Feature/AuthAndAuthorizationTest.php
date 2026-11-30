<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = new User(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'Admin@123']);
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        return $admin;
    }

    private function courseFor(User $owner): Course
    {
        return $owner->courses()->create([
            'name' => 'Laravel', 'duration' => 4, 'fee' => 100,
            'difficulty' => 'easy', 'is_active' => true,
        ]);
    }

    public function test_registration_creates_hashed_user_with_default_role_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'Ann', 'email' => 'ann@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $user = User::firstWhere('email', 'ann@example.com');
        $this->assertSame('user', $user->role);
        $this->assertNotSame('password123', $user->password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);

        $this->post('/register', [
            'name' => '', 'email' => 'dup@example.com', 'password' => 'short', 'password_confirmation' => 'x',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', ['name' => 'A', 'email' => 'bad', 'password' => 'password123', 'password_confirmation' => 'password123'])
            ->assertSessionHasErrors('email');
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('students.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_course_is_owned_by_authenticated_user_and_user_id_is_not_mass_assignable(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->post('/courses', [
            'name' => 'X', 'duration' => 1, 'fee' => 1, 'difficulty' => 'easy', 'is_active' => 1,
            'user_id' => $other->id,
        ]);

        $this->assertSame($user->id, Course::firstWhere('name', 'X')->user_id);
    }

    public function test_users_cannot_touch_other_users_courses_but_admin_can(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $course = $this->courseFor($owner);

        $this->actingAs($intruder);
        $this->get("/courses/{$course->id}")->assertForbidden();
        $this->get("/courses/{$course->id}/edit")->assertForbidden();
        $this->put("/courses/{$course->id}", [])->assertForbidden();
        $this->delete("/courses/{$course->id}")->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
        $this->get('/courses')->assertDontSee('Laravel');

        $this->actingAs($this->admin());
        $this->get('/courses')->assertSee('Laravel');
        $this->get("/courses/{$course->id}")->assertOk();
        $this->delete("/courses/{$course->id}")->assertRedirect();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
