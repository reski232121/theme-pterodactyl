import React, { useEffect, useState } from 'react';
import tw from 'twin.macro';
import { useTranslation } from 'react-i18next';
import { ServerContext } from '@/state/server';
import getDatabaseBackups, { ServerDatabaseBackup } from '@/api/server/databases/getDatabaseBackups';
import DatabaseBackupRow from '@/components/server/databases/DatabaseBackupRow';

/**
 * Automatic database dumps belong to the panel rule. This list is read-only,
 * so a user cannot change or remove them.
 */
export default () => {
    const { t } = useTranslation('strings');
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const [backups, setBackups] = useState<ServerDatabaseBackup[] | null>(null);

    useEffect(() => {
        getDatabaseBackups(uuid)
            .then(setBackups)
            .catch(() => setBackups([]));
    }, [uuid]);

    if (backups === null) {
        return null;
    }

    if (backups.length < 1) {
        return null;
    }

    return (
        <div css={tw`mt-8`}>
            <div css={tw`rounded shadow-md bg-neutral-700 mt-6 mb-2`}>
                <div css={tw`bg-neutral-900 rounded-t p-3 border-b border-black`}>
                    {t('client.databases.backups_title')}
                </div>
            </div>
            {backups.map((backup, index) => (
                <DatabaseBackupRow key={backup.id} backup={backup} css={index > 0 ? tw`mt-2` : undefined} />
            ))}
            <p css={tw`mt-3 text-xs text-neutral-400`}>{t('client.databases.backups_help')}</p>
        </div>
    );
};
