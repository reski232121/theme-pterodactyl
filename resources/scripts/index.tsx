import React from 'react';
import ReactDOM from 'react-dom';
import App from '@/components/App';
import { setConfig } from 'react-hot-loader';
import i18n from './i18n';

// Enable language support and wait for the initial locale bundle (including the
// 'strings' namespace) to load before rendering, so translation keys never
// flash as raw text on the first paint.
i18n.init().then(() => {
    // Prevents page reloads while making component changes which
    // also avoids triggering constant loading indicators all over
    // the place in development.
    //
    // @see https://github.com/gaearon/react-hot-loader#hook-support
    setConfig({ reloadHooks: false });

    ReactDOM.render(<App />, document.getElementById('app'));
});
