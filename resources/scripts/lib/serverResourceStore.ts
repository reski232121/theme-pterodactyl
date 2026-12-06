import getServerResourceUsage, { ServerStats } from '@/api/server/getServerResourceUsage';

/**
 * How often a subscribed server is polled, in milliseconds.
 */
export const RESOURCE_POLL_INTERVAL = 30000;

type Snapshot = Record<string, ServerStats>;

interface Subscriber {
    uuids: string[];
    notify: (snapshot: Snapshot) => void;
    /**
     * Dynamic subscribers follow whatever is being polled right now (the rows
     * visible on screen) and never keep a server alive themselves.
     */
    dynamic?: boolean;
}

interface Entry {
    stats: ServerStats | null;
    timer: number | null;
    inFlight: boolean;
}

const entries = new Map<string, Entry>();
const subscribers = new Set<Subscriber>();

const entryFor = (uuid: string): Entry => {
    let entry = entries.get(uuid);

    if (!entry) {
        entry = { stats: null, timer: null, inFlight: false };
        entries.set(uuid, entry);
    }

    return entry;
};

const snapshotFor = (uuids: string[]): Snapshot => {
    const snapshot: Snapshot = {};

    uuids.forEach((uuid) => {
        const stats = entries.get(uuid)?.stats;

        if (stats) snapshot[uuid] = stats;
    });

    return snapshot;
};

const activeUuids = (): string[] => {
    const uuids: string[] = [];

    entries.forEach((entry, uuid) => {
        if (entry.timer !== null) uuids.push(uuid);
    });

    return uuids;
};

const notifySubscribers = (uuid: string) => {
    const active = activeUuids();

    subscribers.forEach((subscriber) => {
        if (subscriber.dynamic) {
            subscriber.notify(snapshotFor(active));
            return;
        }

        if (!subscriber.uuids.includes(uuid)) return;

        subscriber.notify(snapshotFor(subscriber.uuids));
    });
};

const refresh = (uuid: string) => {
    const entry = entryFor(uuid);

    // A slow request must not stack up behind the interval.
    if (entry.inFlight) return;

    entry.inFlight = true;

    getServerResourceUsage(uuid)
        .then((stats) => {
            entry.stats = stats;
        })
        .catch((error) => console.error(error))
        .finally(() => {
            entry.inFlight = false;
            notifySubscribers(uuid);
        });
};

const isUsed = (uuid: string) =>
    Array.from(subscribers).some((subscriber) => !subscriber.dynamic && subscriber.uuids.includes(uuid));

const refreshLater = (uuid: string) => {
    if (!isUsed(uuid)) return;

    refresh(uuid);
};

/**
 * Starts polling a server unless another subscriber already started it. The
 * first fetch happens immediately so the caller never waits a full interval.
 */
const acquire = (uuid: string) => {
    const entry = entryFor(uuid);

    if (entry.timer !== null) return;

    refresh(uuid);
    entry.timer = window.setInterval(() => refreshLater(uuid), RESOURCE_POLL_INTERVAL);

    notifySubscribers(uuid);
};

/**
 * Stops polling only when the last subscriber for this server goes away, so a
 * row and the dashboard summary share one timer and one request per interval.
 */
const release = (uuid: string) => {
    if (isUsed(uuid)) return;

    const entry = entries.get(uuid);
    if (!entry || entry.timer === null) return;

    window.clearInterval(entry.timer);
    entry.timer = null;

    notifySubscribers(uuid);
};

/**
 * Subscribe to the resource stats of one or more servers. The returned snapshot
 * contains the values already fetched by any other component, and the listener
 * fires again whenever one of these servers is refreshed.
 *
 * @returns a function that unsubscribes and stops polling once nobody is left.
 */
export const subscribeToServerResources = (uuids: string[], notify: (snapshot: Snapshot) => void): (() => void) => {
    const unique = Array.from(new Set(uuids.filter(Boolean)));
    const subscriber: Subscriber = { uuids: unique, notify };

    subscribers.add(subscriber);
    unique.forEach(acquire);
    notify(snapshotFor(unique));

    return () => {
        subscribers.delete(subscriber);
        unique.forEach(release);
    };
};

/**
 * Follow the servers that are currently being polled, which on the dashboard is
 * the set of rows visible on screen. This never starts a request by itself, so
 * the summary costs nothing extra and shrinks when rows scroll out of view.
 */
export const subscribeToActiveServerResources = (notify: (snapshot: Snapshot) => void): (() => void) => {
    const subscriber: Subscriber = { uuids: [], notify, dynamic: true };

    subscribers.add(subscriber);
    notify(snapshotFor(activeUuids()));

    return () => {
        subscribers.delete(subscriber);
    };
};

export default subscribeToServerResources;
