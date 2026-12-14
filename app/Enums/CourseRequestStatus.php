<?php

namespace App\Enums;

enum CourseRequestStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => __('enums.course_request_status.new'),
            self::Contacted => __('enums.course_request_status.contacted'),
            self::Closed => __('enums.course_request_status.closed'),
        };
    }

    /** Filament badge colour. */
    public function color(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::Contacted => 'info',
            self::Closed => 'gray',
        };
    }
}
