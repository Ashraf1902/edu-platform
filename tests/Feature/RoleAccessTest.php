<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;

    protected User $admin;

    protected User $teacherUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->student = User::where('email', 'student@demo.com')->firstOrFail();
        $this->admin = User::where('email', 'admin@mansety.edu')->firstOrFail();
        $this->teacherUser = User::where('email', 'ahmed.saleem@teacher.demo')->firstOrFail();
    }

    public function test_guests_cannot_reach_the_admin_or_teacher_areas(): void
    {
        $this->get(route('admin.index'))->assertRedirect(route('login'));
        $this->get(route('teacher.index'))->assertRedirect(route('login'));
    }

    public function test_a_student_cannot_reach_the_admin_area(): void
    {
        $this->actingAs($this->student)->get(route('admin.index'))->assertForbidden();
        $this->actingAs($this->student)->get(route('admin.teachers'))->assertForbidden();
    }

    public function test_a_student_cannot_reach_the_teacher_area(): void
    {
        $this->actingAs($this->student)->get(route('teacher.index'))->assertForbidden();
        $this->actingAs($this->student)->get(route('teacher.courses'))->assertForbidden();
    }

    public function test_a_teacher_cannot_reach_the_admin_area(): void
    {
        $this->actingAs($this->teacherUser)->get(route('admin.index'))->assertForbidden();
    }

    public function test_an_admin_reaches_the_admin_and_student_areas(): void
    {
        $this->actingAs($this->admin)->get(route('admin.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('dashboard.index'))->assertOk();
    }

    /**
     * The `teacher` middleware lets admins through, but every teacher
     * controller calls TeacherBaseController::teacher(), which aborts when the
     * account has no teacher profile. An admin account has none, so the teacher
     * area is unreachable for admins — asserted here so the behaviour is
     * deliberate rather than accidental.
     */
    public function test_an_admin_without_a_teacher_profile_cannot_use_the_teacher_area(): void
    {
        $this->actingAs($this->admin)->get(route('teacher.index'))->assertForbidden();
    }

    public function test_a_teacher_reaches_their_own_area(): void
    {
        $this->actingAs($this->teacherUser)->get(route('teacher.index'))->assertOk();
        $this->actingAs($this->teacherUser)->get(route('teacher.courses'))->assertOk();
        $this->actingAs($this->teacherUser)->get(route('teacher.lessons'))->assertOk();
        $this->actingAs($this->teacherUser)->get(route('teacher.assignments'))->assertOk();
        $this->actingAs($this->teacherUser)->get(route('teacher.tests'))->assertOk();
    }

    public function test_a_teacher_without_a_profile_is_locked_out(): void
    {
        $orphan = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($orphan)->get(route('teacher.index'))->assertForbidden();
    }

    public function test_a_teacher_only_sees_their_own_courses(): void
    {
        $teacher = Teacher::where('user_id', $this->teacherUser->id)->firstOrFail();

        $this->actingAs($this->teacherUser)
            ->get(route('teacher.courses'))
            ->assertViewHas('courses', fn ($courses) => $courses->every(
                fn ($course) => $course->teacher_id === $teacher->id
            ));
    }

    public function test_a_teacher_cannot_edit_another_teachers_course(): void
    {
        $otherTeacher = Teacher::where('user_id', '!=', $this->teacherUser->id)->firstOrFail();
        $course = $otherTeacher->courses()->firstOrFail();

        $this->actingAs($this->teacherUser)
            ->get(route('teacher.courses.edit', $course))
            ->assertForbidden();

        $this->actingAs($this->teacherUser)
            ->delete(route('teacher.courses.destroy', $course))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'teacher_id' => $otherTeacher->id]);
    }

    public function test_a_student_cannot_reach_the_teacher_area_even_with_a_student_account(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('teacher.index'))
            ->assertForbidden();
    }
}
