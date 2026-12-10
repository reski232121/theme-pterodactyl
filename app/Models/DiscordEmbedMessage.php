<?php

namespace Pterodactyl\Models;

/**
 * Text that replaces the default Discord embed text for one activity event.
 * For example, the event "server:power.start" can show "Server started".
 *
 * @property int $id
 * @property string $event
 * @property string|null $title
 * @property string|null $description
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class DiscordEmbedMessage extends Model
{
    public const RESOURCE_NAME = 'discord_embed_message';

    protected $table = 'discord_embed_messages';

    protected $casts = [
        'id' => 'int',
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static array $validationRules = [
        'event' => 'required|string|max:191|regex:/^[a-zA-Z0-9:._-]+$/',
        'title' => 'nullable|string|max:256',
        'description' => 'nullable|string|max:4000',
    ];
}
