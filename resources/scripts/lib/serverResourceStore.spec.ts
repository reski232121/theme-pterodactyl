import getServerResourceUsage from '@/api/server/getServerResourceUsage';
import { subscribeToActiveServerResources, subscribeToServerResources } from '@/lib/serverResourceStore';

jest.mock('@/api/server/getServerResourceUsage', () => ({
    __esModule: true,
    default: jest.fn(),
}));

const mocked = getServerResourceUsage as jest.MockedFunction<typeof getServerResourceUsage>;

const stats = (cpu: number) => ({
    status: 'running' as const,
    isSuspended: false,
    memoryUsageInBytes: 1024,
    cpuUsagePercent: cpu,
    diskUsageInBytes: 2048,
    networkRxInBytes: 0,
    networkTxInBytes: 0,
    uptime: 60,
});

// The store resolves the request, then notifies in the promise's finally block.
const flush = async () => {
    await Promise.resolve();
    await Promise.resolve();
    await Promise.resolve();
};

describe('@/lib/serverResourceStore.ts', () => {
    let setIntervalSpy: jest.SpyInstance;
    let clearIntervalSpy: jest.SpyInstance;

    beforeEach(() => {
        // The test environment is Node, while the store uses window.setInterval
        // (it only runs in the browser), so point window at the test global.
        (globalThis as any).window = globalThis;

        mocked.mockReset();
        mocked.mockResolvedValue(stats(10));
        setIntervalSpy = jest.spyOn(globalThis, 'setInterval');
        clearIntervalSpy = jest.spyOn(globalThis, 'clearInterval');
    });

    afterEach(() => {
        setIntervalSpy.mockRestore();
        clearIntervalSpy.mockRestore();
        delete (globalThis as any).window;
    });

    it('fetches a server once no matter how many components subscribe', async () => {
        const first = jest.fn();
        const second = jest.fn();
        const unsubscribeFirst = subscribeToServerResources(['dedupe-1'], first);
        const unsubscribeSecond = subscribeToServerResources(['dedupe-1'], second);

        expect(mocked).toHaveBeenCalledTimes(1);
        expect(setIntervalSpy).toHaveBeenCalledTimes(1);

        await flush();

        expect(first).toHaveBeenCalled();
        expect(second).toHaveBeenCalled();

        unsubscribeFirst();
        unsubscribeSecond();
    });

    it('keeps polling while another subscriber remains and stops on the last one', () => {
        const unsubscribeFirst = subscribeToServerResources(['timer-1'], jest.fn());
        const unsubscribeSecond = subscribeToServerResources(['timer-1'], jest.fn());

        unsubscribeFirst();
        expect(clearIntervalSpy).not.toHaveBeenCalled();

        unsubscribeSecond();
        expect(clearIntervalSpy).toHaveBeenCalledTimes(1);
    });

    it('follows only the servers that are currently polled', async () => {
        const summary = jest.fn();
        const unsubscribeSummary = subscribeToActiveServerResources(summary);

        expect(mocked).not.toHaveBeenCalled();
        expect(summary).toHaveBeenLastCalledWith({});

        const unsubscribeRow = subscribeToServerResources(['visible-1'], jest.fn());
        await flush();

        expect(mocked).toHaveBeenCalledTimes(1);
        expect(summary).toHaveBeenLastCalledWith(
            expect.objectContaining({ 'visible-1': expect.objectContaining({ cpuUsagePercent: 10 }) })
        );

        unsubscribeRow();

        // Once the row leaves the viewport the summary stops reporting it, and no
        // request is started on the summary's behalf.
        expect(summary).toHaveBeenLastCalledWith({});
        expect(mocked).toHaveBeenCalledTimes(1);

        unsubscribeSummary();
    });

    it('serves cached stats to a late subscriber without another request', async () => {
        const unsubscribe = subscribeToServerResources(['cache-1'], jest.fn());
        await flush();

        const late = jest.fn();
        const unsubscribeLate = subscribeToServerResources(['cache-1'], late);

        expect(mocked).toHaveBeenCalledTimes(1);
        expect(late).toHaveBeenCalledWith(
            expect.objectContaining({ 'cache-1': expect.objectContaining({ cpuUsagePercent: 10 }) })
        );

        unsubscribe();
        unsubscribeLate();
    });
});
