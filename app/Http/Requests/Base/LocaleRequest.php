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
            // PHP turns that "+" into a space, so accept both separators.
            'locale' => ['required', 'string', 'regex:/^[a-z]{2}([\s+][a-z]{2}){0,2}$/'],
            'namespace' => ['required', 'string', 'regex:/^[a-z]{1,191}$/'],
        ];
    }
}
