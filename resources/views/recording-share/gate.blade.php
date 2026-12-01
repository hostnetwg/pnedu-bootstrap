@extends('layouts.app')

@section('title', 'Nagranie szkolenia – ' . ($courseTitle ?? 'Szkolenie'))

@section('robots', 'noindex, nofollow')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    @include('recording-share.partials.heading')
                    <p class="text-center text-muted small mb-4">
                        Wpisz hasło od szkoły. Konto i logowanie nie są potrzebne.
                    </p>

                    <form action="{{ route('recording-share.unlock', ['token' => $token]) }}" method="post" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="password" class="form-label">Hasło</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required maxlength="100" autocomplete="current-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Otwórz nagranie</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
