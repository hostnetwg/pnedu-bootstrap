@extends('layouts.certificate-registration')

@section('title', 'Rejestracja zaświadczenia – ' . config('app.name'))

@if(!empty($surveyUrl) && ($surveyMode ?? '') === 'redirect')
    @push('meta')
        <meta http-equiv="refresh" content="3;url={{ $surveyUrl }}">
    @endpush
@endif

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Ten sam układ i treść co modal na stronie głównej (welcome.blade.php) --}}
            <div class="modal-dialog modal-lg modal-dialog-centered mx-auto">
                <div class="modal-content border-0 shadow-lg overflow-hidden">
                    <div class="bg-success bg-gradient text-white px-3 py-2 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="me-2"><i class="bi bi-patch-check-fill"></i></span>
                            <h2 class="h6 mb-0 text-uppercase">Rejestracja zaświadczenia</h2>
                        </div>
                    </div>
                    <div class="modal-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center">
                        <div class="me-md-4 mb-3 mb-md-0 text-center">
                            <img src="{{ asset('logo-pne.png') }}" alt="Platforma Nowoczesnej Edukacji" style="max-width: 210px; height: auto;">
                        </div>
                        <div class="text-center">
                            @include('certificate-registration.partials.thanks-content', ['updated' => !empty($updated)])
                            @if(!empty($surveyUrl))
                                <div class="border rounded-3 bg-light px-3 py-3 mt-4 mb-0 text-start mx-auto" style="max-width: 32rem;">
                                    <p class="mb-2 fw-semibold">A jeśli masz jeszcze minutę…</p>
                                    <p class="small text-muted mb-3">
                                        Będzie nam bardzo miło, jeśli wypełnisz krótką ankietę po szkoleniu —
                                        Twoja opinia pomaga nam robić kolejne spotkania jeszcze lepiej.
                                        @if(!empty($surveyNative))
                                            Potem możesz zostawić krótką rekomendację. Ten krok da się pominąć.
                                        @endif
                                    </p>
                                    @if(($surveyMode ?? '') === 'redirect')
                                        <p class="small mb-2">Za chwilę otworzy się ankieta.</p>
                                    @endif
                                    <a href="{{ $surveyUrl }}" class="btn btn-primary">
                                        <i class="bi bi-clipboard2-check me-1"></i>
                                        Wypełnij ankietę
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 pe-4 justify-content-center">
                        <a href="{{ route('home') }}" class="btn {{ !empty($surveyUrl) ? 'btn-outline-secondary' : 'btn-primary' }} btn-lg px-4">{{ !empty($surveyUrl) ? 'Nie teraz' : 'Zamknij' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
