import React, { useState } from 'react';
import { format, formatDistanceToNow } from 'date-fns';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faDatabase, faDownload } from '@fortawesome/free-solid-svg-icons';
import tw from 'twin.macro';
import Button from '@/components/elements/Button';
import GreyRowBox from '@/components/elements/GreyRowBox';
import Spinner from '@/components/elements/Spinner';
import Can from '@/components/elements/Can';
import { useTranslation } from 'react-i18next';
import { ServerContext } from '@/state/server';
import { bytesToString } from '@/lib/formatters';
import { ServerDatabaseBackup } from '@/api/server/databases/getDatabaseBackups';
import downloadDatabaseBackup from '@/api/server/databases/downloadDatabaseBackup';
import useFlash from '@/plugins/useFlash';
import { httpErrorToHuman } from '@/api/http';

interface Props {
    backup: ServerDatabaseBackup;
    className?: string;
}

/**
 * A database dump is created by the panel. A user can download it, but cannot
 * rename or remove it.
 */
export default ({ backup, className }: Props) => {
    const { t } = useTranslation('strings');
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const { addError, clearFlashes } = useFlash();
    const [loading, setLoading] = useState(false);

    const onDownload = () => {
        clearFlashes('databases');
        setLoading(true);

        downloadDatabaseBackup(uuid, backup.id)
            .catch((error) => addError({ key: 'databases', message: httpErrorToHuman(error) }))
            .then(() => setLoading(false));
    };

    return (
        <GreyRowBox css={tw`flex-wrap md:flex-nowrap items-center`} className={className}>
            <div css={tw`flex items-center truncate w-full md:flex-1`}>
                <div css={tw`mr-4`}>
                    <FontAwesomeIcon icon={faDatabase} css={tw`text-neutral-300`} />
                </div>
                <div css={tw`flex flex-col truncate`}>
                    <p css={tw`break-words truncate text-sm`}>{backup.name}</p>
                    <p css={tw`mt-1 text-xs text-neutral-400 truncate`}>{backup.database}</p>
                </div>
            </div>
            <div css={tw`flex-1 md:flex-none md:w-48 mt-4 md:mt-0 md:ml-8 md:text-center`}>
                <p title={format(backup.createdAt, 'ddd, MMMM do, yyyy HH:mm:ss')} css={tw`text-sm`}>
                    {formatDistanceToNow(backup.createdAt, { includeSeconds: true, addSuffix: true })}
                </p>
                <p css={tw`text-2xs text-neutral-500 uppercase mt-1`}>
                    {t('client.databases.backup_created')} &middot; {bytesToString(backup.bytes)}
                </p>
            </div>
            <Can action={'database.view_password'}>
                <div css={tw`mt-4 md:mt-0 ml-6`}>
                    {loading ? (
                        <Spinner size={'small'} />
                    ) : (
                        <Button isSecondary onClick={onDownload}>
                            <FontAwesomeIcon icon={faDownload} fixedWidth />
                            <span css={tw`ml-2`}>{t('client.databases.backup_download')}</span>
                        </Button>
                    )}
                </div>
            </Can>
        </GreyRowBox>
    );
};
