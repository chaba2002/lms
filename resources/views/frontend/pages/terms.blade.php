@extends('layouts.public')
@section('title', 'Masharti ya matumizi')

@section('content')
<div class="container-xl py-4" style="max-width: 52rem">
    <h1 class="mb-1">Masharti ya matumizi</h1>
    <p class="text-secondary">Yamesasishwa: {{ date('d/m/Y') }}</p>

    <h2 class="h3 mt-4">1. Kukubali masharti</h2>
    <p>Kwa kutumia {{ config('app.name') }} au kufungua akaunti, unakubali masharti haya.</p>

    <h2 class="h3 mt-4">2. Akaunti</h2>
    <p>Unawajibika kutunza nenosiri lako na kutoa taarifa sahihi. Akaunti ni ya mtu mmoja; hairuhusiwi kuishirikisha wengine.</p>

    <h2 class="h3 mt-4">3. Malipo na ufikiaji wa Mafunzo</h2>
    <p>Ukilipia mafunzo unapata ufikiaji kwa muda ulioonyeshwa kwenye ukurasa wa mafunzo. {{-- BADILISHA: eleza sera ya kurudisha pesa (refund) kwa uwazi. --}}</p>

    <h2 class="h3 mt-4">4. Haki miliki ya maudhui</h2>
    <p>Video, maandishi, nyaraka na maudhui mengine ni mali ya {{ config('app.name') }} au walimu wake. Ni kwa matumizi yako binafsi pekee. Hairuhusiwi kunakili, kusambaza, kuuza au kuchapisha tena bila ruhusa ya maandishi.</p>

    <h2 class="h3 mt-4">5. Matumizi yasiyoruhusiwa</h2>
    <p>Hairuhusiwi kujaribu kukwepa ulinzi wa mfumo, kupakua video kinyume cha utaratibu, kushiriki akaunti, au kutumia jukwaa kwa shughuli haramu. Tunaweza kusimamisha akaunti inayokiuka masharti.</p>

    <h2 class="h3 mt-4">6. Mabadiliko</h2>
    <p>Tunaweza kubadilisha masharti haya. Mabadiliko yataonekana kwenye ukurasa huu.</p>

    <h2 class="h3 mt-4">7. Mawasiliano</h2>
    <p>Maswali kuhusu masharti haya: <a href="{{ route('contact.show') }}">tuandikie hapa</a>.</p>
</div>
@endsection