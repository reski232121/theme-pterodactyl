/**
 * Maps the navigation names declared in `routers/routes.ts` to translation keys
 * under the `client.nav` group of the `strings` namespace. Routes keep their
 * stable English name as the key, and the label is translated at render time.
 */
const LABELS: Record<string, string> = {
    Account: 'account',
    'API Credentials': 'api_credentials',
    'SSH Keys': 'ssh_keys',
    Activity: 'activity',
    Console: 'console',
    Files: 'files',
    Databases: 'databases',
    Schedules: 'schedules',
    Users: 'users',
    Backups: 'backups',
    Network: 'network',
    Startup: 'startup',
    Settings: 'settings',
    Admin: 'admin',
};

export const navigationLabelKey = (name?: string): string | null => (name && LABELS[name]) || null;

export default navigationLabelKey;
