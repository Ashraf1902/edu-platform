<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_renders(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_courses_page_lists_every_seeded_course(): void
    {
        $this->get(route('courses.index'))
            ->assertOk()
            ->assertViewHas('courses', fn ($courses) => $courses->count() === Course::count());
    }

    public function test_courses_page_filters_by_grade(): void
    {
        $this->get(route('courses.index', ['grade' => 'second']))
            ->assertOk()
            ->assertViewHas('courses', fn ($courses) => $courses->every(fn ($course) => $course->grade === 'second'))
            ->assertViewHas('courses', fn ($courses) => $courses->isNotEmpty());
    }

    public function test_courses_page_ignores_the_all_grade_sentinel(): void
    {
        $this->get(route('courses.index', ['grade' => 'all']))
            ->assertOk()
            ->assertViewHas('courses', fn ($courses) => $courses->count() === Course::count());
    }

    public function test_courses_page_search_matches_course_titles(): void
    {
        $course = Course::where('title', 'like', '%الفيزياء%')->firstOrFail();

        $this->get(route('courses.index', ['search' => 'الفيزياء']))
            ->assertOk()
            ->assertViewHas('courses', fn ($courses) => $courses->pluck('id')->all() === [$course->id]);
    }

    public function test_courses_page_search_also_matches_teacher_names(): void
    {
        $teacher = Teacher::firstOrFail();
        $expected = Course::where('teacher_id', $teacher->id)->pluck('id')->all();

        $this->get(route('courses.index', ['search' => $teacher->name]))
            ->assertOk()
            ->assertViewHas('courses', fn ($courses) => $courses->pluck('id')->sort()->values()->all() === collect($expected)->sort()->values()->all());
    }

    public function test_teachers_index_lists_every_teacher(): void
    {
        $this->get(route('teachers.index'))
            ->assertOk()
            ->assertViewHas('teachers', fn ($teachers) => $teachers->count() === Teacher::count());
    }

    public function test_teacher_profile_page_renders_with_that_teachers_courses(): void
    {
        $teacher = Teacher::firstOrFail();

        $this->get(route('teachers.show', $teacher))
            ->assertOk()
            ->assertViewHas('teacher', function ($shown) use ($teacher) {
                $this->assertTrue($shown->relationLoaded('courses'));
                $this->assertTrue($shown->courses->every(fn ($course) => $course->teacher_id === $teacher->id));

                return true;
            });
    }

    public function test_pricing_page_renders_with_plans(): void
    {
        $this->get(route('pricing'))->assertOk()->assertViewHas('plans');
    }

    public function test_static_pages_render(): void
    {
        $this->get(route('about'))->assertOk();
        $this->get(route('faq'))->assertOk()->assertViewHas('faqs', fn ($faqs) => count($faqs) > 0);
        $this->get(route('contact'))->assertOk();
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'سارة',
            'email' => 'sara@example.com',
            'phone' => '01000000001',
            'subject' => 'استفسار عن الاشتراك',
            'message' => 'هل الاشتراك الشهري يشمل كل الدروس؟',
        ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'sara@example.com',
            'subject' => 'استفسار عن الاشتراك',
            'status' => 'new',
        ]);
    }

    public function test_contact_form_rejects_an_invalid_submission(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), ['email' => 'not-an-email'])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }
}
