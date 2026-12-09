import React, { useState } from 'react';
import { format, formatDistanceToNow } from 'date-fns';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faArchive, faBoxOpen, faCloudDownloadAlt, faEllipsisH } from '@fortawesome/free-solid-svg-icons';
import tw from 'twin.macro';
import Spinner from '@/components/elements/Spinner';
import GreyRowBox from '@/components/elements/GreyRowBox';
import DropdownMenu, { DropdownButtonRow } from '@/components/elements/DropdownMenu';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';
import Can from '@/components/elements/Can';
import { Dialog } from '@/components/elements/dialog';
import Input from '@/components/elements/Input';
import useFlash from '@/plugins/useFlash';
import { ServerContext } from '@/state/server';
import { bytesToString } from '@/lib/formatters';
import { ServerBackup } from '@/api/server/types';
import getServerBackups from '@/api/swr/getServerBackups';
import getBackupDownloadUrl from '@/api/server/backups/getBackupDownloadUrl';
import { restoreServerBackup } from '@/api/server/backups';

interface Props {
    backup: ServerBackup;
    className?: string;
}

/**
 * Read-only row for a backup that the panel created. Users can download or
 * restore it, but they cannot rename, lock or delete it.
 */
export default ({ backup, className }: Props) => {
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const setServerFromState = ServerContext.useStoreActions((actions) => actions.server.setServerFromState);
    const { clearFlashes, clearAndAddHttpError } = useFlash();
    const { mutate } = getServerBackups();

    const [loading, setLoading] = useState(false);
    const [restoreOpen, setRestoreOpen] = useState(false);
    const [truncate, setTruncate] = useState(false);

    const onDownload = () => {
        setLoading(true);
        clearFlashes('backups');

        getBackupDownloadUrl(uuid, backup.uuid)
            .then((url) => {
                // @ts-expect-error this is valid
                window.location = url;
            })
            .catch((error) => clearAndAddHttpError({ key: 'backups', error }))
            .then(() => setLoading(false));
    };

    const onRestore = () => {
        setLoading(true);
        clearFlashes('backups');

        restoreServerBackup(uuid, backup.uuid, truncate)
            .then(() => {
                setServerFromState((state) => ({ ...state, status: 'restoring_backup' }));
                setRestoreOpen(false);
            })
            .catch((error) => clearAndAddHttpError({ key: 'backups', error }))
            .then(() => setLoading(false))
            .then(() => mutate());
    };

    return (
        <>
            <Dialog.Confirm
                open={restoreOpen}
                onClose={() => setRestoreOpen(false)}
                confirm={'Restore'}
                title={`Restore "${backup.name}"`}
                onConfirmed={onRestore}
            >
                <p>
                    Your server will be stopped. You will not be able to control the power state, access the file
                    manager, or create additional backups until the restore is complete.
                </p>
                <p css={tw`mt-4 -mb-2 bg-gray-700 p-3 rounded`}>
                    <label htmlFor={'automatic_restore_truncate'} css={tw`text-base flex items-center cursor-pointer`}>
                        <Input
                            type={'checkbox'}
                            css={tw`text-red-500! w-5! h-5! mr-2`}
                            id={'automatic_restore_truncate'}
                            value={'true'}
                            checked={truncate}
                            onChange={() => setTruncate((state) => !state)}
                        />
                        Delete all files before restoring the backup.
                    </label>
                </p>
            </Dialog.Confirm>
            <SpinnerOverlay visible={loading} fixed />
            <GreyRowBox css={tw`flex-wrap md:flex-nowrap items-center`} className={className}>
                <div css={tw`flex items-center truncate w-full md:flex-1`}>
                    <div css={tw`mr-4`}>
                        {backup.completedAt !== null ? (
                            <FontAwesomeIcon icon={faArchive} css={tw`text-neutral-300`} />
                        ) : (
                            <Spinner size={'small'} />
                        )}
                    </div>
                    <div css={tw`flex flex-col truncate`}>
                        <div css={tw`flex items-center text-sm mb-1`}>
                            {backup.completedAt !== null && !backup.isSuccessful && (
                                <span
                                    css={tw`bg-red-500/20 py-px px-2 rounded-full text-red-400 text-xs uppercase border border-red-500/40 mr-2`}
                                >
                                    Failed
                                </span>
                            )}
                            <p css={tw`break-words truncate`}>{backup.name}</p>
                            {backup.completedAt !== null && backup.isSuccessful && (
                                <span css={tw`ml-3 text-neutral-300 text-xs font-extralight hidden sm:inline`}>
                                    {bytesToString(backup.bytes)}
                                </span>
                            )}
                        </div>
                        <p css={tw`mt-1 md:mt-0 text-xs text-neutral-400 font-mono truncate`}>{backup.checksum}</p>
                    </div>
                </div>
                <div css={tw`flex-1 md:flex-none md:w-48 mt-4 md:mt-0 md:ml-8 md:text-center`}>
                    <p title={format(backup.createdAt, 'ddd, MMMM do, yyyy HH:mm:ss')} css={tw`text-sm`}>
                        {formatDistanceToNow(backup.createdAt, { includeSeconds: true, addSuffix: true })}
                    </p>
                    <p css={tw`text-2xs text-neutral-500 uppercase mt-1`}>Created</p>
                </div>
                <Can action={['backup.download', 'backup.restore']} matchAny>
                    <div css={tw`mt-4 md:mt-0 ml-6`} style={{ marginRight: '-0.5rem' }}>
                        {!backup.completedAt || !backup.isSuccessful ? (
                            <div css={tw`p-2 invisible`}>
                                <FontAwesomeIcon icon={faEllipsisH} />
                            </div>
                        ) : (
                            <DropdownMenu
                                renderToggle={(onClick) => (
                                    <button
                                        onClick={onClick}
                                        css={tw`text-gray-200 transition-colors duration-150 hover:text-gray-100 p-2`}
                                    >
                                        <FontAwesomeIcon icon={faEllipsisH} />
                                    </button>
                                )}
                            >
                                <div css={tw`text-sm`}>
                                    <Can action={'backup.download'}>
                                        <DropdownButtonRow onClick={onDownload}>
                                            <FontAwesomeIcon fixedWidth icon={faCloudDownloadAlt} css={tw`text-xs`} />
                                            <span css={tw`ml-2`}>Download</span>
                                        </DropdownButtonRow>
                                    </Can>
                                    <Can action={'backup.restore'}>
                                        <DropdownButtonRow onClick={() => setRestoreOpen(true)}>
                                            <FontAwesomeIcon fixedWidth icon={faBoxOpen} css={tw`text-xs`} />
                                            <span css={tw`ml-2`}>Restore</span>
                                        </DropdownButtonRow>
                                    </Can>
                                </div>
                            </DropdownMenu>
                        )}
                    </div>
                </Can>
            </GreyRowBox>
        </>
    );
};
