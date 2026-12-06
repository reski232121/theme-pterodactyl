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

const Stat = ({ icon, label, value }: { icon: any; label: string; value: string }) => (
    <div css={tw`flex items-center`}>
        <FontAwesomeIcon icon={icon} css={tw`text-neutral-500 mr-3`} fixedWidth />
        <div>
            <p css={tw`text-xs uppercase text-neutral-500 leading-none mb-1`}>{label}</p>
            <p css={tw`text-sm text-neutral-100 leading-none`}>{value}</p>
        </div>
    </div>
);

const Meter = ({ label, used, limit }: { label: string; used: number; limit: number }) => {
    const value = percent(used, limit);

    return (
        <div css={tw`flex-1 min-w-full sm:min-w-0`}>
            <div css={tw`flex justify-between text-xs text-neutral-400 mb-1`}>
                <span>{label}</span>
                <span>
                    {bytesToString(used)} / {limit > 0 ? bytesToString(limit) : 'unlimited'}
                </span>
            </div>
            <div css={tw`h-2 rounded bg-neutral-700 overflow-hidden`}>
                <div
                    css={[
                        tw`h-full rounded transition-all duration-300`,
                        value >= 90 ? tw`bg-red-500` : value >= 70 ? tw`bg-yellow-500` : tw`bg-cyan-500`,
                    ]}
                    style={{ width: `${value}%` }}
                />
            </div>
        </div>
    );
};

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

    return (
        <div css={tw`bg-neutral-700 rounded-lg p-4 mb-4`}>
            <div css={tw`flex items-center justify-between mb-4`}>
                <h3 css={tw`text-sm uppercase text-neutral-400`}>{t('client.summary.overview')}</h3>
                <p css={tw`text-xs text-neutral-500`}>
                    {t('client.summary.running', { online: summary.online, sampled: summary.sampled })}
                </p>
            </div>
            <div css={tw`grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4`}>
                <Stat icon={faServer} label={t('client.summary.visible')} value={String(summary.sampled)} />
                <Stat icon={faMicrochip} label={t('client.summary.cpu')} value={`${summary.cpu.toFixed(1)}%`} />
                <Stat icon={faMemory} label={t('client.summary.memory')} value={bytesToString(summary.memoryUsed)} />
                <Stat icon={faHdd} label={t('client.summary.disk')} value={bytesToString(summary.diskUsed)} />
            </div>
            <div css={tw`flex flex-col sm:flex-row gap-4`}>
                <Meter label={t('client.summary.memory')} used={summary.memoryUsed} limit={summary.memoryLimit} />
                <Meter label={t('client.summary.disk')} used={summary.diskUsed} limit={summary.diskLimit} />
            </div>
        </div>
    );
};
