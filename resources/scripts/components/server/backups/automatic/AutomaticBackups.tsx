import React from 'react';
import tw from 'twin.macro';
import { ServerBackup } from '@/api/server/types';
import AutomaticBackupRow from '@/components/server/backups/automatic/AutomaticBackupRow';

interface Props {
    backups: ServerBackup[];
}

/**
 * Automatic backups are managed by the panel. This list is separate from the
 * backups that users create, so a user cannot change or remove them.
 */
export default ({ backups }: Props) => {
    if (backups.length < 1) {
        return null;
    }

    return (
        <>
            <div css={tw`rounded shadow-md bg-neutral-700 mt-6 mb-2`}>
                <div css={tw`bg-neutral-900 rounded-t p-3 border-b border-black`}>Automatic Backup(s)</div>
            </div>
            {backups.map((backup, index) => (
                <AutomaticBackupRow key={backup.uuid} backup={backup} css={index > 0 ? tw`mt-2` : undefined} />
            ))}
        </>
    );
};
