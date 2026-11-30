const root = document.getElementById('payment-status');

if (root && root.dataset.state === 'pending') {
    const started = Date.now();

    const tick = async () => {
        try {
            const r = await fetch(root.dataset.pollUrl, { headers: { Accept: 'application/json' } });
            const d = await r.json();

            if (d.state !== 'pending') {
                location.reload(); // hali imebadilika: onyesha matokeo
                return;
            }
        } catch (e) { /* jaribu tena */ }

        if (Date.now() - started > 180000) {
            document.getElementById('payment-wait-note')?.classList.remove('d-none');
            return;
        }

        setTimeout(tick, 4000);
    };

    setTimeout(tick, 4000);
}