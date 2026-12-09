import React, { useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faExternalLinkAlt } from '@fortawesome/free-solid-svg-icons';
import getPhpMyAdminToken from '@/api/server/databases/getTokenDatabase';
import { httpErrorToHuman } from '@/api/http';
import { ServerContext } from '@/state/server';
import useFlash from '@/plugins/useFlash';
import Button from '@/components/elements/Button';
import tw from 'twin.macro';

interface Props {
    databaseId: string;
}

export default ({ databaseId }: Props) => {
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const { addError, clearFlashes } = useFlash();
    const [loading, setLoading] = useState(false);

    const open = () => {
        clearFlashes('database:phpmyadmin');
        setLoading(true);

        getPhpMyAdminToken(uuid, databaseId)
            .then(({ encryption, url, cookie_domain, cookie_name }) => {
                document.cookie = `${cookie_name}=${encodeURIComponent(
                    encryption
                )}; path=/; domain=${cookie_domain}; secure; samesite=none`;

                window.open(`${url.replace(/\/$/, '')}/token.php`, '_blank', 'noopener');
            })
            .catch((error) => {
                console.error(error);
                addError({ key: 'database:phpmyadmin', message: httpErrorToHuman(error) });
            })
            .then(() => setLoading(false));
    };

    return (
        <Button isSecondary css={tw`mr-2`} onClick={open} disabled={loading} title={'Open in phpMyAdmin'}>
            <FontAwesomeIcon icon={faExternalLinkAlt} fixedWidth />
        </Button>
    );
};
