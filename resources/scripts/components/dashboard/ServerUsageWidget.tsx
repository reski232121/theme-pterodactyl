import React, { useEffect, useMemo, useState } from 'react';
import { Server } from '@/api/server/getServer';
import { ServerStats } from '@/api/server/getServerResourceUsage';
import { subscribeToActiveServerResources } from '@/lib/serverResourceStore';
import { bytesToString, mbToBytes } from '@/lib/formatters';
import { useTranslation } from 'react-i18next';
import tw from 'twin.macro';

const UsageBar = ({ label, value, detail }: { label: string; value: number; detail: string }) => (
    <div css={tw`flex flex-col gap-1`}>
        <div css={tw`flex items-center justify-between text-[0.65rem] uppercase tracking-wider text-neutral-500`}>
            <span>{label}</span>
            <span css={tw`tabular-nums text-neutral-300`}>{detail}</span>
        </div>
        <div css={tw`h-1.5 w-full overflow-hidden rounded-full bg-neutral-700`}>
            <div
                css={[
                    tw`h-full rounded-full transition-all duration-300`,
                    value >= 90 ? tw`bg-state-danger` : value >= 70 ? tw`bg-state-warning` : tw`bg-cyan-500`,
                ]}
                style={{ width: `${value}%` }}
            />
        </div>
    </div>
);

/**
 * A compact live usage list for the servers currently visible on the
 * dashboard. It reuses the shared resource subscription, so it adds no
 * requests of its own.
 */
export default ({ servers }: { servers: Server[] }) => {
    const { t } = useTranslation('strings');
    const [stats, setStats] = useState<Record<string, ServerStats>>({});

    useEffect(() => subscribeToActiveServerResources(setStats), []);

    const rows = useMemo(
        () => servers.filter((server) => !!stats[server.uuid]).map((server) => ({ server, usage: stats[server.uuid] })),
        [servers, stats]
    );

    if (rows.length === 0) return null;

    return (
        <div css={tw`mb-4 rounded-xl bg-neutral-800 p-4 border`} style={{ borderColor: 'var(--color-border)' }}>
            <div css={tw`mb-3 flex items-center justify-between gap-3`}>
                <h3 css={tw`text-sm uppercase tracking-wide text-neutral-400`}>{t('client.summary.usage_title')}</h3>
                <p css={tw`text-xs text-neutral-500`}>{t('client.summary.live')}</p>
            </div>
            <div css={tw`space-y-3`}>
                {rows.map(({ server, usage }) => {
                    const memoryLimit = mbToBytes(server.limits.memory);
                    const diskLimit = mbToBytes(server.limits.disk);
                    const memory = memoryLimit > 0 ? Math.min(100, (usage.memoryUsageInBytes / memoryLimit) * 100) : 0;
                    const disk = diskLimit > 0 ? Math.min(100, (usage.diskUsageInBytes / diskLimit) * 100) : 0;
                    const cpu = Math.max(0, Math.min(100, usage.cpuUsagePercent));

                    return (
                        <div key={server.uuid} css={tw`grid grid-cols-1 gap-2 sm:grid-cols-4 sm:items-center`}>
                            <p css={tw`truncate text-sm text-neutral-200`}>{server.name}</p>
                            <UsageBar label='CPU' value={cpu} detail={`${cpu.toFixed(1)}%`} />
                            <UsageBar
                                label={t('client.summary.memory')}
                                value={memory}
                                detail={bytesToString(usage.memoryUsageInBytes)}
                            />
                            <UsageBar
                                label={t('client.summary.disk')}
                                value={disk}
                                detail={bytesToString(usage.diskUsageInBytes)}
                            />
                        </div>
                    );
                })}
            </div>
        </div>
    );
};
