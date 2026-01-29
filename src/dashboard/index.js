import { __ } from '@wordpress/i18n';
import { createRoot } from 'react-dom/client';
import Dashboard from './Dashboard';

window.addEventListener('load', () => {
    const domNode = document.querySelector('.test-plugin-wrap');
    const root = createRoot(domNode);
    root.render(
        <Dashboard />
    );
});