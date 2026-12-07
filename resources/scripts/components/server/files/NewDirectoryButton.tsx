import React, { useEffect, useState } from 'react';
import { ServerContext } from '@/state/server';
import { Form, Formik, FormikHelpers } from 'formik';
import Field from '@/components/elements/Field';
import { join, normalize } from 'pathe';
import { object, string } from 'yup';
import createDirectory from '@/api/server/files/createDirectory';
import tw from 'twin.macro';
import { Button } from '@/components/elements/button/index';
import { FileObject } from '@/api/server/files/loadDirectory';
import { useFlashKey } from '@/plugins/useFlash';
import useFileManagerSwr from '@/plugins/useFileManagerSwr';
import { WithClassname } from '@/components/types';
import FlashMessageRender from '@/components/FlashMessageRender';
import { Dialog } from '@/components/elements/dialog';
import Code from '@/components/elements/Code';
import { useTranslation } from 'react-i18next';

interface Values {
    directoryName: string;
}

const displayNameForDirectory = (name: string): string =>
    normalize(name)
        .replace(/^(\.\.\/|\/)+/, '')
        .split('/', 1)[0] || name;

const generateDirectoryData = (name: string): FileObject => {
    const displayName = displayNameForDirectory(name);

    return {
        key: `dir_${displayName}`,
        name: displayName,
        mode: 'drwxr-xr-x',
        modeBits: '0755',
        size: 0,
        isFile: false,
        isSymlink: false,
        mimetype: '',
        createdAt: new Date(),
        modifiedAt: new Date(),
        isArchiveType: () => false,
        isEditable: () => false,
    };
};

const NewDirectoryDialog = ({ onClose }: { onClose: () => void }) => {
    const { t } = useTranslation('strings');
    const schema = object().shape({
        directoryName: string().required(t('client.files.directory_name_required')),
    });
    const uuid = ServerContext.useStoreState((state) => state.server.data!.uuid);
    const directory = ServerContext.useStoreState((state) => state.files.directory);

    const { mutate } = useFileManagerSwr();
    const { clearAndAddHttpError } = useFlashKey('files:directory-modal');

    useEffect(() => {
        return () => {
            clearAndAddHttpError();
        };
    }, []);

    const submit = ({ directoryName }: Values, { setSubmitting }: FormikHelpers<Values>) => {
        createDirectory(uuid, directory, directoryName)
            .then(() => mutate((data) => [...data, generateDirectoryData(directoryName)], false))
            .then(() => onClose())
            .catch((error) => {
                setSubmitting(false);
                clearAndAddHttpError(error);
            });
    };

    return (
        <Formik onSubmit={submit} validationSchema={schema} initialValues={{ directoryName: '' }}>
            {({ submitForm, values }) => (
                <>
                    <FlashMessageRender key={'files:directory-modal'} />
                    <Form css={tw`m-0`}>
                        <Field
                            autoFocus
                            id={'directoryName'}
                            name={'directoryName'}
                            label={t('client.files.directory_name')}
                        />
                        <p css={tw`mt-2 text-sm md:text-base break-all`}>
                            <span css={tw`text-neutral-200`}>{t('client.files.directory_created_as')}&nbsp;</span>
                            <Code>
                                /home/container/
                                <span css={tw`text-cyan-200`}>
                                    {join(directory, values.directoryName).replace(/^(\.\.\/|\/)+/, '')}
                                </span>
                            </Code>
                        </p>
                    </Form>
                    <Dialog.Footer>
                        <Button.Text className={'w-full sm:w-auto'} onClick={onClose}>
                            {t('client.common.cancel')}
                        </Button.Text>
                        <Button className={'w-full sm:w-auto'} onClick={submitForm}>
                            {t('client.common.create')}
                        </Button>
                    </Dialog.Footer>
                </>
            )}
        </Formik>
    );
};

const NewDirectoryButton = ({ className }: WithClassname) => {
    const { t } = useTranslation('strings');
    const [open, setOpen] = useState(false);

    return (
        <>
            <Dialog open={open} onClose={() => setOpen(false)} title={t('client.files.create_directory')}>
                <NewDirectoryDialog onClose={() => setOpen(false)} />
            </Dialog>
            <Button.Text onClick={() => setOpen(true)} className={className}>
                {t('client.files.create_directory')}
            </Button.Text>
        </>
    );
};

export default NewDirectoryButton;
