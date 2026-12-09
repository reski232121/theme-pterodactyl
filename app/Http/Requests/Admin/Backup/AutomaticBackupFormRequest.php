<?php

namespace Pterodactyl\Http\Requests\Admin\Backup;

use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

class AutomaticBackupFormRequest extends AdminFormRequest
{
    /**
     * Return all the rules to apply to this request's data.
     */
    public function rules(): array
    {
        return [
            'enabled' => 'required|in:true,false',
            'run_at' => 'required|date_format:H:i',
            'days' => 'required|integer|min:0|max:3650',
            'weeks' => 'required|integer|min:0|max:520',
            'months' => 'required|integer|min:0|max:120',
            'backup_name' => 'required|string|min:1|max:40',
            'excluded_nodes' => 'array',
            'excluded_nodes.*' => 'integer|exists:nodes,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'run_at' => 'run time',
            'backup_name' => 'backup name',
            'excluded_nodes' => 'excluded nodes',
        ];
    }
}
