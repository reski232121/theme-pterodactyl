import * as React from 'react';
import tw, { TwStyle } from 'twin.macro';
import styled from 'styled-components/macro';

export type FlashMessageType = 'success' | 'info' | 'warning' | 'error';

interface Props {
    title?: string;
    children: React.ReactNode;
    type?: FlashMessageType;
}

const styling = (type?: FlashMessageType): TwStyle | string => {
    switch (type) {
        case 'error':
            return tw`bg-state-danger/20 border-state-danger/40 text-state-danger`;
        case 'info':
            return tw`bg-primary-500/20 border-primary-500/40 text-primary-300`;
        case 'success':
            return tw`bg-state-success/20 border-state-success/40 text-state-success`;
        case 'warning':
            return tw`bg-state-warning/20 border-state-warning/40 text-state-warning`;
        default:
            return '';
    }
};

const getBackground = (type?: FlashMessageType): TwStyle | string => {
    switch (type) {
        case 'error':
            return tw`bg-state-danger text-neutral-950`;
        case 'info':
            return tw`bg-primary-500 text-neutral-950`;
        case 'success':
            return tw`bg-state-success text-neutral-950`;
        case 'warning':
            return tw`bg-state-warning text-neutral-950`;
        default:
            return '';
    }
};

const Container = styled.div<{ $type?: FlashMessageType }>`
    ${tw`p-2 border items-center leading-normal rounded-lg flex w-full text-sm text-neutral-100`};
    ${(props) => styling(props.$type)};
`;
Container.displayName = 'MessageBox.Container';

const MessageBox = ({ title, children, type }: Props) => (
    <Container css={tw`lg:inline-flex`} $type={type} role={'alert'}>
        {title && (
            <span
                className={'title'}
                css={[
                    tw`flex rounded-full uppercase px-2 py-1 text-xs font-bold mr-3 leading-none`,
                    getBackground(type),
                ]}
            >
                {title}
            </span>
        )}
        <span css={tw`mr-2 text-left flex-auto`}>{children}</span>
    </Container>
);
MessageBox.displayName = 'MessageBox';

export default MessageBox;
