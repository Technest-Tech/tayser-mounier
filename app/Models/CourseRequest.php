<?php

namespace App\Models;

use App\Enums\CourseRequestStatus;
use App\Support\Phone;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A booking request sent from the "احجز دورتك" page by an institution.
 */
class CourseRequest extends Model
{
    protected $fillable = [
        'training_program_id',
        'program_title',
        'organization',
        'contact_name',
        'phone',
        'email',
        'attendees',
        'message',
        'status',
        'admin_notes',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'status' => CourseRequestStatus::class,
            'attendees' => 'integer',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    /**
     * Phone in international digits for a wa.me link (Egyptian 01… → 201…).
     */
    public function whatsappNumber(): string
    {
        return Phone::whatsapp($this->phone);
    }
}
