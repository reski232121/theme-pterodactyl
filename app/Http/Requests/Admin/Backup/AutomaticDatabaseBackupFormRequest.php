<?php

namespace Pterodactyl\Http\Requests\Admin\Backup;

use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

class AutomaticDatabaseBackupFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'database_enabled' => 'required|in:true,false',
            'database_run_at' => 'required|date_format:H:i',
            'database_days' => 'required|integer|min:0|max:3650',
            'database_weeks' => 'required|integer|min:0|max:520',
            'database_months' => 'required|integer|min:0|max:120',
            'database_name' => 'required|string|min:1|max:60',
            'database_excluded_hosts' => 'array',
            'database_excluded_hosts.*' => 'integer|exists:database_hosts,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'database_run_at' => 'run time',
            'database_name' => 'backup name',
            'database_excluded_hosts' => 'excluded database hosts',
        ];
    }
}
