<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_login_and_register_screens_render_for_guests(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_guests_are_redirected_away_from_the_dashboard(): void
    {
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_are_redirected_away_from_the_auth_screens(): void
    {
        $this->actingAs(User::where('email', 'student@demo.com')->firstOrFail())
            ->get(route('login'))
            ->assertRedirect();

        $this->actingAs(User::where('email', 'student@demo.com')->firstOrFail())
            ->get(route('register'))
            ->assertRedirect();
    }

    public function test_a_visitor_can_register_and_is_logged_in_as_a_student(): void
    {
        $this->post(route('register.store'), [
            'name' => 'محمود',
            'email' => 'mahmoud@example.com',
            'phone' => '01000000002',
            'grade' => 'second',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticated();

        $user = User::where('email', 'mahmoud@example.com')->firstOrFail();

        $this->assertSame('student', $user->role);
        $this->assertSame('second', $user->grade);
        $this->assertTrue(Hash::check('secret-password', $user->password));
    }

    public function test_registration_requires_a_confirmed_password_and_a_valid_grade(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'grade' => 'fourth',
                'password' => 'secret-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'grade', 'password']);

        $this->assertGuest();
        $this->assertSame(1, User::where('role', 'student')->count());
    }

    public function test_registration_rejects_a_duplicate_email(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'مكرر',
                'email' => 'student@demo.com',
                'grade' => 'first',
                'password' => 'secret-password',
                'password_confirmation' => 'secret-password',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::where('email', 'student@demo.com')->count());
    }

    public function test_a_student_can_log_in(): void
    {
        $this->post(route('login.store'), [
            'email' => 'student@demo.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticated();
    }

    public function test_an_admin_is_sent_to_the_admin_dashboard(): void
    {
        $this->post(route('login.store'), [
            'email' => 'admin@mansety.edu',
            'password' => 'password',
        ])->assertRedirect(route('admin.index'));
    }

    public function test_a_teacher_is_sent_to_the_teacher_dashboard(): void
    {
        $this->post(route('login.store'), [
            'email' => 'ahmed.saleem@teacher.demo',
            'password' => 'password',
        ])->assertRedirect(route('teacher.index'));
    }

    public function test_login_rejects_bad_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'student@demo.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_an_email_and_password(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [])
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_a_user_can_log_out(): void
    {
        $this->actingAs(User::where('email', 'student@demo.com')->firstOrFail())
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
