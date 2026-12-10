<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $server_id
 * @property int $database_id
 * @property string $name
 * @property string $file_name
 * @property int $bytes
 * @property bool $is_successful
 * @property string|null $error
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Server $server
 * @property Database $database
 */
class DatabaseBackup extends Model
{
    public const RESOURCE_NAME = 'database_backup';

    protected $table = 'database_backups';

    protected $casts = [
        'id' => 'int',
        'server_id' => 'int',
        'database_id' => 'int',
        'bytes' => 'int',
        'is_successful' => 'bool',
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Only backups that were written without an error.
     */
    public function scopeSuccessful(Builder $builder): Builder
    {
        return $builder->where('is_successful', true);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Server, $this>
     */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Database, $this>
     */
    public function database(): BelongsTo
    {
        return $this->belongsTo(Database::class);
    }
}
