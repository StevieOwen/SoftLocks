document.addEventListener('DOMContentLoaded', () => {
    const banner = document.getElementById('staff-pwa-install');
    const installButton = document.getElementById('staff-pwa-install-button');
    const closeButton = document.getElementById('staff-pwa-close');
    const message = document.getElementById('staff-pwa-message');

    if (!banner || !installButton || !closeButton || !message) {
        return;
    }

    let deferredPrompt = null;

    // Register the shared SoftLocks service worker.
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js', {
            scope: '/'
        }).catch(error => {
            console.error('Staff service worker registration failed:', error);
        });
    }

    // Check whether the application is already installed.
    const isStandalone =
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true;

    if (isStandalone) {
        return;
    }

    // Chrome and other supported browsers.
    window.addEventListener('beforeinstallprompt', event => {
        event.preventDefault();

        deferredPrompt = event;

        banner.hidden = false;
        installButton.hidden = false;

        message.textContent =
            'Install the staff application for quick access.';
    });

    installButton.addEventListener('click', async () => {
        if (!deferredPrompt) {
            return;
        }

        deferredPrompt.prompt();

        const result = await deferredPrompt.userChoice;

        if (result.outcome === 'accepted') {
            console.log('SoftLocks Staff installation accepted.');
        }

        deferredPrompt = null;
        banner.hidden = true;
    });

    // iPhone and iPad installation instructions.
    const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);

    if (isIOS) {
        banner.hidden = false;
        installButton.hidden = true;

        message.textContent =
            'In Safari, tap Share, then select "Add to Home Screen".';
    }

    closeButton.addEventListener('click', () => {
        banner.hidden = true;
    });

    window.addEventListener('appinstalled', () => {
        banner.hidden = true;
        deferredPrompt = null;
    });
});