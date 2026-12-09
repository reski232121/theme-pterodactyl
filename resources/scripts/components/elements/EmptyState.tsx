import React from 'react';
import tw from 'twin.macro';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconDefinition } from '@fortawesome/fontawesome-svg-core';
import { faInbox } from '@fortawesome/free-solid-svg-icons';

interface Props {
    icon?: IconDefinition;
    title: string;
    message?: string;
    children?: React.ReactNode;
}

/**
 * Shared empty state for client pages. It keeps one card style instead of the
 * plain paragraph that Pterodactyl renders when a list has no rows.
 */
const EmptyState = ({ icon = faInbox, title, message, children }: Props) => (
    <div css={tw`bg-neutral-800 border border-white/10 rounded-xl px-6 py-10 text-center`}>
        <div
            css={tw`mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-cyan-500/10 text-cyan-400`}
        >
            <FontAwesomeIcon icon={icon} css={tw`text-xl`} />
        </div>
        <p css={tw`text-neutral-100 font-medium`}>{title}</p>
        {message && <p css={tw`text-sm text-neutral-400 mt-1`}>{message}</p>}
        {children && <div css={tw`mt-4`}>{children}</div>}
    </div>
);

export default EmptyState;
