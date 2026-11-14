@extends('layouts.auth')
@section('title', 'Usalama wa akaunti')
@section('content')
@php($user = auth()->user())
<div class="card card-md">
    <div class="card-body">
        <h2 class="h2 mb-3">Uthibitishaji wa hatua mbili (2FA)</h2>

        @if($user->two_factor_confirmed_at)
            <div class="alert alert-success">2FA imewashwa kwenye akaunti yako.</div>
            <button id="btn-disable" class="btn btn-outline-danger w-100">Zima 2FA</button>
        @else
            <p class="text-secondary">Tumia app kama Google Authenticator au Microsoft Authenticator.</p>
            <button id="btn-enable" class="btn btn-primary w-100">Washa 2FA</button>

            <div id="setup" class="d-none mt-4">
                <div id="qr" class="text-center mb-3"></div>
                <label class="form-label">Weka namba ya app ili kuthibitisha</label>
                <input id="code" class="form-control" inputmode="numeric" maxlength="6">
                <div id="err" class="text-danger small mt-1"></div>
                <button id="btn-confirm" class="btn btn-success w-100 mt-3">Thibitisha</button>
                <div id="recovery-box" class="d-none mt-3">
                    <p class="small text-danger">Hifadhi recovery codes hizi mahali salama. Hazitaonyeshwa tena hapa.</p>
                    <pre id="recovery" class="small p-2 border rounded"></pre>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
const token = document.querySelector('meta[name=csrf-token]').content;
const $ = (id) => document.getElementById(id);

async function api(method, url, body) {
    const r = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: body ? JSON.stringify(body) : undefined,
    });
    const data = await r.json().catch(() => null);
    if (!r.ok) throw data || {};
    return data;
}

$('btn-enable')?.addEventListener('click', async () => {
    await api('POST', '/user/two-factor-authentication');
    const qr = await api('GET', '/user/two-factor-qr-code');
    $('qr').innerHTML = qr.svg;
    $('setup').classList.remove('d-none');
    $('btn-enable').classList.add('d-none');
});

$('btn-confirm')?.addEventListener('click', async () => {
    try {
        await api('POST', '/user/confirmed-two-factor-authentication', { code: $('code').value });
        const codes = await api('GET', '/user/two-factor-recovery-codes');
        $('recovery').textContent = codes.join('\n');
        $('recovery-box').classList.remove('d-none');
        $('btn-confirm').textContent = 'Nimehifadhi, maliza';
        $('btn-confirm').onclick = () => location.reload();
    } catch (e) {
        $('err').textContent = e.errors?.code?.[0] ?? 'Namba si sahihi.';
    }
});

$('btn-disable')?.addEventListener('click', async () => {
    await api('DELETE', '/user/two-factor-authentication');
    location.reload();
});
</script>
@endsection