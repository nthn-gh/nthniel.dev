import { plugin as formKitPlugin } from '@formkit/vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import formKitConfig from '@/formkit.config';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    // Pick the layout for each page
    layout: (name) => {
        // The public portfolio has its own design, no layout
        if (name === 'Portfolio') {
            return null;
        }

        // Login, register, etc.
        if (name.startsWith('auth/')) {
            return AuthLayout;
        }

        // Settings pages get the sidebar + the settings menu
        if (name.startsWith('settings/')) {
            return [AppLayout, SettingsLayout];
        }

        // Everything else (Dashboard, Manage Projects, Inbox) gets the sidebar
        return AppLayout;
    },
    withApp: (app) => {
        // FormKit powers the project form and the contact form
        app.use(formKitPlugin, formKitConfig);

        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
