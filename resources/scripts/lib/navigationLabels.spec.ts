import { navigationLabelKey } from '@/lib/navigationLabels';

/**
 * Every named route declared in `routers/routes.ts`. The list is duplicated
 * here on purpose: importing the router module pulls in the whole component
 * tree, which the test runner cannot transform.
 */
const NAMED_ROUTES = [
    'Account',
    'API Credentials',
    'SSH Keys',
    'Activity',
    'Console',
    'Files',
    'Databases',
    'Schedules',
    'Users',
    'Backups',
    'Network',
    'Startup',
    'Settings',
];

describe('@/lib/navigationLabels.ts', () => {
    it('translates every named route in the account and server sidebars', () => {
        NAMED_ROUTES.forEach((name) => {
            expect(navigationLabelKey(name)).toEqual(expect.any(String));
        });
    });

    it('returns null for unnamed or unknown routes', () => {
        expect(navigationLabelKey(undefined)).toBeNull();
        expect(navigationLabelKey('File Edit')).toBeNull();
    });
});
