@extends('layouts.certificate-registration')

@section('title', 'Nagranie niedostępne – ' . ($courseTitle ?? 'Szkolenie'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 text-center">
                    <h1 class="h4 mb-2">Nagranie niedostępne</h1>
                    <p class="fw-semibold mb-3">„{{ $courseTitle }}”</p>
                    <p class="mb-0">{{ $message }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
