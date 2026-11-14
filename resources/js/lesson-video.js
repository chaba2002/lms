import * as tus from 'tus-js-client';

const root = document.getElementById('video-uploader');

if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const fileInput = root.querySelector('#video-file');
    const startBtn = root.querySelector('#video-start');
    const progress = root.querySelector('.progress');
    const bar = root.querySelector('.progress-bar');
    const msg = root.querySelector('#video-msg');
    const statusEl = document.getElementById('video-status');

    const labels = { uploading: 'Inapakiwa', processing: 'Inachakatwa', ready: 'Tayari', failed: 'Imeshindwa' };
    let uploading = false;
    let timer = null;

    window.addEventListener('beforeunload', (e) => {
        if (uploading) { e.preventDefault(); e.returnValue = ''; }
    });

    const reset = () => { uploading = false; startBtn.disabled = false; fileInput.disabled = false; };

    async function poll() {
        clearTimeout(timer);
        try {
            const r = await fetch(root.dataset.statusUrl, { headers: { Accept: 'application/json' } });
            const d = await r.json();
            const text = labels[d.status] ?? d.status;

            msg.textContent = 'Hali ya video: ' + text;
            if (statusEl) statusEl.textContent = text;

            if (d.status === 'ready') {
                msg.textContent = 'Video iko tayari.';
                setTimeout(() => location.reload(), 1200);
                return;
            }
            if (d.status === 'failed') {
                msg.textContent = 'Video imeshindwa kuchakatwa. Jaribu kuipakia tena.';
                return;
            }
        } catch (e) { /* jaribu tena */ }

        timer = setTimeout(poll, 5000);
    }

    if (root.dataset.poll === '1') poll();

    startBtn.addEventListener('click', async () => {
        const file = fileInput.files[0];

        if (!file) { msg.textContent = 'Chagua faili la video kwanza.'; return; }
        if (!file.type.startsWith('video/')) { msg.textContent = 'Faili ulilochagua si video.'; return; }

        startBtn.disabled = true;
        fileInput.disabled = true;
        msg.textContent = 'Inaandaa upakiaji...';

        let cfg;
        try {
            const r = await fetch(root.dataset.prepareUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({ filename: file.name }),
            });
            const body = await r.json().catch(() => ({}));
            if (!r.ok) throw new Error(body.message || 'Imeshindwa kuanza upakiaji.');
            cfg = body;
        } catch (e) {
            msg.textContent = e.message;
            reset();
            return;
        }

        uploading = true;
        progress.classList.remove('d-none');

        const upload = new tus.Upload(file, {
            endpoint: cfg.endpoint,
            retryDelays: [0, 3000, 5000, 10000, 20000, 60000], // mtandao ukikatika, jaribu tena
            headers: cfg.headers,
            metadata: { filetype: file.type, title: file.name },
            onError: () => {
                msg.textContent = 'Upakiaji umekatika. Bonyeza "Anza kupakia" ujaribu tena.';
                reset();
            },
            onProgress: (sent, total) => {
                const pct = Math.round((sent / total) * 100);
                bar.style.width = pct + '%';
                bar.textContent = pct + '%';
                msg.textContent = 'Inapakiwa...';
            },
            onSuccess: () => {
                uploading = false;
                msg.textContent = 'Imepakiwa. Inachakatwa...';
                poll();
            },
        });

        upload.start();
    });
}