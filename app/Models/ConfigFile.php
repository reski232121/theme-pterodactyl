<?php

namespace Pterodactyl\Models;

/**
 * @property int $id
 * @property string $path
 * @property string $type
 * @property int $egg_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Egg $egg
 */
class ConfigFile extends Model
{
    /**
     * The resource name for this model when it is transformed into an
     * API representation using fractal.
     */
    public const RESOURCE_NAME = 'config_file';

    /**
     * File types that the config editor supports.
     */
    public const ALLOWED_TYPES = ['properties', 'json', 'ini', 'cfg', 'env', 'yml'];

    /**
     * The table associated with the model.
     */
    protected $table = 'config_files';

    /**
     * Fields that are mass assignable.
     */
    protected $fillable = [
        'path',
        'type',
        'egg_id',
    ];

    public static array $validationRules = [
        'path' => 'required|string|max:191',
        'type' => 'required|string|in:properties,json,ini,cfg,env,yml',
        'egg_id' => 'required|exists:eggs,id',
    ];

    /**
     * Paths must stay inside the server data directory. Absolute paths and
     * parent directory segments are rejected so an egg cannot read arbitrary
     * files from the node.
     */
    public static function isAllowedPath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0") || str_contains($path, '\\')) {
            return false;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, '~')) {
            return false;
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '..') {
                return false;
            }
        }

        return true;
    }

    public function egg()
    {
        return $this->belongsTo(Egg::class);
    }
}
