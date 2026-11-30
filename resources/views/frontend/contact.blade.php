@extends('layouts.public')
@section('title', 'Wasiliana nasi')
@section('meta_description', 'Tuandikie ujumbe, tutakujibu hivi karibuni.')

@section('content')
<div class="container-xl py-4">
    <h1 class="mb-1">Wasiliana nasi</h1>
    <p class="text-secondary mb-4">Una swali au maoni? Tuandikie, tutakujibu haraka iwezekanavyo.</p>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('contact.store') }}" class="card" novalidate>
                @csrf

                {{-- Honeypot: binadamu haoni sehemu hii --}}
                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                    <label>Acha tupu
                        <input type="text" name="contact_extra" tabindex="-1" autocomplete="off">
                    </label>
                </div>

                <div class="card-body">
                    <x-form-input name="name" label="Jina lako" :required="true" />
                    <div class="row">
                        <div class="col-md-6"><x-form-input name="phone" type="tel" label="Namba ya simu" placeholder="0712 345 678" /></div>
                        <div class="col-md-6"><x-form-input name="email" type="email" label="Barua pepe" /></div>
                    </div>
                    <x-form-input name="subject" label="Kichwa cha ujumbe (hiari)" />
                    <x-form-textarea name="message" label="Ujumbe wako" rows="6" :required="true" />
                </div>
                <div class="card-footer text-end"><button class="btn btn-primary">Tuma ujumbe</button></div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card"><div class="card-body">
                <h3 class="card-title">Njia nyingine za kuwasiliana</h3>
                <ul class="list-unstyled mb-0">
                    @if(config('lms.site.contact_phone'))
                        <li class="mb-2"><i class="ti ti-phone me-2 text-secondary"></i>{{ config('lms.site.contact_phone') }}</li>
                    @endif
                    @if(config('lms.site.whatsapp'))
                        <li class="mb-2"><i class="ti ti-brand-whatsapp me-2 text-secondary"></i>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('lms.site.whatsapp')) }}" target="_blank" rel="noopener">Tuandikie WhatsApp</a>
                        </li>
                    @endif
                    @if(config('lms.site.contact_email'))
                        <li class="mb-2"><i class="ti ti-mail me-2 text-secondary"></i>{{ config('lms.site.contact_email') }}</li>
                    @endif
                    @if(config('lms.site.address'))
                        <li><i class="ti ti-map-pin me-2 text-secondary"></i>{{ config('lms.site.address') }}</li>
                    @endif
                </ul>
            </div></div>
        </div>
    </div>
</div>
@endsection