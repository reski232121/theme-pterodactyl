<?php

namespace Pterodactyl\Http\Requests\Base;

use Illuminate\Foundation\Http\FormRequest;

class LocaleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // i18next joins the active language and its fallbacks with "+" when
            // it loads every language in the chain in one request ("id+en").
            'locale' => ['required', 'string', 'regex:/^[a-z]{2}(\+[a-z]{2}){0,2}$/'],
            'namespace' => ['required', 'string', 'regex:/^[a-z]{1,191}$/'],
        ];
    }
}
