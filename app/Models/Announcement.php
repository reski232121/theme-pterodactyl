<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Builder;

/**
 * An administrator announcement shown at the top of the panel.
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string $level
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $starts_at
 * @property \Illuminate\Support\Carbon|null $ends_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @method static Builder|Announcement visible()
 */
class Announcement extends Model
{
    public const LEVELS = ['info', 'success', 'warning', 'danger'];

    protected $fillable = [
        'title',
        'body',
        'level',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Only active announcements inside their display window are shown.
     */
    public function scopeVisible(Builder $builder): Builder
    {
        return $builder
            ->where('is_active', true)
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
