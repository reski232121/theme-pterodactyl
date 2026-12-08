import React from 'react';
import { Schedule } from '@/api/server/schedules/getServerSchedules';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCalendarAlt } from '@fortawesome/free-solid-svg-icons';
import { format } from 'date-fns';
import tw from 'twin.macro';
import ScheduleCronRow from '@/components/server/schedules/ScheduleCronRow';
import { useTranslation } from 'react-i18next';

export default ({ schedule }: { schedule: Schedule }) => {
    const { t } = useTranslation('strings');

    return (
        <>
            <div css={tw`hidden md:block`}>
                <FontAwesomeIcon icon={faCalendarAlt} fixedWidth />
            </div>
            <div css={tw`flex-1 md:ml-4`}>
                <p>{schedule.name}</p>
                <p css={tw`text-xs text-neutral-400`}>
                    {t('client.schedules.last_run_at')}{' '}
                    {schedule.lastRunAt ? format(schedule.lastRunAt, "MMM do 'at' h:mma") : t('client.schedules.never')}
                </p>
            </div>
            <div>
                <p
                    css={[
                        tw`py-1 px-3 rounded-full text-xs uppercase sm:hidden`,
                        schedule.isActive
                            ? tw`bg-state-success/20 text-state-success border border-state-success/40`
                            : tw`bg-neutral-500/20 text-neutral-400 border border-neutral-500/40`,
                    ]}
                >
                    {t(schedule.isActive ? 'client.schedules.active' : 'client.schedules.inactive')}
                </p>
            </div>
            <ScheduleCronRow cron={schedule.cron} css={tw`mx-auto sm:mx-8 w-full sm:w-auto mt-4 sm:mt-0`} />
            <div>
                <p
                    css={[
                        tw`py-1 px-3 rounded-full text-xs uppercase hidden sm:block`,
                        schedule.isActive && !schedule.isProcessing
                            ? tw`bg-state-success/20 text-state-success border border-state-success/40`
                            : tw`bg-neutral-500/20 text-neutral-400 border border-neutral-500/40`,
                    ]}
                >
                    {t(
                        schedule.isProcessing
                            ? 'client.schedules.processing'
                            : schedule.isActive
                            ? 'client.schedules.active'
                            : 'client.schedules.inactive'
                    )}
                </p>
            </div>
        </>
    );
};
