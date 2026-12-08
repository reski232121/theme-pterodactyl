<?php

namespace Pterodactyl\Http\Controllers\Admin\Settings;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;
use Pterodactyl\Http\Requests\Admin\Settings\SubdomainSettingsFormRequest;

class SubdomainController extends Controller
{
    public function __construct(
        private AlertsMessageBag $alert,
        private SettingsRepositoryInterface $settings,
    ) {
    }

    public function index(): View
    {
        return view('admin.settings.subdomains');
    }

    public function update(SubdomainSettingsFormRequest $request): RedirectResponse
    {
        foreach ($request->normalize() as $key => $value) {
            $setting = 'settings::' . $key;

            // A blank token means "keep the current token", because the form
            // never renders the stored secret back into the input.
            if ($key === 'subdomain:cloudflare_token') {
                if (empty($value)) {
                    continue;
                }

                $this->settings->set($setting, Crypt::encryptString($value));
                continue;
            }

            if ($value === null || $value === '') {
                $this->settings->forget($setting);
                continue;
            }

            $this->settings->set($setting, $value);
        }

        $this->alert->success('Subdomain settings have been updated successfully.')->flash();

        return redirect()->route('admin.settings.subdomains');
    }
}
