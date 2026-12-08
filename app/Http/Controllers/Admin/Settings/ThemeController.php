<?php

namespace Pterodactyl\Http\Controllers\Admin\Settings;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;
use Pterodactyl\Http\Requests\Admin\Settings\ThemeSettingsFormRequest;

class ThemeController extends Controller
{
    public function __construct(
        private AlertsMessageBag $alert,
        private SettingsRepositoryInterface $settings,
    ) {
    }

    /**
     * Show the theme overrides. Every field is optional; an empty value keeps
     * the value declared in theme.json.
     */
    public function index(): View
    {
        return view('admin.settings.theme');
    }

    public function update(ThemeSettingsFormRequest $request): RedirectResponse
    {
        foreach ($request->normalize() as $key => $value) {
            $setting = 'settings::' . $key;

            // An empty field removes the override, so theme.json stays the
            // fallback instead of being replaced by a blank value.
            if ($value === null || $value === '') {
                $this->settings->forget($setting);
                continue;
            }

            $this->settings->set($setting, $value);
        }

        $this->alert->success('Theme overrides have been updated successfully.')->flash();

        return redirect()->route('admin.settings.theme');
    }
}
