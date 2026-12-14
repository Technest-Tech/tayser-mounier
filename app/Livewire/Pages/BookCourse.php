<?php

namespace App\Livewire\Pages;

use App\Models\CourseRequest;
use App\Models\Setting;
use App\Models\TrainingProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "احجز دورتك": organizations browse the courses on offer (with their outline)
 * and send a booking request, which lands in the admin under طلبات الحجز.
 */
#[Layout('components.layouts.storefront')]
class BookCourse extends Component
{
    public ?int $programId = null;

    public string $organization = '';

    public string $contactName = '';

    public string $phone = '';

    public string $email = '';

    public ?string $attendees = null;

    public string $details = '';

    /** Honeypot: hidden from people, filled in by spam bots. */
    public string $website = '';

    public bool $sent = false;

    /**
     * "اطلب هذه الدورة" on a course card: preselect it in the form.
     */
    public function choose(int $id): void
    {
        $this->programId = TrainingProgram::active()->whereKey($id)->exists() ? $id : null;
        $this->sent = false;
    }

    protected function rules(): array
    {
        return [
            'programId' => ['nullable', 'integer', Rule::exists('training_programs', 'id')->where('is_active', true)],
            'organization' => ['required', 'string', 'max:255'],
            'contactName' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9٠-٩+\-\s()]{7,40}$/u'],
            'email' => ['nullable', 'email', 'max:255'],
            'attendees' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'details' => ['nullable', 'string', 'max:3000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'programId' => __('pages.book_course.program'),
            'organization' => __('pages.book_course.organization'),
            'contactName' => __('pages.book_course.contact_name'),
            'phone' => __('pages.book_course.phone'),
            'email' => __('pages.book_course.email'),
            'attendees' => __('pages.book_course.attendees'),
            'details' => __('pages.book_course.message'),
        ];
    }

    public function submit(): void
    {
        $data = $this->validate();

        // Bots fill every field; pretend it worked and store nothing.
        if ($this->website !== '') {
            $this->finish();

            return;
        }

        $key = 'course-request:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('form', __('pages.book_course.too_many'));

            return;
        }

        RateLimiter::hit($key, 3600);

        $program = $data['programId'] ? TrainingProgram::find($data['programId']) : null;

        CourseRequest::create([
            'training_program_id' => $program?->id,
            'program_title' => $program?->title,
            'organization' => trim($data['organization']),
            'contact_name' => trim($data['contactName']),
            'phone' => trim($data['phone']),
            'email' => filled($data['email']) ? trim($data['email']) : null,
            'attendees' => filled($data['attendees']) ? (int) $data['attendees'] : null,
            'message' => filled($data['details']) ? trim($data['details']) : null,
        ]);

        $this->finish();
    }

    public function sendAnother(): void
    {
        $this->sent = false;
    }

    protected function finish(): void
    {
        $this->reset(['programId', 'organization', 'contactName', 'phone', 'email', 'attendees', 'details', 'website']);
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.pages.book-course', [
            'intro' => Setting::get('book_course_intro') ?: __('pages.book_course.default_intro'),
            'programs' => TrainingProgram::query()->active()->ordered()->get(),
        ])->title(__('pages.book_course.title').' | '.Setting::getLocalized('site_title', __('messages.app_name')));
    }
}
