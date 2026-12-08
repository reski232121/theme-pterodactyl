import { ExclamationIcon, ShieldExclamationIcon } from '@heroicons/react/outline';
import React from 'react';
import classNames from 'classnames';

interface AlertProps {
    type: 'warning' | 'danger';
    className?: string;
    children: React.ReactNode;
}

export default ({ type, className, children }: AlertProps) => {
    return (
        <div
            className={classNames(
                'flex items-center border-l-8 text-neutral-100 rounded-lg px-4 py-3',
                {
                    ['border-state-danger bg-state-danger/20']: type === 'danger',
                    ['border-state-warning bg-state-warning/20']: type === 'warning',
                },
                className
            )}
        >
            {type === 'danger' ? (
                <ShieldExclamationIcon className={'w-6 h-6 text-state-danger mr-2'} />
            ) : (
                <ExclamationIcon className={'w-6 h-6 text-state-warning mr-2'} />
            )}
            {children}
        </div>
    );
};
