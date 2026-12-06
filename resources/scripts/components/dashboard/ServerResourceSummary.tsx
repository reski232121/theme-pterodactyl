import React, { useEffect, useMemo, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faHdd, faMemory, faMicrochip, faServer } from '@fortawesome/free-solid-svg-icons';
import { Server } from '@/api/server/getServer';
import { ServerStats } from '@/api/server/getServerResourceUsage';
import { subscribeToActiveServerResources } from '@/lib/serverResourceStore';
import { useTranslation } from 'react-i18next';
import { bytesToString, mbToBytes } from '@/lib/formatters';
import tw from 'twin.macro';

interface Summary {
    sampled: number;
    online: number;
    cpu: number;
    memoryUsed: number;
    memoryLimit: number;
    diskUsed: number;
    diskLimit: number;
}

const EMPTY: Summary = {
    sampled: 0,
    online: 0,
    cpu: 0,
    memoryUsed: 0,
    memoryLimit: 0,
    diskUsed: 0,
    diskLimit: 0,
};

const percent = (used: number, limit: number) => (limit > 0 ? Math.min(100, (used / limit) * 100) : 0);

/**
 * A thin bar under each metric. Cyan is the normal level, the warning state
 * starts at 70% and the danger state at 90%, matching the row alarms.
 */
const Meter = ({ value }: { value: number }) => {
    const width = Math.max(0, Math.min(100, value));

    return (
        <div css={tw`h-1.5 w-full overflow-hidden rounded-full bg-neutral-700`}>
            <div
                css={[
                    tw`h-full rounded-full transition-all duration-300`,
                    width >= 90 ? tw`bg-state-danger` : width >= 70 ? tw`bg-state-warning` : tw`bg-cyan-500`,
                ]}
                style={{ width: `${width}%` }}
            />
        </div>
    );
};

const Card = ({
    icon,
    label,
    value,
    detail,
    meter,
}: {
    icon: any;
    label: string;
    value: string;
    detail?: string;
    meter?: number;
}) => (
    <div
        css={tw`flex h-full flex-col gap-3 rounded-xl bg-neutral-800 p-4 border`}
        style={{ borderColor: 'var(--color-border)' }}
    >
        <div css={tw`flex items-center justify-between gap-2`}>
            <p css={tw`text-[0.65rem] uppercase tracking-wider text-neutral-400`}>{label}</p>
            <FontAwesomeIcon icon={icon} css={tw`text-xs text-neutral-500`} fixedWidth />
        </div>
        <p css={tw`text-2xl font-semibold leading-none text-neutral-100 tabular-nums`}>{value}</p>
        {typeof meter === 'number' && <Meter value={meter} />}
        {detail && <p css={tw`text-xs leading-none text-neutral-500`}>{detail}</p>}
    </div>
);

/**
 * Summarises the servers visible on this page without opening each server.
 * Resource data comes from the existing client API and is polled lightly.
 */
export default ({ servers }: { servers: Server[] }) => {
    const { t } = useTranslation('strings');
    const [stats, setStats] = useState<Record<string, ServerStats>>({});

    // Follow exactly the servers the visible rows are polling. The summary never
    // starts a request of its own, so it adds no load and follows the viewport.
    useEffect(() => subscribeToActiveServerResources(setStats), []);

    const byUuid = useMemo(() => new Map(servers.map((server) => [server.uuid, server])), [servers]);

    const summary = useMemo<Summary>(() => {
        return Object.keys(stats).reduce<Summary>((carry, uuid) => {
            const server = byUuid.get(uuid);
            const usage = stats[uuid];

            if (!server || !usage) return carry;

            return {
                sampled: carry.sampled + 1,
                online: carry.online + (usage.status === 'running' || usage.status === 'starting' ? 1 : 0),
                cpu: carry.cpu + usage.cpuUsagePercent,
                memoryUsed: carry.memoryUsed + usage.memoryUsageInBytes,
                memoryLimit: carry.memoryLimit + mbToBytes(server.limits.memory),
                diskUsed: carry.diskUsed + usage.diskUsageInBytes,
                diskLimit: carry.diskLimit + mbToBytes(server.limits.disk),
            };
        }, EMPTY);
    }, [byUuid, stats]);

    if (summary.sampled === 0) return null;

    const memoryLimit = summary.memoryLimit > 0 ? bytesToString(summary.memoryLimit) : t('client.summary.unlimited');
    const diskLimit = summary.diskLimit > 0 ? bytesToString(summary.diskLimit) : t('client.summary.unlimited');

    return (
        <div css={tw`mb-4 rounded-xl bg-neutral-800 p-4 border`} style={{ borderColor: 'var(--color-border)' }}>
            <div css={tw`mb-4 flex items-center justify-between gap-3`}>
                <h3 css={tw`text-sm uppercase tracking-wide text-neutral-400`}>{t('client.summary.overview')}</h3>
                <p css={tw`text-xs text-neutral-500`}>
                    {t('client.summary.running', { online: summary.online, sampled: summary.sampled })}
                </p>
            </div>
            <div css={tw`grid grid-cols-2 gap-3 lg:grid-cols-4`}>
                <Card
                    icon={faServer}
                    label={t('client.summary.visible')}
                    value={String(summary.sampled)}
                    detail={t('client.summary.running', { online: summary.online, sampled: summary.sampled })}
                    meter={percent(summary.online, summary.sampled)}
                />
                <Card
                    icon={faMicrochip}
                    label={t('client.summary.cpu')}
                    value={`${summary.cpu.toFixed(1)}%`}
                    detail={t('client.summary.of', { limit: `${summary.sampled * 100}%` })}
                    meter={percent(summary.cpu, summary.sampled * 100)}
                />
                <Card
                    icon={faMemory}
                    label={t('client.summary.memory')}
                    value={bytesToString(summary.memoryUsed)}
                    detail={t('client.summary.of', { limit: memoryLimit })}
                    meter={percent(summary.memoryUsed, summary.memoryLimit)}
                />
                <Card
                    icon={faHdd}
                    label={t('client.summary.disk')}
                    value={bytesToString(summary.diskUsed)}
                    detail={t('client.summary.of', { limit: diskLimit })}
                    meter={percent(summary.diskUsed, summary.diskLimit)}
                />
            </div>
        </div>
    );
};
