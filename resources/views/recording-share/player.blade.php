@extends('layouts.app')

@section('title', 'Nagranie szkolenia – ' . ($courseTitle ?? 'Szkolenie'))

@section('robots', 'noindex, nofollow')

@section('content')
<div class="container py-4" id="recording-share-player" data-play-url="{{ $playUrl }}" data-csrf="{{ csrf_token() }}">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @include('recording-share.partials.heading')

            @foreach($videos as $video)
                @php
                    $embedUrl = $video->getEmbedUrl();
                    $posterUrl = $video->getPosterUrl();
                    $videoTitle = $video->title ?: 'Nagranie szkolenia';
                @endphp
                <section class="mb-4">
                    @if($videos->count() > 1)
                        <h2 class="h5 mb-2">{{ $videoTitle }}</h2>
                    @endif
                    <div class="recording-share-facade ratio ratio-16x9 rounded overflow-hidden bg-secondary position-relative shadow-sm"
                         data-embed-url="{{ $embedUrl }}">
                        <iframe class="recording-share-facade__iframe position-absolute top-0 start-0 w-100 h-100 border-0 d-none"
                                title="{{ $videoTitle }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        <button type="button"
                                class="recording-share-facade__poster position-absolute top-0 start-0 w-100 h-100 border-0 p-0 d-flex align-items-center justify-content-center"
                                @if($posterUrl) style="background-image: url('{{ e($posterUrl) }}');" @endif
                                aria-label="Odtwórz nagranie: {{ $videoTitle }}">
                            <span class="recording-share-facade__play" aria-hidden="true"></span>
                        </button>
                    </div>
                </section>
            @endforeach

            <div class="text-center pb-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">Zamknij</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.recording-share-facade__poster {
    background-color: #495057;
    background-size: cover;
    background-position: center;
    cursor: pointer;
}
.recording-share-facade__play {
    width: 4.5rem;
    height: 4.5rem;
    border-radius: 50%;
    background: rgba(13, 110, 253, 0.92);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    position: relative;
}
.recording-share-facade__play::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 54%;
    transform: translate(-50%, -50%);
    border-style: solid;
    border-width: 0.7rem 0 0.7rem 1.15rem;
    border-color: transparent transparent transparent #fff;
}
.recording-share-facade--playing .recording-share-facade__poster {
    display: none !important;
}
.recording-share-facade--playing .recording-share-facade__iframe {
    display: block !important;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var root = document.getElementById('recording-share-player');
    if (!root) {
        return;
    }

    var playUrl = root.getAttribute('data-play-url') || '';
    var csrf = root.getAttribute('data-csrf') || '';

    root.querySelectorAll('.recording-share-facade').forEach(function (facade) {
        var poster = facade.querySelector('.recording-share-facade__poster');
        var iframe = facade.querySelector('.recording-share-facade__iframe');
        var embedUrl = facade.getAttribute('data-embed-url') || '';

        if (!poster || !iframe || !embedUrl) {
            return;
        }

        poster.addEventListener('click', function () {
            if (facade.classList.contains('recording-share-facade--playing')) {
                return;
            }

            var separator = embedUrl.indexOf('?') >= 0 ? '&' : '?';
            iframe.src = embedUrl + separator + 'autoplay=1&playsinline=1';
            facade.classList.add('recording-share-facade--playing');

            if (!playUrl) {
                return;
            }

            fetch(playUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).catch(function () {});
        });
    });
});
</script>
@endpush
