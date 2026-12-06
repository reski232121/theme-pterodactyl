import React, { useEffect, useRef, useState } from 'react';
import { Link, RouteComponentProps } from 'react-router-dom';
import login from '@/api/auth/login';
import LoginFormContainer from '@/components/auth/LoginFormContainer';
import { useStoreState } from 'easy-peasy';
import { Formik, FormikHelpers } from 'formik';
import { object, string } from 'yup';
import Field from '@/components/elements/Field';
import tw from 'twin.macro';
import Button from '@/components/elements/Button';
import Reaptcha from 'reaptcha';
import useFlash from '@/plugins/useFlash';
import { useTranslation } from 'react-i18next';

interface Values {
    username: string;
    password: string;
}

interface ExtendedWindow extends Window {
    ZeroSixBranding?: {
        loginBackground?: string | null;
    };
}

/**
 * Applies the optional login background from theme.json behind the panel while
 * this page is mounted, and restores the previous body background on unmount.
 */
const useLoginBackground = () => {
    useEffect(() => {
        const background = (window as ExtendedWindow).ZeroSixBranding?.loginBackground;
        const { body } = document;
        const previous = {
            image: body.style.backgroundImage,
            size: body.style.backgroundSize,
            position: body.style.backgroundPosition,
            repeat: body.style.backgroundRepeat,
        };

        // Without a custom image the page still gets a soft cyan glow over the
        // darkest surface, so the dark card never sits on a flat background.
        body.style.backgroundImage = background
            ? `linear-gradient(rgba(10, 13, 17, 0.85), rgba(10, 13, 17, 0.95)), url(${background})`
            : 'radial-gradient(900px 480px at 50% -20%, rgba(6, 182, 212, 0.18), transparent 65%), linear-gradient(180deg, #080b0f 0%, #0a0d11 100%)';
        body.style.backgroundSize = 'cover';
        body.style.backgroundPosition = 'center';
        body.style.backgroundRepeat = 'no-repeat';

        return () => {
            body.style.backgroundImage = previous.image;
            body.style.backgroundSize = previous.size;
            body.style.backgroundPosition = previous.position;
            body.style.backgroundRepeat = previous.repeat;
        };
    }, []);
};

const LoginContainer = ({ history }: RouteComponentProps) => {
    const { t } = useTranslation('strings');
    const ref = useRef<Reaptcha>(null);
    const [token, setToken] = useState('');

    useLoginBackground();

    const { clearFlashes, clearAndAddHttpError } = useFlash();
    const { enabled: recaptchaEnabled, siteKey } = useStoreState((state) => state.settings.data!.recaptcha);

    useEffect(() => {
        clearFlashes();
    }, []);

    const onSubmit = (values: Values, { setSubmitting }: FormikHelpers<Values>) => {
        clearFlashes();

        // If there is no token in the state yet, request the token and then abort this submit request
        // since it will be re-submitted when the recaptcha data is returned by the component.
        if (recaptchaEnabled && !token) {
            ref.current!.execute().catch((error) => {
                console.error(error);

                setSubmitting(false);
                clearAndAddHttpError({ error });
            });

            return;
        }

        login({ ...values, recaptchaData: token })
            .then((response) => {
                if (response.complete) {
                    // @ts-expect-error this is valid
                    window.location = response.intended || '/';
                    return;
                }

                history.replace('/auth/login/checkpoint', { token: response.confirmationToken });
            })
            .catch((error) => {
                console.error(error);

                setToken('');
                if (ref.current) ref.current.reset();

                setSubmitting(false);
                clearAndAddHttpError({ error });
            });
    };

    return (
        <Formik
            onSubmit={onSubmit}
            initialValues={{ username: '', password: '' }}
            validationSchema={object().shape({
                username: string().required('A username or email must be provided.'),
                password: string().required('Please enter your account password.'),
            })}
        >
            {({ isSubmitting, setSubmitting, submitForm }) => (
                <LoginFormContainer title={t('client.auth.login_title')} css={tw`w-full flex`}>
                    <Field
                        type={'text'}
                        label={t('client.auth.username_or_email')}
                        name={'username'}
                        disabled={isSubmitting}
                    />
                    <div css={tw`mt-6`}>
                        <Field
                            type={'password'}
                            label={t('client.auth.password')}
                            name={'password'}
                            disabled={isSubmitting}
                        />
                    </div>
                    <div css={tw`mt-6`}>
                        <Button type={'submit'} size={'xlarge'} isLoading={isSubmitting} disabled={isSubmitting}>
                            {t('client.auth.login')}
                        </Button>
                    </div>
                    {recaptchaEnabled && (
                        <Reaptcha
                            ref={ref}
                            size={'invisible'}
                            sitekey={siteKey || '_invalid_key'}
                            onVerify={(response) => {
                                setToken(response);
                                submitForm();
                            }}
                            onExpire={() => {
                                setSubmitting(false);
                                setToken('');
                            }}
                        />
                    )}
                    <div css={tw`mt-6 text-center`}>
                        <Link
                            to={'/auth/password'}
                            css={tw`text-xs text-neutral-500 tracking-wide no-underline uppercase hover:text-neutral-600`}
                        >
                            {t('client.auth.forgot_password')}
                        </Link>
                    </div>
                </LoginFormContainer>
            )}
        </Formik>
    );
};

export default LoginContainer;
