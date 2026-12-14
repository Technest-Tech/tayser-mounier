<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * A course institutions can book ("احجز دورتك"), with its outline (محاور).
 */
class TrainingProgram extends Model
{
    protected $fillable = [
        'title',
        'summary',
        'image',
        'topics',
        'duration',
        'audience',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'topics' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function requests(): HasMany
    {
        return $this->hasMany(CourseRequest::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Non-empty outline points.
     *
     * @return list<string>
     */
    public function topicList(): array
    {
        return collect($this->topics ?? [])
            ->map(fn ($t) => trim((string) (is_array($t) ? ($t['topic'] ?? '') : $t)))
            ->filter()
            ->values()
            ->all();
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}
