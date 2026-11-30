const root = document.getElementById('lesson-root');

if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const { positionUrl, completeUrl, lessonId } = root.dataset;

    const btn = document.getElementById('btn-complete');
    const bar = document.getElementById('course-progress-bar');
    const label = document.getElementById('course-progress-label');
    const msg = document.getElementById('lesson-msg');

    let completed = root.dataset.completed === '1';
    let needsReload = false;

    const request = async (url, method, body) => {
        const r = await fetch(url, {
            method,
            keepalive: true,
            headers: {
                'X-CSRF-TOKEN': csrf,
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: body ? JSON.stringify(body) : undefined,
        });
        const data = await r.json().catch(() => ({}));
        if (!r.ok) throw new Error(data.message || 'Imeshindwa. Jaribu tena.');
        return data;
    };

    const render = () => {
        btn.classList.toggle('btn-success', !completed);
        btn.classList.toggle('btn-outline-secondary', completed);
        btn.innerHTML = completed
            ? '<i class="ti ti-check me-1"></i> Umemaliza (bonyeza kubatilisha)'
            : '<i class="ti ti-check me-1"></i> Nimemaliza somo hili';

        const icon = document.querySelector(`[data-lesson-item="${lessonId}"] [data-lesson-icon]`);
        if (icon) icon.className = completed ? 'ti ti-circle-check text-success' : icon.dataset.defaultIcon;
    };

    const applySummary = (s) => {
        bar.style.width = s.percent + '%';
        label.textContent = s.percent + '%';
    };

    async function setCompleted(value, { reload = true } = {}) {
        msg.textContent = '';
        try {
            const summary = await request(completeUrl, value ? 'POST' : 'DELETE');
            completed = value;
            applySummary(summary);
            render();

            if (reload) {
                window.location.reload(); // fungua/funga masomo na mtihani kulingana na hali mpya
            } else {
                needsReload = true;
            }
        } catch (e) {
            msg.textContent = e.message;
        }
    }

    btn.addEventListener('click', () => setCompleted(!completed));
    render();

    // ---- Video ya Bunny: kuhifadhi nafasi, kuendelea pale ulipoishia, kukamilisha kiotomatiki ----
    const frame = document.getElementById('bunny-player');

    if (frame) {
        if (!window.playerjs) {
            msg.textContent = 'Kifuatiliaji cha video hakikupakia. Onyesha upya ukurasa.';
        } else {
            const player = new window.playerjs.Player(frame);
            const start = parseInt(root.dataset.start || '0', 10);
            let duration = 0;
            let lastSent = 0;
            let autoTried = completed;

            const send = (seconds) =>
                request(positionUrl, 'POST', { position: Math.floor(seconds) }).catch(() => {});

            player.on('ready', () => {
                if (start > 5) player.setCurrentTime(start);
            });

            player.on('timeupdate', ({ seconds, duration: d }) => {
                if (d) duration = d;

                const now = Date.now();
                if (now - lastSent > 15000) {
                    lastSent = now;
                    send(seconds);
                }

                if (!autoTried && duration && seconds / duration >= 0.9) {
                    autoTried = true;
                    send(seconds).then(() => setCompleted(true, { reload: false }));
                }
            });

            player.on('pause', () => player.getCurrentTime((s) => send(s)));

            player.on('ended', () => {
                send(duration).then(() => {
                    if (!completed) setCompleted(true);               // inapakia upya yenyewe
                    else if (needsReload) window.location.reload();   // ilikamilika kiotomatiki mapema
                });
            });
        }
    }
}