<?php

namespace Tests\Feature;

use App\Livewire\Pages\CourseShow;
use App\Livewire\Pages\Watch;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Visitors can browse and watch free content without being forced to sign up.
 */
class GuestBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_watch_any_lesson_of_a_free_course(): void
    {
        $course = Course::factory()->free()->create();
        $lesson = Lesson::factory()->for($course)->create(['is_preview' => false, 'order' => 1]);

        Livewire::test(Watch::class, ['course' => $course, 'lesson' => $lesson])
            ->assertSuccessful()
            ->assertSee(__('courses.watch.guest_note'));
    }

    public function test_guest_still_cannot_watch_paid_lessons(): void
    {
        $course = Course::factory()->paid()->create();
        $lesson = Lesson::factory()->for($course)->create(['is_preview' => false, 'order' => 1]);

        Livewire::test(Watch::class, ['course' => $course, 'lesson' => $lesson])
            ->assertForbidden();
    }

    public function test_start_free_course_takes_guests_straight_to_the_first_lesson(): void
    {
        $course = Course::factory()->free()->create();
        $first = Lesson::factory()->for($course)->create(['order' => 1]);

        Livewire::test(CourseShow::class, ['course' => $course])
            ->call('enrollFree')
            ->assertRedirect(route('courses.watch', ['course' => $course->slug, 'lesson' => $first->id]));
    }

    public function test_signed_in_student_opening_a_free_course_is_enrolled(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->free()->create();
        $lesson = Lesson::factory()->for($course)->create(['order' => 1]);

        Livewire::actingAs($user)->test(Watch::class, ['course' => $course, 'lesson' => $lesson]);

        $this->assertTrue($user->fresh()->isEnrolledIn($course));
    }

    public function test_guest_sign_in_returns_to_the_lesson(): void
    {
        $course = Course::factory()->free()->create();
        $lesson = Lesson::factory()->for($course)->create(['order' => 1]);

        Livewire::test(Watch::class, ['course' => $course, 'lesson' => $lesson])
            ->call('signInToSave', 'register')
            ->assertRedirect(route('register'));

        $this->assertSame(
            route('courses.watch', ['course' => $course->slug, 'lesson' => $lesson->id]),
            session('url.intended'),
        );
    }
}
