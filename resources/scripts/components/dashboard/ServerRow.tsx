import React, { memo, useEffect, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faEthernet, faHdd, faMemory, faMicrochip, faServer } from '@fortawesome/free-solid-svg-icons';
import { Link } from 'react-router-dom';
import { Server } from '@/api/server/getServer';
import { ServerStats } from '@/api/server/getServerResourceUsage';
import { subscribeToServerResources } from '@/lib/serverResourceStore';
import useElementVisibility from '@/lib/useElementVisibility';
import { bytesToString, ip, mbToBytes } from '@/lib/formatters';
import { useTranslation } from 'react-i18next';
import tw from 'twin.macro';
import GreyRowBox from '@/components/elements/GreyRowBox';
import Spinner from '@/components/elements/Spinner';
import styled from 'styled-components/macro';
import isEqual from 'react-fast-compare';

type Tone = 'success' | 'warning' | 'danger' | 'info' | 'muted';

// Determines if the current value is in an alarm threshold so we can show it in red rather
// than the more faded default style.
const isAlarmState = (current: number, limit: number): boolean => limit > 0 && current / (limit * 1024 * 1024) >= 0.9;

const Icon = memo(
    styled(FontAwesomeIcon)<{ $alarm: boolean }>`
        ${(props) => (props.$alarm ? tw`text-state-danger` : tw`text-neutral-500`)}
    `,
    isEqual
);

const IconDescription = styled.p<{ $alarm: boolean }>`
    ${tw`text-sm ml-2`};
    ${(props) => (props.$alarm ? tw`text-white` : tw`text-neutral-400`)}
`;

const TONES: Record<Tone, any> = {
    success: tw`border-state-success/30 bg-state-success/10 text-state-success`,
    warning: tw`border-state-warning/30 bg-state-warning/10 text-state-warning`,
    danger: tw`border-state-danger/30 bg-state-danger/10 text-state-danger`,
    info: tw`border-cyan-500/30 bg-cyan-500/10 text-cyan-400`,
    muted: tw`border-neutral-600 bg-neutral-800 text-neutral-400`,
};

const StatusPill = ({ tone, children }: { tone: Tone; children: React.ReactNode }) => (
    <span
        css={[
            tw`inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-xs font-medium leading-none`,
            TONES[tone],
        ]}
    >
        <span css={tw`h-1.5 w-1.5 rounded-full bg-current`} />
        {children}
    </span>
);

const StatusIndicatorBox = styled(GreyRowBox)`
    ${tw`grid grid-cols-12 gap-4 relative`};
`;

export default ({ server, className }: { server: Server; className?: string }) => {
    const { t } = useTranslation('strings');
    const [rowRef, isVisible] = useElementVisibility<HTMLDivElement>();
    const [isSuspended, setIsSuspended] = useState(server.status === 'suspended');
    const [stats, setStats] = useState<ServerStats | null>(null);

    useEffect(() => {
        setIsSuspended(stats?.isSuspended || server.status === 'suspended');
    }, [stats?.isSuspended, server.status]);

    useEffect(() => {
        // Don't waste a HTTP request if there is nothing important to show to the user because
        // the server is suspended, or when the row is scrolled out of view. Both stop the shared
        // poll once the last component asking for this server lets go.
        if (!isVisible || isSuspended || server.isNodeUnderMaintenance) return;

        return subscribeToServerResources([server.uuid], (snapshot) => setStats(snapshot[server.uuid] ?? null));
    }, [isVisible, isSuspended, server.uuid, server.isNodeUnderMaintenance]);

    const alarms = { cpu: false, memory: false, disk: false };
    if (stats) {
        alarms.cpu = server.limits.cpu === 0 ? false : stats.cpuUsagePercent >= server.limits.cpu * 0.9;
        alarms.memory = isAlarmState(stats.memoryUsageInBytes, server.limits.memory);
        alarms.disk = server.limits.disk === 0 ? false : isAlarmState(stats.diskUsageInBytes, server.limits.disk);
    }

    const unlimited = t('client.summary.unlimited');
    const diskLimit = server.limits.disk !== 0 ? bytesToString(mbToBytes(server.limits.disk)) : unlimited;
    const memoryLimit = server.limits.memory !== 0 ? bytesToString(mbToBytes(server.limits.memory)) : unlimited;
    const cpuLimit = server.limits.cpu !== 0 ? server.limits.cpu + ' %' : unlimited;

    // The pill replaces the old coloured bar on the edge of the row, so the
    // server state is readable as text and uses the shared state tokens.
    const pill = isSuspended
        ? {
              tone: 'danger' as Tone,
              label: server.status === 'suspended' ? t('client.status.suspended') : t('client.status.connection_error'),
          }
        : server.isNodeUnderMaintenance
        ? { tone: 'warning' as Tone, label: t('client.status.maintenance') }
        : server.isTransferring
        ? { tone: 'info' as Tone, label: t('client.status.transferring') }
        : server.status === 'installing'
        ? { tone: 'warning' as Tone, label: t('client.status.installing') }
        : server.status === 'restoring_backup'
        ? { tone: 'warning' as Tone, label: t('client.status.restoring_backup') }
        : stats
        ? {
              tone: (stats.status === 'running' ? 'success' : stats.status === 'offline' ? 'muted' : 'warning') as Tone,
              label: t(`client.status.${stats.status}`),
          }
        : null;

    return (
        <div ref={rowRef} className={className}>
            <StatusIndicatorBox as={Link} to={`/server/${server.id}`}>
                <div css={tw`flex items-center col-span-12 sm:col-span-5 lg:col-span-6`}>
                    <div
                        css={tw`mr-4 flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-neutral-800 text-neutral-400`}
                    >
                        <FontAwesomeIcon icon={faServer} />
                    </div>
                    <div css={tw`min-w-0`}>
                        <div css={tw`flex flex-wrap items-center gap-2`}>
                            <p css={tw`text-lg break-words`}>{server.name}</p>
                            {pill && <StatusPill tone={pill.tone}>{pill.label}</StatusPill>}
                        </div>
                        {!!server.description && (
                            <p css={tw`text-sm text-neutral-300 break-words line-clamp-2`}>{server.description}</p>
                        )}
                    </div>
                </div>
                <div css={tw`flex-1 ml-4 lg:block lg:col-span-2 hidden`}>
                    <div css={tw`flex justify-center`}>
                        <FontAwesomeIcon icon={faEthernet} css={tw`text-neutral-500`} />
                        <p css={tw`text-sm text-neutral-400 ml-2`}>
                            {server.allocations
                                .filter((alloc) => alloc.isDefault)
                                .map((allocation) => (
                                    <React.Fragment key={allocation.ip + allocation.port.toString()}>
                                        {allocation.alias || ip(allocation.ip)}:{allocation.port}
                                    </React.Fragment>
                                ))}
                        </p>
                    </div>
                </div>
                <div css={tw`hidden col-span-7 lg:col-span-4 sm:flex items-baseline justify-center`}>
                    {stats && !isSuspended && !server.isNodeUnderMaintenance ? (
                        <React.Fragment>
                            <div css={tw`flex-1 ml-4 sm:block hidden`}>
                                <div css={tw`flex justify-center`}>
                                    <Icon icon={faMicrochip} $alarm={alarms.cpu} />
                                    <IconDescription $alarm={alarms.cpu}>
                                        {stats.cpuUsagePercent.toFixed(2)} %
                                    </IconDescription>
                                </div>
                                <p css={tw`text-xs text-neutral-600 text-center mt-1`}>
                                    {t('client.summary.of', { limit: cpuLimit })}
                                </p>
                            </div>
                            <div css={tw`flex-1 ml-4 sm:block hidden`}>
                                <div css={tw`flex justify-center`}>
                                    <Icon icon={faMemory} $alarm={alarms.memory} />
                                    <IconDescription $alarm={alarms.memory}>
                                        {bytesToString(stats.memoryUsageInBytes)}
                                    </IconDescription>
                                </div>
                                <p css={tw`text-xs text-neutral-600 text-center mt-1`}>
                                    {t('client.summary.of', { limit: memoryLimit })}
                                </p>
                            </div>
                            <div css={tw`flex-1 ml-4 sm:block hidden`}>
                                <div css={tw`flex justify-center`}>
                                    <Icon icon={faHdd} $alarm={alarms.disk} />
                                    <IconDescription $alarm={alarms.disk}>
                                        {bytesToString(stats.diskUsageInBytes)}
                                    </IconDescription>
                                </div>
                                <p css={tw`text-xs text-neutral-600 text-center mt-1`}>
                                    {t('client.summary.of', { limit: diskLimit })}
                                </p>
                            </div>
                        </React.Fragment>
                    ) : !pill ? (
                        <Spinner size={'small'} />
                    ) : null}
                </div>
            </StatusIndicatorBox>
        </div>
    );
};
