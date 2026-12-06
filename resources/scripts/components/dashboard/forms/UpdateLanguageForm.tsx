import React, { useState } from 'react';
import { Actions, useStoreActions } from 'easy-peasy';
import { httpErrorToHuman } from '@/api/http';
import { ApplicationStore } from '@/state';
import updateAccountLanguage from '@/api/account/updateAccountLanguage';
import tw from 'twin.macro';
import { Button } from '@/components/elements/button/index';
import { useTranslation } from 'react-i18next';

const LANGUAGES = [
    { value: 'en', label: 'English' },
    { value: 'id', label: 'Bahasa Indonesia' },
];

interface ExtendedWindow extends Window {
    PterodactylUser?: {
        language?: string;
    };
}

export default () => {
    const { t } = useTranslation('strings');
    const current = (window as ExtendedWindow).PterodactylUser?.language || 'en';
    const [language, setLanguage] = useState(current);
    const [saving, setSaving] = useState(false);

    const { clearFlashes, addFlash } = useStoreActions((actions: Actions<ApplicationStore>) => actions.flashes);

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        clearFlashes('account:language');
        setSaving(true);

        updateAccountLanguage(language)
            .then(() => {
                addFlash({
                    type: 'success',
                    key: 'account:language',
                    message: t('client.account.language_updated'),
                });

                // Reload so the server renders the new locale on the next request.
                window.setTimeout(() => window.location.reload(), 400);
            })
            .catch((error) => {
                addFlash({
                    type: 'error',
                    key: 'account:language',
                    title: 'Error',
                    message: httpErrorToHuman(error),
                });

                setSaving(false);
            });
    };

    return (
        <form onSubmit={submit} css={tw`m-0`}>
            <label htmlFor={'language'} css={tw`block text-sm text-neutral-300 mb-1`}>
                {t('client.account.interface_language')}
            </label>
            <select
                id={'language'}
                value={language}
                onChange={(event) => setLanguage(event.target.value)}
                css={tw`w-full rounded bg-neutral-800 border border-neutral-600 text-neutral-100 px-3 py-2 mb-4`}
            >
                {LANGUAGES.map(({ value, label }) => (
                    <option key={value} value={value}>
                        {label}
                    </option>
                ))}
            </select>
            <Button disabled={saving || language === current}>
                {saving ? t('client.common.saving') : t('client.account.update_language')}
            </Button>
        </form>
    );
};
