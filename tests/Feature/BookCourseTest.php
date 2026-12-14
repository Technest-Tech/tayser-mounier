<?php

namespace Tests\Feature;

use App\Enums\CourseRequestStatus;
use App\Livewire\Pages\BookCourse;
use App\Models\CourseRequest;
use App\Models\Setting;
use App\Models\TrainingProgram;
use App\Support\SiteSections;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BookCourseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set(SiteSections::settingKey('book_course'), '1');
    }

    public function test_page_lists_active_courses_with_their_outline(): void
    {
        TrainingProgram::create([
            'title' => 'كيف نربي أبناءنا',
            'topics' => ['التعامل مع العناد', 'بناء الثقة'],
        ]);
        TrainingProgram::create(['title' => 'Hidden program', 'is_active' => false]);

        $this->get('/book-a-course')
            ->assertSuccessful()
            ->assertSee('كيف نربي أبناءنا')
            ->assertSee('التعامل مع العناد')
            ->assertDontSee('Hidden program');
    }

    public function test_an_organization_can_send_a_booking_request(): void
    {
        $program = TrainingProgram::create(['title' => 'كيف نربي أبناءنا']);

        Livewire::test(BookCourse::class)
            ->call('choose', $program->id)
            ->assertSet('programId', $program->id)
            ->set('organization', 'جمعية الخير')
            ->set('contactName', 'أحمد')
            ->set('phone', '01012345678')
            ->set('attendees', '30')
            ->set('details', 'حضوري في القاهرة')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $request = CourseRequest::sole();
        $this->assertSame($program->id, $request->training_program_id);
        $this->assertSame('كيف نربي أبناءنا', $request->program_title);
        $this->assertSame(30, $request->attendees);
        $this->assertSame('حضوري في القاهرة', $request->message);
        $this->assertSame(CourseRequestStatus::New, $request->status);
        $this->assertSame('201012345678', $request->whatsappNumber());
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::test(BookCourse::class)
            ->call('submit')
            ->assertHasErrors(['organization', 'contactName', 'phone']);

        $this->assertSame(0, CourseRequest::count());
    }

    public function test_inactive_course_cannot_be_requested(): void
    {
        $program = TrainingProgram::create(['title' => 'Old', 'is_active' => false]);

        Livewire::test(BookCourse::class)
            ->set('programId', $program->id)
            ->set('organization', 'Org')
            ->set('contactName', 'Name')
            ->set('phone', '01012345678')
            ->call('submit')
            ->assertHasErrors('programId');
    }

    public function test_honeypot_submissions_are_dropped(): void
    {
        Livewire::test(BookCourse::class)
            ->set('organization', 'Spam Inc')
            ->set('contactName', 'Bot')
            ->set('phone', '01012345678')
            ->set('website', 'http://spam.example')
            ->call('submit')
            ->assertSet('sent', true);

        $this->assertSame(0, CourseRequest::count());
    }
}
