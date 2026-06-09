import { BrowserQRCodeReader } from '@zxing/browser';

const uuidPattern = /[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}/i;

function extractUuid(value) {
    const text = String(value || '').trim();
    const match = text.match(uuidPattern);

    return match ? match[0] : text;
}

window.luminaryQrScanner = function luminaryQrScanner(livewire) {
    return {
        scanner: null,
        controls: null,
        scanning: false,
        scanError: '',
        scanMessage: 'Camera scanner ready.',

        async startScanner() {
            if (this.scanning) {
                return;
            }

            if (!navigator.mediaDevices?.getUserMedia) {
                this.scanError = 'Camera scanning is not supported on this browser.';

                return;
            }

            this.scanError = '';
            this.scanMessage = 'Starting camera...';
            this.scanner = this.scanner || new BrowserQRCodeReader();

            try {
                this.controls = await this.scanner.decodeFromVideoDevice(
                    undefined,
                    this.$refs.qrVideo,
                    async (result, error, controls) => {
                        if (!result) {
                            return;
                        }

                        const uuid = extractUuid(result.getText());

                        this.scanMessage = 'QR code detected. Verifying...';
                        controls.stop();
                        this.scanning = false;

                        await livewire.set('uuid', uuid);
                        await livewire.verify();
                    },
                );

                this.scanning = true;
                this.scanMessage = 'Point the camera at the medicine QR code.';
            } catch (error) {
                this.scanning = false;
                this.scanError = 'Camera access failed. Allow camera permission or enter the UUID manually.';
            }
        },

        stopScanner() {
            this.controls?.stop();
            this.controls = null;
            this.scanning = false;
            this.scanMessage = 'Camera scanner stopped.';
        },
    };
};
