{{-- Świąteczna karta — tylko strona główna, pod paskiem akredytacji. Kod działa lokalnie. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<div class="homepage-christmas-card">
    <div class="stage" id="christmas-stage" title="Kliknij, by wzbić więcej śniegu">
        <div class="comet" aria-hidden="true">
            <span class="tail"></span>
            <span class="head"></span>
        </div>
        <svg id="christmas-scene" viewBox="0 300 1600 450" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <radialGradient id="christmas-moonGlow" cx="50%" cy="50%" r="50%">
                    <stop offset="0" stop-color="#fff8e6" stop-opacity=".55" />
                    <stop offset="1" stop-color="#fff8e6" stop-opacity="0" />
                </radialGradient>
                <radialGradient id="christmas-lampGlow" cx="50%" cy="50%" r="50%">
                    <stop offset="0" stop-color="#ffd27a" stop-opacity=".85" />
                    <stop offset="1" stop-color="#ffd27a" stop-opacity="0" />
                </radialGradient>
                <linearGradient id="christmas-horizon" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#ffcf8a" stop-opacity=".0" />
                    <stop offset="1" stop-color="#ffb866" stop-opacity=".55" />
                </linearGradient>
                <linearGradient id="christmas-ground" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#f4f7fc" />
                    <stop offset="1" stop-color="#c9d6ea" />
                </linearGradient>
            </defs>
            <g id="christmas-sky"></g>
            <g id="christmas-far"></g>
            <g id="christmas-mid"></g>
            <g id="christmas-tower"></g>
            <g id="christmas-front"></g>
            <g id="christmas-lamps"></g>
        </svg>
        <canvas id="christmas-snow"></canvas>
        <div class="copy">
            <div class="brand">
                <div class="logo-mark">
                    <img src="{{ asset('logo-pne-christmas.png') }}" alt="Logo Platformy Nowoczesnej Edukacji">
                </div>
                <p class="eyebrow">Platforma Nowoczesnej Edukacji</p>
            </div>
            <p class="title">Wesołych Świąt</p>
            <p class="lead">Drodzy Nauczyciele, dziękujemy za Waszą codzienną pracę, cierpliwość i serce, które wkładacie w każdą lekcję. Życzymy Wam spokojnych, ciepłych Świąt i wielu radosnych chwil w Nowym Roku.</p>
            <p class="sign">Z serdecznymi życzeniami
                <br>
                Zespół Platformy Nowoczesnej Edukacji</p>
        </div>
        <button class="sound" id="christmas-sound" type="button" aria-pressed="false">
            <svg class="play" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M8 5v14l11-7z" />
            </svg>
            <svg class="bars" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 9h3v6H4zM9 5h3v14H9zM14 8h3v8h-3zM19 10h2v4h-2z" />
            </svg>
            <span id="christmas-soundLabel">Włącz melodię</span>
        </button>
    </div>
</div>
<style>
    .homepage-christmas-card {
        width: 100%;
        max-width: 1600px;
        margin: 24px auto;
        padding: 0 12px;
        container-type: inline-size;
    }
    .homepage-christmas-card * { box-sizing: border-box; }
    .homepage-christmas-card .stage {
        position: relative;
        width: 100%;
        aspect-ratio: 32 / 9;
        overflow: hidden;
        border-radius: 12px;
        background: linear-gradient(180deg, #2b1a3d 0%, #5a2f58 38%, #a4505f 60%, #e9836a 74%, #ffc27a 86%);
        cursor: pointer;
        user-select: none;
    }
    .homepage-christmas-card .stage > svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }
    .homepage-christmas-card #christmas-snow {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    }
    .homepage-christmas-card .stage::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(90deg, rgba(38, 16, 46, .62) 0%, rgba(38, 16, 46, .35) 38%, rgba(38, 16, 46, 0) 58%);
    }
    .homepage-christmas-card .copy {
        z-index: 2;
        position: absolute;
        left: 5%;
        top: 6%;
        width: 44%;
        text-align: left;
        color: #fff4dc;
        pointer-events: none;
        text-shadow: 0 2px 14px rgba(30, 10, 30, .6);
    }
    .homepage-christmas-card .eyebrow {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: clamp(9px, .9cqw, 12px);
        letter-spacing: .3em;
        text-transform: uppercase;
        color: #ffe2a6;
        margin: 0 0 1em;
    }
    .homepage-christmas-card .brand {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        margin: 0 0 10px;
    }
    .homepage-christmas-card .logo-mark {
        width: clamp(44px, 4.6cqw, 70px);
        aspect-ratio: 1;
        flex: none;
    }
    .homepage-christmas-card .logo-mark img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        filter: drop-shadow(0 2px 6px rgba(20, 8, 20, .35));
    }
    .homepage-christmas-card .brand .eyebrow {
        margin: 0;
        line-height: 1.5;
    }
    .homepage-christmas-card .title {
        font-family: 'Playfair Display', Georgia, serif;
        font-weight: 700;
        font-size: clamp(28px, 4.5cqw, 74px);
        line-height: 1.02;
        margin: 0;
        color: #fff1d6;
    }
    .homepage-christmas-card .lead {
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        font-size: clamp(10px, 1cqw, 15px);
        line-height: 1.5;
        margin: .9em 0 0;
        max-width: 32em;
        color: #fbe9dc;
    }
    .homepage-christmas-card .sign {
        font-family: 'Playfair Display', Georgia, serif;
        font-style: normal;
        font-weight: 500;
        font-size: clamp(11px, 1.25cqw, 18px);
        margin: .5em 0 0;
        color: #ffe2a6;
        line-height: 1.3;
    }
    .homepage-christmas-card .comet {
        position: absolute;
        left: 0;
        top: 12%;
        width: 0;
        height: 0;
        z-index: 0;
        pointer-events: none;
        opacity: 0;
        animation: homepage-christmas-comet-fly 14s linear infinite;
    }
    .homepage-christmas-card .comet .head {
        position: absolute;
        left: -9px;
        top: -9px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: radial-gradient(circle, #ffffff 0%, #fff6d8 35%, rgba(255, 226, 166, 0) 70%);
        box-shadow: 0 0 14px 4px rgba(255, 240, 200, .85), 0 0 34px 10px rgba(255, 214, 140, .45);
    }
    .homepage-christmas-card .comet .tail {
        position: absolute;
        left: -300px;
        top: -2px;
        width: 300px;
        height: 4px;
        border-radius: 4px;
        background: linear-gradient(90deg, rgba(255, 240, 200, 0) 0%, rgba(255, 246, 220, .55) 60%, #fffaf0 100%);
        filter: blur(.5px);
    }
    .homepage-christmas-card .comet .tail::after {
        content: '';
        position: absolute;
        left: 0;
        top: -3px;
        width: 300px;
        height: 10px;
        border-radius: 10px;
        background: linear-gradient(90deg, rgba(255, 226, 166, 0) 0%, rgba(255, 226, 166, .18) 70%, rgba(255, 226, 166, .3) 100%);
    }
    @keyframes homepage-christmas-comet-fly {
        0% { transform: translate(-8vw, 1vw) rotate(10deg); opacity: 0; }
        2% { opacity: 1; }
        18% { transform: translate(112vw, 24vw) rotate(10deg); opacity: 1; }
        19%, 100% { transform: translate(112vw, 24vw) rotate(10deg); opacity: 0; }
    }
    .homepage-christmas-card .fake-cursor {
        position: absolute;
        width: 30px;
        height: 30px;
        z-index: 5;
        pointer-events: none;
        opacity: 0;
        transition: opacity .4s ease, left .9s cubic-bezier(.45, .05, .3, 1), top .9s cubic-bezier(.45, .05, .3, 1);
    }
    .homepage-christmas-card .fake-cursor.show { opacity: 1; }
    .homepage-christmas-card .fake-cursor svg {
        position: static;
        width: 100%;
        height: 100%;
        transition: transform .12s ease;
        transform-origin: 4px 2px;
        filter: drop-shadow(0 2px 3px rgba(0, 0, 0, .4));
    }
    .homepage-christmas-card .fake-cursor.press svg { transform: scale(.78); }
    .homepage-christmas-card .klik-tag {
        position: absolute;
        z-index: 5;
        pointer-events: none;
        opacity: 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(12px, 1.3cqw, 18px);
        color: #2b1a3d;
        background: #ffe2a6;
        border-radius: 999px;
        padding: .25em .85em;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .3);
        transition: opacity .25s ease;
        transform: translate(14px, -4px);
    }
    .homepage-christmas-card .klik-tag.show { opacity: 1; }
    .homepage-christmas-card .sound {
        position: absolute;
        right: 4%;
        bottom: 4%;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: .6em;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: clamp(11px, 1.2cqw, 16px);
        color: #fff4dc;
        background: rgba(43, 26, 61, .8);
        border: 1px solid rgba(255, 226, 166, .6);
        border-radius: 999px;
        padding: .7em 1.3em .7em 1em;
        cursor: pointer;
        backdrop-filter: blur(4px);
    }
    .homepage-christmas-card .sound:hover { background: rgba(11, 20, 38, .9); }
    .homepage-christmas-card .sound svg {
        position: static;
        width: 1.3em;
        height: 1.3em;
        fill: #ffd58a;
        flex: none;
    }
    .homepage-christmas-card .sound .bars { display: none; }
    .homepage-christmas-card .sound.on .bars { display: block; }
    .homepage-christmas-card .sound.on .play { display: none; }
    .homepage-christmas-card .sound .wait { display: none; }
    @media (max-width: 767.98px) {
        .homepage-christmas-card .stage {
            aspect-ratio: 4 / 5;
            min-height: 340px;
        }
        .homepage-christmas-card .copy { width: 88%; top: 5%; }
        .homepage-christmas-card .lead { display: none; }
        .homepage-christmas-card .brand { gap: 8px; margin: 0 0 8px; }
        .homepage-christmas-card .logo-mark { width: 48px; }
        .homepage-christmas-card .eyebrow {
            font-size: 9px;
            letter-spacing: .12em;
        }
        .homepage-christmas-card .title { font-size: clamp(26px, 8.4cqw, 40px); }
        .homepage-christmas-card .sign { font-size: 13px; }
        .homepage-christmas-card .sound {
            right: 4%;
            bottom: 4%;
            font-size: 12px;
        }
    }
</style>
@push('scripts')
    <script src="{{ asset('js/homepage-christmas-card.js') }}?v={{ filemtime(public_path('js/homepage-christmas-card.js')) }}" defer></script>
@endpush
