import React, { forwardRef } from 'react';
import { Form } from 'formik';
import styled from 'styled-components/macro';
import { breakpoint, themeManifest } from '@/theme';
import FlashMessageRender from '@/components/FlashMessageRender';
import tw from 'twin.macro';

type Props = React.DetailedHTMLProps<React.FormHTMLAttributes<HTMLFormElement>, HTMLFormElement> & {
    title?: string;
};

interface ExtendedWindow extends Window {
    ZeroSixBranding?: {
        logo?: string | null;
    };
}

/**
 * Branding values come from theme.json through window.ZeroSixBranding, so the
 * login page follows the theme without hardcoding the logo path here.
 */
const branding = (window as ExtendedWindow).ZeroSixBranding;

const Container = styled.div`
    ${breakpoint('sm')`
        ${tw`w-4/5 mx-auto`}
    `};

    ${breakpoint('md')`
        ${tw`p-10`}
    `};

    ${breakpoint('lg')`
        ${tw`w-3/5`}
    `};

    ${breakpoint('xl')`
        ${tw`w-full`}
        max-width: 700px;
    `};
`;

export default forwardRef<HTMLFormElement, Props>(({ title, ...props }, ref) => (
    <Container>
        {title && <h2 css={tw`text-3xl text-center text-neutral-100 font-medium py-4`}>{title}</h2>}
        <FlashMessageRender css={tw`mb-2 px-1`} />
        <Form {...props} ref={ref}>
            <div
                css={tw`md:flex w-full rounded-2xl border shadow-2xl p-6 md:p-8 mx-1`}
                style={{
                    backgroundColor: 'var(--color-primary, #151a20)',
                    borderColor: 'var(--color-border, rgba(255, 255, 255, 0.06))',
                    // The cyan glow mirrors the accent token without tinting the whole card.
                    backgroundImage: 'radial-gradient(600px 240px at 0% 0%, rgba(6, 182, 212, 0.14), transparent 70%)',
                }}
            >
                <div css={tw`flex-none select-none mb-6 md:mb-0 md:mr-6 self-center`}>
                    <img src={branding?.logo || '/assets/svgs/pterodactyl.svg'} css={tw`block w-40 md:w-48 mx-auto`} />
                </div>
                <div css={tw`flex-1`}>{props.children}</div>
            </div>
        </Form>
        <p css={tw`text-center text-neutral-500 text-xs mt-4`}>
            <a
                rel={'noopener nofollow noreferrer'}
                href={themeManifest.brand.url}
                target={themeManifest.brand.url.startsWith('http') ? '_blank' : undefined}
                css={tw`no-underline text-neutral-500 hover:text-neutral-300`}
            >
                {themeManifest.brand.name}
            </a>
            &nbsp;&copy;{' '}
            {themeManifest.brand.since === new Date().getFullYear()
                ? new Date().getFullYear()
                : `${themeManifest.brand.since} - ${new Date().getFullYear()}`}
        </p>
    </Container>
));
