import React from 'react';
import Icon from '@/components/elements/Icon';
import { IconDefinition } from '@fortawesome/free-solid-svg-icons';
import classNames from 'classnames';
import styles from './style.module.css';
import useFitText from 'use-fit-text';
import CopyOnClick from '@/components/elements/CopyOnClick';
import tw from 'twin.macro';

export type StatTone = 'success' | 'warning' | 'danger';

interface StatBlockProps {
    title: string;
    copyOnClick?: string;
    tone?: StatTone;
    icon: IconDefinition;
    children: React.ReactNode;
    className?: string;
}

const TONE_DOT: Record<StatTone, any> = {
    success: tw`bg-state-success`,
    warning: tw`bg-state-warning`,
    danger: tw`bg-state-danger`,
};

export default ({ title, copyOnClick, tone, icon, className, children }: StatBlockProps) => {
    const { fontSize, ref } = useFitText({ minFontSize: 8, maxFontSize: 500 });

    return (
        <CopyOnClick text={copyOnClick}>
            <div className={classNames(styles.stat_block, className)}>
                <div className={styles.icon}>
                    <Icon icon={icon} />
                </div>
                <div className={'flex flex-col justify-center overflow-hidden w-full'}>
                    <p
                        className={
                            'font-header font-medium leading-tight text-[0.65rem] uppercase tracking-wider text-neutral-400 flex items-center'
                        }
                    >
                        {tone && <span css={[tw`mr-1.5 inline-block h-1.5 w-1.5 rounded-full`, TONE_DOT[tone]]} />}
                        {title}
                    </p>
                    <div
                        ref={ref}
                        className={'h-[1.75rem] w-full font-semibold text-neutral-100 truncate tabular-nums'}
                        style={{ fontSize }}
                    >
                        {children}
                    </div>
                </div>
            </div>
        </CopyOnClick>
    );
};
