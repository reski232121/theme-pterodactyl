import React, { useEffect, useRef } from 'react';
import { ServerContext } from '@/state/server';
import { SocketEvent } from '@/components/server/events';
import useWebsocketEvent from '@/plugins/useWebsocketEvent';
import { Line } from 'react-chartjs-2';
import { useChart, useChartTickLabel } from '@/components/server/console/chart';
import { hexToRgba } from '@/lib/helpers';
import { bytesToString } from '@/lib/formatters';
import { CloudDownloadIcon, CloudUploadIcon } from '@heroicons/react/solid';
import { useTheme } from '@/theme';
import ChartBlock from '@/components/server/console/ChartBlock';
import Tooltip from '@/components/elements/tooltip/Tooltip';
import { useTranslation } from 'react-i18next';

export default () => {
    const { t } = useTranslation('strings');
    const { theme } = useTheme();
    const status = ServerContext.useStoreState((state) => state.status.value);
    const limits = ServerContext.useStoreState((state) => state.server.data!.limits);
    const previous = useRef<Record<'tx' | 'rx', number>>({ tx: -1, rx: -1 });

    const cpu = useChartTickLabel('CPU', limits.cpu, '%', 2);
    const memory = useChartTickLabel('Memory', limits.memory, 'MiB');
    const network = useChart('Network', {
        sets: 2,
        options: {
            scales: {
                y: {
                    ticks: {
                        callback(value) {
                            return bytesToString(typeof value === 'string' ? parseInt(value, 10) : value);
                        },
                    },
                },
            },
        },
        callback(opts, index) {
            return {
                ...opts,
                label: !index ? 'Network In' : 'Network Out',
                borderColor: !index ? theme.colors.orange[400] : theme.colors.red[400],
                backgroundColor: hexToRgba(!index ? theme.colors.orange[700] : theme.colors.red[700], 0.5),
            };
        },
    });

    useEffect(() => {
        if (status === 'offline') {
            cpu.clear();
            memory.clear();
            network.clear();
        }
    }, [status]);

    useWebsocketEvent(SocketEvent.STATS, (data: string) => {
        let values: any = {};
        try {
            values = JSON.parse(data);
        } catch (e) {
            return;
        }
        cpu.push(values.cpu_absolute);
        memory.push(Math.floor(values.memory_bytes / 1024 / 1024));
        network.push([
            previous.current.tx < 0 ? 0 : Math.max(0, values.network.tx_bytes - previous.current.tx),
            previous.current.rx < 0 ? 0 : Math.max(0, values.network.rx_bytes - previous.current.rx),
        ]);

        previous.current = { tx: values.network.tx_bytes, rx: values.network.rx_bytes };
    });

    return (
        <>
            <ChartBlock title={t('client.console.cpu_load')}>
                <Line {...cpu.props} />
            </ChartBlock>
            <ChartBlock title={t('client.console.memory')}>
                <Line {...memory.props} />
            </ChartBlock>
            <ChartBlock
                title={t('client.console.network')}
                legend={
                    <>
                        <Tooltip arrow content={t('client.console.inbound')}>
                            <span className={'mr-3 flex items-center text-neutral-300'}>
                                <CloudDownloadIcon className={'mr-1 w-4 h-4 text-orange-400'} />
                                {t('client.console.inbound')}
                            </span>
                        </Tooltip>
                        <Tooltip arrow content={t('client.console.outbound')}>
                            <span className={'flex items-center text-neutral-300'}>
                                <CloudUploadIcon className={'mr-1 w-4 h-4 text-red-400'} />
                                {t('client.console.outbound')}
                            </span>
                        </Tooltip>
                    </>
                }
            >
                <Line {...network.props} />
            </ChartBlock>
        </>
    );
};
