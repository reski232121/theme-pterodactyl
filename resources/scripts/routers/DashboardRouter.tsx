import React from 'react';
import { NavLink, Route, Switch } from 'react-router-dom';
import NavigationBar from '@/components/NavigationBar';
import DashboardContainer from '@/components/dashboard/DashboardContainer';
import { NotFound } from '@/components/elements/ScreenBlock';
import TransitionRouter from '@/TransitionRouter';
import { useLocation } from 'react-router';
import Spinner from '@/components/elements/Spinner';
import routes from '@/routers/routes';
import Sidebar from '@/components/Sidebar';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { IconProp } from '@fortawesome/fontawesome-svg-core';
import { useTranslation } from 'react-i18next';
import { navigationLabelKey } from '@/lib/navigationLabels';

export default () => {
    const location = useLocation();
    const { t } = useTranslation('strings');

    return (
        <>
            <NavigationBar />
            {location.pathname.startsWith('/account') && (
                <Sidebar>
                    {routes.account
                        .filter((route) => !!route.name)
                        .map(({ path, name, exact = false, iconProp }) => {
                            const key = navigationLabelKey(name);

                            return (
                                <NavLink key={path} to={`/account/${path}`.replace('//', '/')} exact={exact}>
                                    <div className='icon'>
                                        <FontAwesomeIcon icon={iconProp as IconProp} />
                                    </div>
                                    {key ? t(`client.nav.${key}`) : name}
                                </NavLink>
                            );
                        })}
                </Sidebar>
            )}

            <TransitionRouter>
                <React.Suspense fallback={<Spinner centered />}>
                    <Switch location={location}>
                        <Route path={'/'} exact>
                            <DashboardContainer />
                        </Route>
                        {routes.account.map(({ path, component: Component }) => (
                            <Route key={path} path={`/account/${path}`.replace('//', '/')} exact>
                                <Component />
                            </Route>
                        ))}
                        <Route path={'*'}>
                            <NotFound />
                        </Route>
                    </Switch>
                </React.Suspense>
            </TransitionRouter>
        </>
    );
};
