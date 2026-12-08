<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Records that a user closed an announcement, so it is not shown again.
 *
 * @property int $id
 * @property int $announcement_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class AnnouncementDismissal extends Model
{
    protected $table = 'announcement_dismissals';

    protected $fillable = ['announcement_id', 'user_id'];

    protected $casts = [
        'announcement_id' => 'integer',
        'user_id' => 'integer',
    ];

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
