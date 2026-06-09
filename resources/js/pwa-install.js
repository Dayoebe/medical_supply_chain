if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

window.luminaryInstallApp = function luminaryInstallApp() {
    return {
        deferredInstallPrompt: null,
        installAvailable: false,
        installedApp: false,
        installMessage: 'Install app',

        initInstallApp() {
            this.installedApp = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            window.addEventListener('beforeinstallprompt', (event) => {
                event.preventDefault();
                this.deferredInstallPrompt = event;
                this.installAvailable = true;
                this.installMessage = 'Install app';
            });

            window.addEventListener('appinstalled', () => {
                this.installedApp = true;
                this.installAvailable = false;
                this.deferredInstallPrompt = null;
                this.installMessage = 'Installed';
            });
        },

        async installApp() {
            if (this.installedApp) {
                this.installMessage = 'Already installed';

                return;
            }

            if (!this.deferredInstallPrompt) {
                this.installMessage = 'Use your browser menu to install or add to home screen.';

                return;
            }

            this.deferredInstallPrompt.prompt();
            await this.deferredInstallPrompt.userChoice;
            this.deferredInstallPrompt = null;
            this.installAvailable = false;
        },
    };
};
