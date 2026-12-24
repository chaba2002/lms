<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #1f2937; }
        .frame { margin: 28px; border: 6px double #2f6f4f; padding: 36px 50px; height: 580px; text-align: center; }
        .org { font-size: 16px; letter-spacing: 2px; text-transform: uppercase; color: #6b7280; }
        h1 { font-size: 34px; letter-spacing: 4px; margin: 14px 0 6px; color: #2f6f4f; }
        .name { font-size: 36px; margin: 14px 0; border-bottom: 1px solid #9ca3af; display: inline-block; padding: 0 30px 6px; }
        .course { font-size: 26px; font-weight: bold; margin: 10px 0 18px; }
        .muted { color: #6b7280; font-size: 13px; }
        .sign { margin-top: 26px; font-size: 14px; }
        .meta { margin-top: 22px; font-size: 11px; color: #6b7280; }
    </style>
</head>
<body>
<div class="frame">
    <div class="org">{{ config('app.name') }}</div>
    <h1>CHETI CHA KUMALIZA</h1>
    <p class="muted">Tunathibitisha kwamba</p>
    <div class="name">{{ $certificate->student_name }}</div>
    <p class="muted">amekamilisha kwa mafanikio Mafunzo ya</p>
    <div class="course">{{ $certificate->course_title }}</div>
    <p>Imetolewa tarehe {{ $certificate->issued_at->format('d/m/Y') }}</p>

    @if(config('lms.certificate.signatory_name'))
        <div class="sign">
            ______________________<br>
            <strong>{{ config('lms.certificate.signatory_name') }}</strong><br>
            {{ config('lms.certificate.signatory_title') }}
        </div>
    @endif

    <div class="meta">
        Namba ya cheti: <strong>{{ $certificate->certificate_number }}</strong><br>
        Hakiki uhalali wake: {{ route('certificates.verify.show', $certificate->certificate_number) }}
    </div>
</div>
</body>
</html>