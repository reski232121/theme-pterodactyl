<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * The table uses a numeric primary key, unlike the UUID-keyed panel models
     * this base model defaults to. Without this, route model binding looks for a
     * `uuid` column that does not exist and the admin pages fail with a 500.
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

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

    /**
     * Visible announcements the given user has not dismissed yet. Guests keep
     * the browser-only dismissal handled by the banner script.
     */
    public function scopeVisibleFor(Builder $builder, ?User $user = null): Builder
    {
        $builder = $this->scopeVisible($builder);

        if ($user) {
            $dismissed = AnnouncementDismissal::query()
                ->where('user_id', $user->id)
                ->pluck('announcement_id');

            $builder->whereNotIn('id', $dismissed);
        }

        return $builder;
    }

    /**
     * @return HasMany<AnnouncementDismissal, $this>
     */
    public function dismissals(): HasMany
    {
        return $this->hasMany(AnnouncementDismissal::class);
    }
}
