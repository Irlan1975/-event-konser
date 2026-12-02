import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('qrScanner', () => ({
        scanner: null,
        active: false,
        message: 'Arahkan kamera ke QR code tiket.',

        get cameraAvailable() {
            return Boolean(window.isSecureContext && navigator.mediaDevices?.getUserMedia);
        },

        async ensureScanner() {
            if (!this.scanner) {
                const { Html5Qrcode } = await import('html5-qrcode');
                this.scanner = new Html5Qrcode('qr-reader');
            }

            return this.scanner;
        },

        async start() {
            if (this.active) {
                return;
            }

            if (!this.cameraAvailable) {
                this.message = 'Kamera tidak tersedia di browser ini. Buka lewat HTTPS di HP dan izinkan akses kamera, atau unggah gambar QR.';
                return;
            }

            this.message = 'Menyiapkan kamera...';

            try {
                const scanner = await this.ensureScanner();
                await scanner.start(
                    { facingMode: { ideal: 'environment' } },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    (decodedText) => this.submit(decodedText),
                    () => {},
                );
                this.active = true;
                this.message = 'Kamera aktif. Dekatkan QR tiket.';
            } catch (error) {
                this.resetScanner();
                this.message = this.cameraErrorMessage(error);
                console.error('QR scanner error:', error);
            }
        },

        async stop() {
            if (!this.scanner) {
                return;
            }

            try {
                if (this.active) {
                    await this.scanner.stop();
                }
                this.scanner.clear();
            } catch (error) {
                console.error('QR scanner stop error:', error);
            }

            this.active = false;
            this.message = 'Kamera dimatikan.';
        },

        async scanFile(event) {
            const input = event.target;
            const file = input.files?.[0];
            if (!file) {
                return;
            }

            this.message = 'Membaca QR dari gambar...';

            try {
                const scanner = await this.ensureScanner();
                const { decodedText } = await scanner.scanFile(file, true);
                input.value = '';
                this.submit(decodedText);
            } catch (error) {
                input.value = '';
                this.message = 'QR tidak terbaca dari gambar. Coba gambar lain atau input kode tiket manual.';
                console.error('QR file scan error:', error);
            }
        },

        resetScanner() {
            if (!this.scanner) {
                return;
            }

            try {
                this.scanner.clear();
            } catch (error) {
                console.error('QR scanner reset error:', error);
            }

            this.scanner = null;
            this.active = false;
        },

        cameraErrorMessage(error) {
            const detail = typeof error === 'string' ? error : (error?.message ?? String(error));
            const name = typeof error === 'string' ? '' : (error?.name ?? '');
            const reason = `${name} ${detail}`;

            if (/NotAllowedError|Permission denied|PermissionDenied/i.test(reason)) {
                return 'Izin kamera ditolak. Aktifkan izin kamera untuk situs ini, lalu coba lagi.';
            }
            if (/NotFoundError|DevicesNotFoundError|Requested device not found/i.test(reason)) {
                return 'Kamera tidak ditemukan di perangkat ini. Gunakan input kode tiket manual.';
            }
            if (!window.isSecureContext) {
                return 'Kamera hanya tersedia lewat HTTPS atau localhost. Buka halaman ini dengan HTTPS, atau unggah gambar QR.';
            }

            return 'Kamera tidak dapat diakses: ' + detail;
        },

        submit(code) {
            this.stop();
            this.$refs.form.code.value = code;
            this.$refs.form.submit();
        },
    }));
});

Alpine.start();
