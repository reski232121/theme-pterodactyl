import React, { useEffect, useMemo, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faHdd, faMemory, faMicrochip, faServer } from '@fortawesome/free-solid-svg-icons';
import { Server } from '@/api/server/getServer';
import getServerResourceUsage, { ServerStats } from '@/api/server/getServerResourceUsage';
import { bytesToString, mbToBytes } from '@/lib/formatters';
import tw from 'twin.macro';

const POLL_INTERVAL = 15000;
const MAX_SERVERS = 6;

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
    const sampled = useMemo(() => servers.slice(0, MAX_SERVERS), [servers]);
    const [stats, setStats] = useState<Record<string, ServerStats>>({});

    // Poll only when the sampled servers actually change, not on every render.
    const keys = sampled.map((server) => server.uuid).join(',');

    useEffect(() => {
        let active = true;
        const uuids = keys ? keys.split(',') : [];

        setStats({});

        const load = () => {
            Promise.all(
                uuids.map((uuid) =>
                    getServerResourceUsage(uuid)
                        .then((result) => [uuid, result] as const)
                        .catch(() => null)
                )
            ).then((results) => {
                if (!active) return;

                const next: Record<string, ServerStats> = {};
                results.forEach((result) => {
                    if (result) next[result[0]] = result[1];
                });

                setStats(next);
            });
        };

        load();
        const timer = window.setInterval(load, POLL_INTERVAL);

        return () => {
            active = false;
            window.clearInterval(timer);
        };
    }, [keys]);

    const summary = useMemo<Summary>(() => {
        return sampled.reduce<Summary>((carry, server) => {
            const usage = stats[server.uuid];
            if (!usage) return carry;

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
    }, [sampled, stats]);

    if (sampled.length === 0) return null;

    return (
        <div css={tw`bg-neutral-700 rounded-lg p-4 mb-4`}>
            <div css={tw`flex items-center justify-between mb-4`}>
                <h3 css={tw`text-sm uppercase text-neutral-400`}>Server overview</h3>
                <p css={tw`text-xs text-neutral-500`}>
                    {summary.sampled === 0 ? 'Collecting usage...' : `${summary.online} of ${summary.sampled} running`}
                    {servers.length > sampled.length && ` · first ${sampled.length} of ${servers.length} servers`}
                </p>
            </div>
            <div css={tw`grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4`}>
                <Stat icon={faServer} label={'Sampled'} value={String(sampled.length)} />
                <Stat icon={faMicrochip} label={'CPU'} value={`${summary.cpu.toFixed(1)}%`} />
                <Stat icon={faMemory} label={'Memory'} value={bytesToString(summary.memoryUsed)} />
                <Stat icon={faHdd} label={'Disk'} value={bytesToString(summary.diskUsed)} />
            </div>
            <div css={tw`flex flex-col sm:flex-row gap-4`}>
                <Meter label={'Memory'} used={summary.memoryUsed} limit={summary.memoryLimit} />
                <Meter label={'Disk'} used={summary.diskUsed} limit={summary.diskLimit} />
            </div>
        </div>
    );
};
