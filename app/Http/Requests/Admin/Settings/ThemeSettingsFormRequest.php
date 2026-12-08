<?php

namespace Pterodactyl\Http\Requests\Admin\Settings;

use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

class ThemeSettingsFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'theme:brand:name' => 'nullable|string|max:80',
            'theme:brand:logo' => 'nullable|string|max:191',
            'theme:brand:favicon' => 'nullable|string|max:191',
            'theme:brand:login_background' => 'nullable|string|max:191',
            'theme:colors:primary:500' => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
            'theme:colors:primary:600' => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
        ];
    }

    public function attributes(): array
    {
        return [
            'theme:brand:name' => 'Brand name',
            'theme:brand:logo' => 'Logo path',
            'theme:brand:favicon' => 'Favicon path',
            'theme:brand:login_background' => 'Login background path',
            'theme:colors:primary:500' => 'Accent colour',
            'theme:colors:primary:600' => 'Accent colour (dark)',
        ];
    }
}
