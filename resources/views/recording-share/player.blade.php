@extends('layouts.app')

@section('title', 'Nagranie szkolenia – ' . ($courseTitle ?? 'Szkolenie'))

@section('robots', 'noindex, nofollow')

@section('content')
<div class="container py-4" id="recording-share-player" data-play-url="{{ $playUrl }}" data-csrf="{{ csrf_token() }}">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @include('recording-share.partials.heading', ['showAccessLine' => false])

            @foreach($videos as $video)
                @php
                    $embedUrl = $video->getShareEmbedUrl();
                    $posterUrl = $video->getPosterUrl();
                    $videoTitle = $video->title ?: 'Nagranie szkolenia';
                @endphp
                <section class="recording-share-shell mb-4" data-embed-url="{{ $embedUrl }}">
                    <div class="recording-share-bar">
                        <img src="{{ asset('images/Logo_PNG.svg') }}"
                             alt="Logo Platforma Nowoczesnej Edukacji"
                             class="recording-share-bar__logo"
                             width="36"
                             height="36">
                        <p class="recording-share-bar__access mb-0">
                            Dostęp do nagrania: <strong>{{ $schoolName }}</strong>
                            @if($expiresOn !== '')
                                <span class="recording-share-bar__expires">(link wygasa: {{ $expiresOn }})</span>
                            @endif
                        </p>
                        <div class="recording-share-bar__actions">
                            <button type="button"
                                    class="btn btn-sm btn-outline-light recording-share-fullscreen"
                                    aria-label="Pełny ekran">
                                <i class="bi bi-fullscreen" aria-hidden="true"></i>
                                <span class="recording-share-fullscreen__label">Pełny ekran</span>
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light recording-share-close">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                                <span class="recording-share-close__label">Zamknij</span>
                            </a>
                        </div>
                    </div>
                    @if($videos->count() > 1 && $videoTitle !== 'Nagranie szkolenia')
                        <p class="recording-share-shell__title mb-0">{{ $videoTitle }}</p>
                    @endif
                    <div class="recording-share-stage">
                        <div class="recording-share-facade ratio ratio-16x9 bg-black position-relative">
                            <iframe class="recording-share-facade__iframe position-absolute top-0 start-0 w-100 h-100 border-0 d-none"
                                    title="{{ $videoTitle }}"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            <button type="button"
                                    class="recording-share-facade__poster position-absolute top-0 start-0 w-100 h-100 border-0 p-0 d-flex align-items-center justify-content-center"
                                    @if($posterUrl) style="background-image: url('{{ e($posterUrl) }}');" @endif
                                    aria-label="Odtwórz nagranie: {{ $videoTitle }}">
                                <span class="recording-share-facade__play" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.recording-share-shell {
    background: #111;
    border-radius: 0.5rem;
    overflow: hidden;
    box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.12);
}
.recording-share-bar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.45rem 0.75rem;
    background: #0b3d2e;
    color: #fff;
}
.recording-share-bar__logo {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    object-fit: contain;
    background: #fff;
    border-radius: 0.4rem;
    padding: 2px;
}
.recording-share-bar__access {
    flex: 1 1 auto;
    min-width: 0;
    font-size: 0.95rem;
    line-height: 1.3;
}
.recording-share-bar__expires {
    white-space: nowrap;
    color: rgba(255, 255, 255, 0.82);
}
.recording-share-bar__actions {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    flex-shrink: 0;
}
.recording-share-bar .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    white-space: nowrap;
}
.recording-share-shell__title {
    padding: 0.35rem 0.75rem 0;
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.9rem;
}
.recording-share-facade__poster {
    background-color: #111;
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
.recording-share-shell:fullscreen,
.recording-share-shell.is-fullscreen {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    max-width: none;
    border-radius: 0;
    margin: 0;
    background: #000;
}
.recording-share-shell.is-fullscreen {
    position: fixed;
    inset: 0;
    z-index: 2000;
}
.recording-share-shell:fullscreen .recording-share-stage,
.recording-share-shell.is-fullscreen .recording-share-stage {
    flex: 1 1 auto;
    min-height: 0;
    display: flex;
}
.recording-share-shell:fullscreen .recording-share-facade,
.recording-share-shell.is-fullscreen .recording-share-facade {
    flex: 1 1 auto;
    width: 100%;
    height: 100%;
    --bs-aspect-ratio: 0;
}
@media (max-width: 575.98px) {
    .recording-share-fullscreen__label,
    .recording-share-close__label,
    .recording-share-bar__expires {
        display: none;
    }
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

    function setFullscreenLabel(shell, active) {
        var button = shell.querySelector('.recording-share-fullscreen');
        var label = shell.querySelector('.recording-share-fullscreen__label');
        var icon = shell.querySelector('.recording-share-fullscreen i');
        if (!button) {
            return;
        }
        button.setAttribute('aria-label', active ? 'Pomniejsz' : 'Pełny ekran');
        if (label) {
            label.textContent = active ? 'Pomniejsz' : 'Pełny ekran';
        }
        if (icon) {
            icon.className = active ? 'bi bi-fullscreen-exit' : 'bi bi-fullscreen';
        }
    }

    function isShellFullscreen(shell) {
        return document.fullscreenElement === shell || shell.classList.contains('is-fullscreen');
    }

    root.querySelectorAll('.recording-share-shell').forEach(function (shell) {
        var facade = shell.querySelector('.recording-share-facade');
        var poster = shell.querySelector('.recording-share-facade__poster');
        var iframe = shell.querySelector('.recording-share-facade__iframe');
        var embedUrl = shell.getAttribute('data-embed-url') || '';
        var fullscreenButton = shell.querySelector('.recording-share-fullscreen');

        if (poster && iframe && embedUrl) {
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
        }

        if (!fullscreenButton) {
            return;
        }

        fullscreenButton.addEventListener('click', function () {
            if (isShellFullscreen(shell)) {
                if (document.fullscreenElement === shell && document.exitFullscreen) {
                    document.exitFullscreen();
                }
                shell.classList.remove('is-fullscreen');
                setFullscreenLabel(shell, false);
                return;
            }

            var request = shell.requestFullscreen ? shell.requestFullscreen() : null;
            if (request && request.catch) {
                request.then(function () {
                    setFullscreenLabel(shell, true);
                }).catch(function () {
                    shell.classList.add('is-fullscreen');
                    setFullscreenLabel(shell, true);
                });
                return;
            }

            shell.classList.add('is-fullscreen');
            setFullscreenLabel(shell, true);
        });
    });

    document.addEventListener('fullscreenchange', function () {
        root.querySelectorAll('.recording-share-shell').forEach(function (shell) {
            var active = document.fullscreenElement === shell;
            if (!active) {
                shell.classList.remove('is-fullscreen');
            }
            setFullscreenLabel(shell, active);
        });
    });
});
</script>
@endpush
