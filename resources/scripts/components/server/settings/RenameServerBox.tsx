import React from 'react';
import { ServerContext } from '@/state/server';
import TitledGreyBox from '@/components/elements/TitledGreyBox';
import { Field as FormikField, Form, Formik, FormikHelpers, useFormikContext } from 'formik';
import { Actions, useStoreActions } from 'easy-peasy';
import renameServer from '@/api/server/renameServer';
import Field from '@/components/elements/Field';
import { object, string } from 'yup';
import SpinnerOverlay from '@/components/elements/SpinnerOverlay';
import { ApplicationStore } from '@/state';
import { httpErrorToHuman } from '@/api/http';
import { Button } from '@/components/elements/button/index';
import tw from 'twin.macro';
import Label from '@/components/elements/Label';
import FormikFieldWrapper from '@/components/elements/FormikFieldWrapper';
import { Textarea } from '@/components/elements/Input';

interface Values {
    name: string;
    description: string;
    webhookUrl: string;
}

const RenameServerBox = () => {
    const { isSubmitting } = useFormikContext<Values>();
    const isOwner = ServerContext.useStoreState((state) => state.server.data!.isOwner);

    return (
        <TitledGreyBox title={'Change Server Details'} css={tw`relative`}>
            <SpinnerOverlay visible={isSubmitting} />
            <Form css={tw`mb-0`}>
                <Field id={'name'} name={'name'} label={'Server Name'} type={'text'} />
                <div css={tw`mt-6`}>
                    <Label>Server Description</Label>
                    <FormikFieldWrapper name={'description'}>
                        <FormikField as={Textarea} name={'description'} rows={3} />
                    </FormikFieldWrapper>
                </div>
                {isOwner && (
                    <div css={tw`mt-6`}>
                        <Field
                            id={'webhookUrl'}
                            name={'webhookUrl'}
                            label={'Discord Webhook URL'}
                            type={'text'}
                            description={
                                'Optional. Activity for this server goes to this webhook instead of the panel webhook.'
                            }
                        />
                    </div>
                )}
                <div css={tw`mt-6 text-right`}>
                    <Button type={'submit'}>Save</Button>
                </div>
            </Form>
        </TitledGreyBox>
    );
};

export default () => {
    const server = ServerContext.useStoreState((state) => state.server.data!);
    const setServer = ServerContext.useStoreActions((actions) => actions.server.setServer);
    const { addError, clearFlashes } = useStoreActions((actions: Actions<ApplicationStore>) => actions.flashes);

    const submit = ({ name, description, webhookUrl }: Values, { setSubmitting }: FormikHelpers<Values>) => {
        clearFlashes('settings');
        renameServer(server.uuid, name, description, server.isOwner ? webhookUrl : undefined)
            .then(() =>
                setServer({
                    ...server,
                    name,
                    description,
                    webhookUrl: server.isOwner ? webhookUrl || null : server.webhookUrl,
                })
            )
            .catch((error) => {
                console.error(error);
                addError({ key: 'settings', message: httpErrorToHuman(error) });
            })
            .then(() => setSubmitting(false));
    };

    return (
        <Formik
            onSubmit={submit}
            initialValues={{
                name: server.name,
                description: server.description,
                webhookUrl: server.webhookUrl || '',
            }}
            validationSchema={object().shape({
                name: string().required().min(1),
                description: string().nullable(),
                webhookUrl: string().nullable(),
            })}
        >
            <RenameServerBox />
        </Formik>
    );
};
