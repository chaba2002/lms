@extends('layouts.public')
@section('title', 'Sera ya faragha')

@section('content')
<div class="container-xl py-4" style="max-width: 52rem">
    <h1 class="mb-1">Sera ya faragha</h1>
    <p class="text-secondary">Yamesasishwa: {{ date('d/m/Y') }}</p>

    <h2 class="h3 mt-4">1. Taarifa tunazokusanya</h2>
    <p>Jina, namba ya simu, barua pepe (hiari), nenosiri (linahifadhiwa kwa njia iliyosimbwa), Mafunzo uliyojiunga nayo, maendeleo yako ya masomo, taarifa za malipo (kupitia mtoa huduma wa malipo) na ujumbe unaotutumia.</p>

    <h2 class="h3 mt-4">2. Tunazitumiaje</h2>
    <p>Kukupa huduma, kuthibitisha namba yako ya simu, kuchakata malipo, kukuonyesha maendeleo yako, kukujibu, na kulinda mfumo dhidi ya matumizi mabaya.</p>

    <h2 class="h3 mt-4">3. Tunashirikisha nani</h2>
    <p>Tunashirikisha taarifa muhimu tu na watoa huduma wanaotuwezesha kuendesha jukwaa: wa kuhifadhi na kucheza video, wa kupokea malipo, na wa kutuma SMS. Hatuuzi taarifa zako.</p>

    <h2 class="h3 mt-4">4. Muda wa kuhifadhi</h2>
    <p>Tunahifadhi taarifa zako kwa muda unaohitajika kutoa huduma na kutimiza wajibu wa kisheria. {{-- BADILISHA: taja vipindi mahususi. --}}</p>

    <h2 class="h3 mt-4">5. Haki zako</h2>
    <p>Unaweza kuomba kuona, kusahihisha au kufuta taarifa zako. Wasiliana nasi kupitia ukurasa wa <a href="{{ route('contact.show') }}">mawasiliano</a>.</p>

    <h2 class="h3 mt-4">6. Usalama</h2>
    <p>Tunatumia hatua za kiufundi kulinda taarifa zako, ikiwemo uthibitishaji wa simu na ufikiaji wenye vikwazo kwa wafanyakazi.</p>
</div>
@endsection