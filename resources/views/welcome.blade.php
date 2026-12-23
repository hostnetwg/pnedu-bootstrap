{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('title', 'Platforma Nowoczesnej Edukacji – Witamy')

@section('meta_description', 'Szkolenia online dla nauczycieli i szkół: TIK, sztuczna inteligencja w edukacji, Office 365, Canva, certyfikaty. Zapisz się na szkolenie z Platformą Nowoczesnej Edukacji.')

@section('banner')
    @include('layouts.hero-banner')
    @if (\App\Support\HomepageChristmasCard::isVisible())
        @include('layouts.homepage-christmas-card')
    @endif
    @include('layouts.homepage-live-meeting-notice')
@endsection

@if(! empty($homepageLiveNotice) && count($homepageLiveNotice->items) > 0)
    @push('scripts')
        @include('dashboard.partials.szkolenia-live-countdown-script')
    @endpush
@endif

@section('content')

@section('main-padding', '')

@if(session('certificate_registration_success'))
    <!-- Modal z podziękowaniem za udział w szkoleniu / rejestrację zaświadczenia -->
    <div class="modal fade" id="certificateRegistrationThanksModal" tabindex="-1" aria-labelledby="certificateRegistrationThanksLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <div class="bg-success bg-gradient text-white px-3 py-2 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2"><i class="bi bi-patch-check-fill"></i></span>
                        <h2 class="h6 mb-0 text-uppercase">Rejestracja zaświadczenia</h2>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light border-0" data-bs-dismiss="modal" aria-label="Zamknij">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center">
                    <div class="me-md-4 mb-3 mb-md-0 text-center">
                        <img src="{{ asset('logo-pne.png') }}" alt="Platforma Nowoczesnej Edukacji" style="max-width: 210px; height: auto;">
                    </div>
                    <div class="text-center">
                        @include('certificate-registration.partials.thanks-content', [
                            'updated' => session('certificate_registration_updated'),
                        ])
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 pe-4">
                    <button type="button" class="btn btn-primary btn-lg px-4" data-bs-dismiss="modal">Zamknij</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalEl = document.getElementById('certificateRegistrationThanksModal');
                if (modalEl) {
                    var thanksModal = new bootstrap.Modal(modalEl);
                    thanksModal.show();

                    // Automatyczne zamknięcie po 60 sekundach, jeśli użytkownik nie zamknie sam
                    setTimeout(function () {
                        // Sprawdź, czy modal nadal jest otwarty
                        if (modalEl.classList.contains('show')) {
                            thanksModal.hide();
                        }
                    }, 60000);
                }
            });
        </script>
    @endpush
@endif

@if(session('newsletter_subscribed'))
    <div class="modal fade" id="newsletterThanksModal" tabindex="-1" aria-labelledby="newsletterThanksLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <div class="bg-primary bg-gradient text-white px-3 py-2 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="me-2"><i class="bi bi-envelope-check-fill"></i></span>
                        <h2 class="h6 mb-0 text-uppercase" id="newsletterThanksLabel">Newsletter</h2>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light border-0" data-bs-dismiss="modal" aria-label="Zamknij">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="modal-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center">
                    <div class="me-md-4 mb-3 mb-md-0 text-center">
                        <img src="{{ asset('logo-pne.png') }}" alt="Platforma Nowoczesnej Edukacji" style="max-width: 210px; height: auto;">
                    </div>
                    <div class="text-center text-md-start">
                        <h2 class="h4 mb-3 text-primary">Dziękujemy za zapis na newsletter!</h2>
                        <p class="mb-3 small">
                            @if(session('newsletter_subscribed_email'))
                                Adres <strong>{{ session('newsletter_subscribed_email') }}</strong> został dodany do naszej listy mailingowej.
                            @else
                                Twój adres e-mail został dodany do naszej listy mailingowej.
                            @endif
                            Będziemy przesyłać informacje o nowościach, promocjach i materiałach edukacyjnych.
                        </p>
                        <p class="mb-3 small text-muted">
                            Zgodę na newsletter możesz w każdej chwili wycofać — link „wypisz się” znajdziesz w stopce każdej wiadomości
                            lub napisz na <a href="mailto:kontakt@pnedu.pl">kontakt@pnedu.pl</a>.
                        </p>
                        <p class="mb-0 fw-semibold text-muted">Miłego dnia :)</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 pe-4">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Rozumiem</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalEl = document.getElementById('newsletterThanksModal');
                if (modalEl) {
                    var thanksModal = new bootstrap.Modal(modalEl);
                    thanksModal.show();

                    setTimeout(function () {
                        if (modalEl.classList.contains('show')) {
                            thanksModal.hide();
                        }
                    }, 60000);
                }
            });
        </script>
    @endpush
@endif

<!-- ===== UPCOMING COURSES ======================================= -->
<section id="courses" class="pt-3 pb-5">
    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <div class="badge bg-warning text-dark mb-2">Nadchodzące wydarzenia</div>
                <h3 class="fw-bold mb-2">Szkolenia, które <span class="text-primary">rozwijają</span></h3>
                <p class="mb-0">Zapoznaj się z naszymi najbliższymi szkoleniami i wybierz te, które najlepiej odpowiadają Twoim potrzebom zawodowym.</p>
            </div>
        </div>
        
        <div class="row row-cols-1 row-cols-md-3 g-4" data-aos="fade-up">
            @foreach($courses as $course)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm hover-lift">
                        <div class="position-relative">
                            <a href="{{ route('courses.show', $course->id) }}" style="text-decoration: none; display: block;">
                                @if(!empty($course->image))
                                    <img src="{{ $course->publicImageUrl() }}"
                                         class="card-img-top"
                                         alt="{{ strip_tags($course->title) }}"
                                         loading="lazy"
                                         decoding="async">
                                @else
                                    <div class="card-img-top d-flex align-items-center justify-content-center mb-2" style="width:100%; aspect-ratio:1/1; background:#e9ecef; border: 2px solid #dee2e6; border-radius: .5rem; border-style:dashed;">
                                        <i class="bi bi-mortarboard" style="font-size: 4rem; color: #f8f9fa;"></i>
                                    </div>
                                @endif
                            </a>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h6 class="card-title fw-bold mb-3" style="font-size: 1rem;">{!! $course->title !!}</h6>
                            @php
                                $start = \Carbon\Carbon::parse($course->start_date)->locale('pl');
                                $end = $course->end_date ? \Carbon\Carbon::parse($course->end_date) : null;
                            @endphp
                            <ul class="list-unstyled mb-3" style="font-size: 0.9rem;">
                                <li><strong>Data:</strong> {{ $start->format('d.m.Y') }}</li>
                                <li><strong>Godzina:</strong> {{ $start->format('H:i') }}@if($end) ({{ $start->diffInMinutes($end) }} min)@endif</li>
                                <li><strong>Dzień tygodnia:</strong> {{ $start->translatedFormat('l') }}</li>
                            </ul>
                            <p class="card-text" style="font-size: 0.9rem;">
                                <strong>{{ $course->trainer_title }}:</strong> {{ $course->trainer }}
                            </p>
                            <div class="mt-auto pt-3">
                                @php
                                    $priceInfo = $course->getCurrentPrice();
                                    // Fallback: jeśli getCurrentPrice() zwraca null, spróbuj pobrać cenę z pierwszego aktywnego wariantu
                                    if (!$priceInfo) {
                                        // Sprawdź czy priceVariants są załadowane
                                        if ($course->relationLoaded('priceVariants') && $course->priceVariants && $course->priceVariants->count() > 0) {
                                            $firstVariant = $course->priceVariants
                                                ->where('is_active', true)
                                                ->first(fn ($variant) => $variant->isAvailableForCourseEndState($course->hasEnded()));
                                            if ($firstVariant) {
                                                $isPromotionActive = $firstVariant->isPromotionActive();
                                                $currentPrice = $firstVariant->getCurrentPrice();
                                                $priceInfo = [
                                                    'price' => round((float) $currentPrice, 2),
                                                    'original_price' => $isPromotionActive ? round((float) $firstVariant->price, 2) : null,
                                                    'omnibus_lowest_price' => $isPromotionActive
                                                        ? (float) app(\App\Services\PriceOmnibusService::class)->lowestFor($firstVariant)
                                                        : null,
                                                    'is_promotion' => $isPromotionActive,
                                                    'promotion_end' => $isPromotionActive && $firstVariant->promotion_type === 'time_limited' ? $firstVariant->promotion_end : null,
                                                    'promotion_type' => $firstVariant->promotion_type,
                                                ];
                                            }
                                        }
                                    }
                                @endphp
                                @if(!$course->is_paid)
                                    <div class="text-center mb-3">
                                        <span class="badge bg-success text-white px-3 py-2 fw-bold" style="font-size: 0.95rem;">
                                            Bezpłatne szkolenie online
                                        </span>
                                    </div>
                                @elseif($priceInfo)
                                    <div class="text-center mb-3">
                                        @if($priceInfo['is_promotion'] && $priceInfo['original_price'])
                                            <div class="d-flex flex-column align-items-center gap-1">
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <span class="text-muted text-decoration-line-through" style="font-size: 0.85rem;">{{ number_format($priceInfo['original_price'], 2, ',', ' ') }} PLN</span>
                                                    <span class="fw-bold text-danger" style="font-size: 1rem;">{{ number_format($priceInfo['price'], 2, ',', ' ') }} PLN</span> <span class="text-danger" style="font-size: 1rem;">(brutto)</span>
                                                </div>
                                                @if($priceInfo['promotion_end'] && $priceInfo['promotion_type'] === 'time_limited')
                                                    <small style="font-size: 0.85rem; color: #000;">
                                                        Promocja trwa do: {{ \Carbon\Carbon::parse($priceInfo['promotion_end'])->format('d.m.Y H:i') }}
                                                    </small>
                                                @endif
                                                <small style="font-size: 0.75rem; color: #aaa;">
                                                    Najniższa cena z 30 dni przed obniżką: <strong style="color: #aaa;">{{ number_format($priceInfo['omnibus_lowest_price'] ?? $priceInfo['original_price'], 2, ',', ' ') }} PLN</strong>
                                                </small>
                                            </div>
                                        @else
                                            <span class="fw-bold" style="font-size: 1rem; color: #1976d2;">{{ number_format($priceInfo['price'], 2, ',', ' ') }} PLN</span> <span style="font-size: 1rem; color: #1976d2;">(brutto)</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="text-center mb-2">
                                    <a href="{{ route('courses.show', $course->id) }}" 
                                       class="read-more-link" style="font-size: 0.9rem;">
                                        Czytaj więcej ...
                                    </a>
                                </div>
                                <a href="{{ $course->publicOrderFormUrl() }}"
                                   class="btn btn-warning w-100 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm cta-btn"
                                   style="font-size:0.95rem; letter-spacing:0.5px;">
                                    <span>Zapisz się</span>
                                    <i class="bi bi-arrow-right-circle-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-end">
                <a href="{{ route('courses.individual') }}" class="btn btn-outline-primary rounded-pill px-4">Zobacz wszystkie szkolenia</a>
            </div>
        </div>
    </div>
</section>

@if(($featuredTrainingOffersTotal ?? $featuredTrainingOffers->count()) > 0)
<!-- ===== FEATURED TRAINING OFFERS ======================================= -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-8">
                <div class="badge bg-primary text-white mb-2">Dla szkół i przedszkoli</div>
                <h2 class="fw-bold mb-2">Zamów szkolenie dla rady pedagogicznej</h2>
                <p class="text-muted mb-0">
                    Wybierz temat szkolenia dla swojej placówki. Termin, formę i szczegółowy zakres ustalimy wspólnie.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('training-offers.pedagogical-councils.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    Zobacz wszystkie propozycje
                </a>
            </div>
        </div>

        <div class="featured-offers-carousel"
             data-featured-offers-carousel
             data-total="{{ $featuredTrainingOffersTotal ?? $featuredTrainingOffers->count() }}"
             data-loaded="{{ $featuredTrainingOffers->count() }}"
             data-batch-size="{{ \App\Support\FeaturedHomepageTrainingOffers::BATCH_LIMIT }}"
             data-load-url="{{ route('fragments.featured-training-offers') }}">
            <button type="button"
                    class="featured-offers-carousel__nav featured-offers-carousel__nav--prev d-none"
                    data-featured-offers-prev
                    aria-label="Poprzednie szkolenia">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>

            <div class="featured-offers-carousel__viewport">
                <div class="featured-offers-carousel__track" data-featured-offers-track>
                    @include('training-offers.partials.featured-homepage-slides', ['offers' => $featuredTrainingOffers])
                </div>
            </div>

            <button type="button"
                    class="featured-offers-carousel__nav featured-offers-carousel__nav--next d-none"
                    data-featured-offers-next
                    aria-label="Następne szkolenia">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('training-offers.pedagogical-councils.inquiry.general') }}" class="btn btn-warning fw-semibold px-4">
                Zapytaj o szkolenie dla placówki
            </a>
        </div>
    </div>
</section>
@endif

<!-- ===== IMPROVED CAROUSEL ======================================= -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slajd 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slajd 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slajd 3"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slajd 4"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Slajd 5"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active" style="height: 400px; background: linear-gradient(135deg, #0a1126 0%, #1a2a56 100%);">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-md-6 text-white">
                        <h1 class="display-4 fw-bold mb-4">Szkolenia dla nauczycieli</h1>
                        <p class="lead mb-4">Nasze szkolenia są tworzone przez praktyków edukacji i skoncentrowane na aktualnych wyzwaniach dydaktycznych. Poznasz narzędzia i metody, które od razu możesz zastosować w swojej klasie.</p>
                        <a href="#courses" class="btn btn-light btn-lg">Sprawdź ofertę</a>
                    </div>
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('images/carousel/szkolenia_dla_nauczycieli_02.png') }}"
                             class="d-block w-100"
                             alt="Szkolenia dla nauczycieli"
                             style="height: 320px; object-fit: cover;"
                             fetchpriority="high"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item" style="height: 400px; background: linear-gradient(135deg, #14213d 0%, #2a3f5f 100%);">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-md-6 text-white">
                        <h2 class="display-4 fw-bold mb-4">Szkolenia dla dyrektorów</h2>
                        <p class="lead mb-4">Wspieramy liderów oświaty w skutecznym zarządzaniu szkołą. Od przepisów prawa po budowanie kultury współpracy i skutecznego nadzoru pedagogicznego.</p>
                        <a href="#courses" class="btn btn-light btn-lg">Dowiedz się więcej</a>
                    </div>
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('images/carousel/szkolenia_dla_dyrektorow_01.png') }}"
                             class="img-fluid rounded shadow-lg"
                             alt="Szkolenia dla dyrektorów"
                             loading="lazy"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item" style="height: 400px; background: linear-gradient(135deg, #1b1f3b 0%, #2d3558 100%);">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-md-6 text-white">
                        <h2 class="display-4 fw-bold mb-4">Szkolenia dla rad pedagogicznych</h2>
                        <p class="lead mb-4">Zapewniamy kompleksowe wsparcie w organizacji rad pedagogicznych, które naprawdę angażują i rozwijają kompetencje zespołu nauczycieli.</p>
                        <a href="https://nowoczesna-edukacja.pl" class="btn btn-light btn-lg">Zobacz ofertę</a>
                    </div>
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('images/carousel/szkolenia_dla_rad_pedagogicznych_04.png') }}"
                             class="img-fluid rounded shadow-lg"
                             alt="Rady pedagogiczne"
                             loading="lazy"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item" style="height: 400px; background: linear-gradient(135deg, #0b132b 0%, #1c2541 100%);">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-md-6 text-white">
                        <h2 class="display-4 fw-bold mb-4">Bezpłatne webinary</h2>
                        <p class="lead mb-4">Dołącz do tysięcy nauczycieli korzystających z cotygodniowych darmowych szkoleń. Praktyka, inspiracja i nowoczesne podejście do edukacji.</p>
                        <a href="#courses" class="btn btn-light btn-lg">Zapisz się teraz</a>
                    </div>
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('images/carousel/bezplatne_webinary_01.png') }}"
                             class="img-fluid rounded shadow-lg"
                             alt="Bezpłatne webinary"
                             loading="lazy"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item" style="height: 400px; background: linear-gradient(135deg, #061a40 0%, #0b2b63 100%);">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-md-6 text-white">
                        <h2 class="display-4 fw-bold mb-4">TIK w pracy NAUCZYCIELA</h2>
                        <p class="lead mb-4">Szkolenia z wykorzystania technologii informacyjnych w edukacji to konkretne narzędzia, gotowe scenariusze i sprawdzone rozwiązania.</p>
                        <a href="#courses" class="btn btn-light btn-lg">Poznaj szczegóły</a>
                    </div>
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('images/carousel/tik_w_pracy_nauczyciela_01.png') }}"
                             class="img-fluid rounded shadow-lg"
                             alt="TIK w pracy nauczyciela"
                             loading="lazy"
                             decoding="async">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Poprzedni</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Następny</span>
    </button>
</div>

<!-- ===== FEATURED SECTION ====================================== -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="badge bg-primary text-white mb-3">Odkryj nasze możliwości</div>
                <h2 class="display-5 fw-bold mb-4">Wsparcie dla nauczycieli <span class="text-primary">na każdym poziomie</span></h2>
                <p class="lead mb-5">Oferujemy kompleksowe wsparcie dla nauczycieli i placówek edukacyjnych. Wszystkie nasze szkolenia są prowadzone przez doświadczonych praktyków i dostosowane do aktualnych potrzeb edukacji.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 d-inline-flex mb-3">
                            <i class="bi bi-mortarboard fs-1 text-primary"></i>
                        </div>
                        <h3 class="h5 fw-bold">Szkolenia dla nauczycieli</h3>
                        <p class="text-muted">Praktyczne warsztaty rozwijające kompetencje metodyczne i cyfrowe</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 d-inline-flex mb-3">
                            <i class="bi bi-briefcase fs-1 text-primary"></i>
                        </div>
                        <h3 class="h5 fw-bold">Wsparcie dla dyrektorów</h3>
                        <p class="text-muted">Szkolenia z zarządzania placówką i prawa oświatowego</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 d-inline-flex mb-3">
                            <i class="bi bi-laptop fs-1 text-primary"></i>
                        </div>
                        <h3 class="h5 fw-bold">Technologie w edukacji</h3>
                        <p class="text-muted">Nowoczesne narzędzia cyfrowe wspierające proces nauczania</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{--
  Statystyki „Dane na żywo” MUSZĄ być w HTML z serwera (SSR), nie dopiero po JS.
  Powód: SEO / Googlebot / crawlers / AI search / accessibility — View Source i klient bez JS
  muszą widzieć te same liczby co użytkownik (bez cloakingu, bez placeholderów 0).
  Źródło: StatisticsService (cache 24 h + last-good); wartości z HomeController → $statistics.
  Progressive enhancement: JS może animować count-up od 0 do wartości z data-count-to,
  ale tekst w HTML od pierwszego bajtu to prawdziwa wartość (data-count-final = ten sam string).
--}}
@php
    $hasLiveStats = collect(\App\Services\StatisticsService::METRIC_KEYS)
        ->contains(fn (string $key) => ($statistics[$key] ?? null) !== null);
@endphp
@if($hasLiveStats)
<section class="py-3 live-stats" id="homepage-statistics" style="background: #f6f8fa; scroll-margin-top: 5rem;" aria-labelledby="live-stats-title">
    <div class="container">
        <h2 id="live-stats-title" class="live-stats-title text-center mb-3">
            <span class="badge bg-success px-3 py-2" style="font-size: 0.85rem;">
                <span class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true"></span>
                Dane na żywo
            </span>
            <span class="visually-hidden"> Platformy Nowoczesnej Edukacji</span>
        </h2>

        <div class="row text-center g-4 align-items-center" data-aos="fade-up">
            @if(($statistics['trained_teachers'] ?? null) !== null)
            <div class="col-6 col-md-3">
                <div class="display-5 fw-bold mb-1" style="color:#0056b3;">
                    <strong class="counter"
                          data-count-to="{{ $statistics['trained_teachers'] }}"
                          data-count-decimals="0"
                          data-count-final="{{ $statistics['trained_teachers_display'] }}"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Unikalni uczestnicy przeprowadzonych szkoleń">{{ $statistics['trained_teachers_display'] }}</strong>
                </div>
                <p class="text-secondary fw-light small">Przeszkolonych nauczycieli</p>
            </div>
            @endif
            @if(($statistics['courses_this_year'] ?? null) !== null)
            <div class="col-6 col-md-3">
                <div class="display-5 fw-bold" style="color:#0056b3; margin-bottom: 0.67rem; font-size: 2.68rem;">
                    <strong class="counter"
                          data-count-to="{{ $statistics['courses_this_year'] }}"
                          data-count-decimals="0"
                          data-count-final="{{ $statistics['courses_this_year_display'] }}"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Szkolenia z ostatnich 12 miesięcy">{{ $statistics['courses_this_year_display'] }}</strong>
                </div>
                <p class="text-secondary fw-light small">Szkoleń rocznie</p>
            </div>
            @endif
            @if(($statistics['average_rating'] ?? null) !== null)
            <div class="col-6 col-md-3">
                <div class="display-5 fw-bold" style="color:#0056b3; margin-bottom: 0.67rem; font-size: 2.68rem;">
                    ★<strong class="counter"
                          data-count-to="{{ $statistics['average_rating'] }}"
                          data-count-decimals="1"
                          data-count-final="{{ $statistics['average_rating_display'] }}"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Średnia ocena ze wszystkich ankiet uczestników">{{ $statistics['average_rating_display'] }}</strong><span class="fs-4 text-muted">/5</span>
                </div>
                <p class="text-secondary fw-light small">Średnia ocena</p>
            </div>
            @endif
            @if(($statistics['nps'] ?? null) !== null)
            <div class="col-6 col-md-3">
                <div class="display-5 fw-bold" style="color:#0056b3; margin-bottom: 0.67rem; font-size: 2.68rem;">
                    <strong class="counter"
                          data-count-to="{{ $statistics['nps'] }}"
                          data-count-decimals="1"
                          data-count-final="{{ $statistics['nps_display'] }}"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Net Promoter Score - obliczany na podstawie odpowiedzi o polecanie szkoleń">{{ $statistics['nps_display'] }}</strong>%
                </div>
                <p class="text-secondary fw-light small">Wskaźnik poleceń (NPS)</p>
            </div>
            @endif
        </div>

        <!-- Informacja o aktualizacji i link do metodologii -->
        <div class="text-center mt-4">
            <p class="text-muted small mb-2">
                Dane aktualizowane raz dziennie na podstawie systemu PNE.
                @if(($statistics['last_updated'] ?? null) instanceof \Carbon\Carbon)
                    Ostatnia aktualizacja: {{ $statistics['last_updated']->timezone(config('app.timezone'))->format('d.m.Y, H:i') }}.
                @endif
            </p>
            <a href="#homepage-statistics"
               class="text-decoration-none small text-primary"
               data-bs-toggle="collapse"
               data-bs-target="#statistics-methodology"
               role="button"
               aria-expanded="false"
               aria-controls="statistics-methodology">
                Jak obliczamy nasze statystyki?
                <i class="bi bi-chevron-down"></i>
            </a>
        </div>

        <!-- Rozwijana sekcja metodologii -->
        <div class="collapse mt-3" id="statistics-methodology">
            <div class="card card-body bg-white shadow-sm border-0 mt-3">
                <h3 class="h6 fw-bold mb-3">Metodologia obliczeń</h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h4 class="h6 small fw-bold text-primary">Przeszkolonych nauczycieli</h4>
                        <p class="small text-muted mb-0">
                            Liczymy unikalnych uczestników wszystkich przeprowadzonych szkoleń. Uczestnicy z emailem są liczeni po unikalnym adresie email, 
                            a uczestnicy bez emaila po unikalnej kombinacji imię + nazwisko.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h4 class="h6 small fw-bold text-primary">Szkoleń rocznie</h4>
                        <p class="small text-muted mb-0">
                            Liczba szkoleń z ostatnich 12 miesięcy od daty obliczenia. Zliczamy wszystkie szkolenia 
                            (online i stacjonarne) z datą rozpoczęcia w tym okresie.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h4 class="h6 small fw-bold text-primary">Średnia ocena</h4>
                        <p class="small text-muted mb-0">
                            Obliczana ze wszystkich ankiet uczestników. Dla każdej ankiety wyliczamy średnią z pytań typu "rating" (skala 1-5), 
                            a następnie obliczamy średnią ze wszystkich ankiet.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h4 class="h6 small fw-bold text-primary">Wskaźnik poleceń (NPS)</h4>
                        <p class="small text-muted mb-0">
                            Net Promoter Score obliczany na podstawie odpowiedzi na pytania o polecanie szkoleń innym. 
                            Promotorzy (4-5), Krytycy (1-2), Neutralni (3). Formuła: (Procent promotorów - Procent krytyków).
                        </p>
                    </div>
                </div>
                <hr class="my-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    Wszystkie dane pochodzą z bazy przeprowadzonych szkoleń oraz wyników ankiet uczestników i są aktualizowane automatycznie raz na 24 godziny.
                </small>
                
                <!-- Podpis dyrektora -->
                <div class="mt-4 pt-3 border-top">
                    <div class="text-end">
                        <div class="small text-muted mb-1">dyrektor NODN "Platforma Nowoczesnej Edukacji"</div>
                        <div class="fw-semibold">Waldemar Grabowski</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif


<!-- ===== WHY CHOOSE US =========================================== -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <div class="badge bg-success text-white mb-2">Nasze przewagi</div>
                <h2 class="display-5 fw-bold mb-3">Dlaczego warto z nami <span class="text-primary">współpracować?</span></h2>
                <p class="lead mb-0">Stawiamy na jakość, praktyczność i wsparcie na każdym etapie współpracy.</p>
            </div>
        </div>
        
        <div class="row row-cols-2 row-cols-md-4 g-4" data-aos="fade-up">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="display-4 mb-3 text-primary">📄</div>
                        <h5 class="fw-bold mb-2">Certyfikaty w 24h</h5>
                        <p class="text-muted small mb-0">Natychmiastowy dostęp po ukończeniu szkolenia</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="display-4 mb-3 text-primary">🎓</div>
                        <h5 class="fw-bold mb-2">Akredytacja MEN</h5>
                        <p class="text-muted small mb-0">Potwierdzona jakość szkoleń,<br>pewne finansowanie z organu prowadzącego</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="display-4 mb-3 text-primary">💳</div>
                        <h5 class="fw-bold mb-2">Elastyczne płatności</h5>
                        <p class="text-muted small mb-0">Błyskawiczne płatności online lub faktury z odroczonym terminem dla szkół</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="display-4 mb-3 text-primary">🎥</div>
                        <h5 class="fw-bold mb-2">Nagranie i materiały</h5>
                        <p class="text-muted small mb-0">Dostęp do nagrania oraz bogaty pakiet przydatnych materiałów</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ============================================ -->
@if(isset($homepageTestimonials) && $homepageTestimonials->isNotEmpty())
<section class="py-5 bg-light" id="opinie-uczestnikow">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6 mx-auto text-center">
                <div class="badge bg-warning text-dark mb-2">Co mówią uczestnicy</div>
                <h2 class="display-5 fw-bold mb-3">Opinie <span class="text-primary">uczestników</span></h2>
                <p class="lead">Poznaj doświadczenia nauczycieli, którzy skorzystali z naszych szkoleń.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center" id="homepageTestimonialsGrid" data-aos="fade-up"
             data-total="{{ (int) ($homepageTestimonialsTotal ?? $homepageTestimonials->count()) }}"
             data-fragment-url="{{ route('fragments.homepage-testimonials') }}">
            @include('partials.homepage-testimonial-cards', [
                'testimonials' => $homepageTestimonials,
                'showTestimonialDate' => $showTestimonialDate ?? false,
                'showTestimonialCourseTopic' => $showTestimonialCourseTopic ?? false,
                'showTestimonialInstructor' => $showTestimonialInstructor ?? false,
            ])
        </div>

        @if(($homepageTestimonialsTotal ?? 0) > $homepageTestimonials->count())
            <div class="text-center mt-4" id="homepageTestimonialsMoreWrap">
                <button type="button" class="btn btn-outline-primary btn-lg px-4" id="homepageTestimonialsMoreBtn">
                    Pokaż więcej
                </button>
            </div>
        @endif
    </div>
</section>
@endif

<!-- ===== NEWSLETTER STRIP ======================================== -->
<section id="newsletter" class="py-5 bg-primary bg-gradient">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start text-white mb-4 mb-lg-0">
                <h2 class="h3 fw-bold mb-2">Zapisz się do newslettera</h2>
                <p class="mb-0">Otrzymuj informacje o nowościach i promocjach</p>
            </div>
            <div class="col-lg-6">
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="needs-validation">
                    @csrf
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Twój e-mail"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email">
                        <button type="submit" class="btn btn-warning px-4 flex-shrink-0">Zapisz się</button>
                    </div>
                    <div class="form-check mt-2 text-white text-start">
                        <input class="form-check-input @error('newsletter_consent') is-invalid @enderror"
                               type="checkbox"
                               name="newsletter_consent"
                               id="newsletter_consent"
                               value="1"
                               {{ old('newsletter_consent') ? 'checked' : '' }}
                               required>
                        <label class="form-check-label small" for="newsletter_consent">
                            Wyrażam zgodę na otrzymywanie newslettera z materiałami edukacyjnymi i informacjami o nowych usługach
                            (<a href="{{ route('rodo') }}" class="link-light link-underline-opacity-75">RODO</a>).
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ===== CONTACT FORM ============================================ -->
<section id="kontakt" class="py-5">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="badge bg-info text-white mb-2">Skontaktuj się z nami</div>
                <h2 class="display-5 fw-bold mb-4">Masz pytania?<br><span class="text-primary">Napisz do nas</span></h2>
                <p class="lead mb-4">Jesteśmy gotowi odpowiedzieć na wszystkie Twoje pytania dotyczące szkoleń, współpracy lub innych kwestii.</p>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-telephone text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Zadzwoń do nas</h6>
                        <p class="mb-0">+48 501 654 274</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-envelope text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="mb-0">kontakt@pnedu.pl</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-geo-alt text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Adres</h6>
                        <p class="mb-0">ul. A. Zamoyskiego 30/14, 09-320 Bieżuń</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="{{ route('contact.send') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold">Imię i nazwisko</label>
                                <input type="text" class="form-control form-control-lg border-0 bg-light" id="name" name="name" required>
                            </div>
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">Adres e-mail</label>
                                <input type="email" class="form-control form-control-lg border-0 bg-light" id="email" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label fw-semibold">Wiadomość</label>
                                <textarea class="form-control form-control-lg border-0 bg-light" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="consent" name="consent" required>
                                <label class="form-check-label" for="consent">Wyrażam zgodę na przetwarzanie danych osobowych zgodnie z polityką prywatności.</label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Wyślij wiadomość</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection

@push('styles')
<style>
    :root {
        --primary-color: #0d6efd;
        --primary-dark: #0b5ed7;
        --secondary-color: #6c757d;
        --success-color: #198754;
        --info-color: #0dcaf0;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --light-color: #f8f9fa;
        --dark-color: #212529;
    }

    body {
        font-family: 'Inter', sans-serif;
        color: #333;
    }

    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .featured-offer-summary.is-clamped {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        overflow: hidden;
    }

    .featured-offer-summary-toggle {
        color: var(--primary-color);
        text-decoration: none;
        line-height: 1;
    }

    .featured-offer-summary-toggle:hover,
    .featured-offer-summary-toggle:focus-visible {
        color: var(--primary-dark);
    }

    .featured-offer-summary-toggle .bi {
        font-size: 1.15rem;
    }

    .featured-offers-carousel {
        position: relative;
        padding: 0 2.75rem;
    }

    .featured-offers-carousel__viewport {
        overflow: hidden;
    }

    .featured-offers-carousel__track {
        display: flex;
        align-items: stretch;
        gap: 1.5rem;
        transition: transform 0.35s ease;
        will-change: transform;
    }

    .featured-offers-carousel__slide {
        flex: 0 0 100%;
        min-width: 0;
        display: flex;
    }

    .featured-offers-carousel__slide > .card {
        width: 100%;
    }

    @media (min-width: 768px) {
        .featured-offers-carousel__slide {
            flex-basis: calc((100% - 1.5rem) / 2);
        }
    }

    @media (min-width: 992px) {
        .featured-offers-carousel__slide {
            flex-basis: calc((100% - 3rem) / 3);
        }
    }

    .featured-offers-carousel__nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        width: 2.5rem;
        height: 2.5rem;
        border: 1px solid #dee2e6;
        border-radius: 999px;
        background: #fff;
        color: var(--primary-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.08);
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .featured-offers-carousel__nav:hover,
    .featured-offers-carousel__nav:focus-visible {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }

    .featured-offers-carousel__nav--prev {
        left: 0;
    }

    .featured-offers-carousel__nav--next {
        right: 0;
    }

    .featured-offers-carousel__nav .bi {
        font-size: 1.25rem;
        line-height: 1;
    }

    @media (max-width: 575.98px) {
        .featured-offers-carousel {
            padding: 0 2.25rem;
        }
    }

    .carousel-item {
        overflow: hidden;
    }

    .carousel-item img {
        object-fit: cover;
        object-position: center;
    }

    .carousel-fade .carousel-item {
        opacity: 0;
        transition-duration: .6s;
        transition-property: opacity;
    }

    .carousel-fade .carousel-item.active {
        opacity: 1;
    }

    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
        padding: 0.5em 1em;
    }

    .card {
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }

    .form-control {
        padding: 0.75rem 1rem;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }

    .btn {
        padding: 0.6rem 1.5rem;
        font-weight: 500;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-2px);
    }

    .rounded-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
    }

    /* Counters animation */
    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .counter {
        animation: countUp 1s forwards;
    }

    .live-stats-title {
        font-size: inherit;
        font-weight: inherit;
        line-height: inherit;
        margin-top: 0;
    }

    @media (prefers-reduced-motion: reduce) {
        .counter {
            animation: none;
        }
    }

    .cta-btn {
        transition: background 0.18s, color 0.18s, box-shadow 0.18s;
    }
    .cta-btn:hover, .cta-btn:focus {
        background: #e0a800 !important;
        color: #212529 !important;
        box-shadow: 0 2px 12px rgba(224,168,0,0.18);
    }
    .cta-btn:hover i, .cta-btn:focus i {
        transform: translateX(6px) scale(1.1);
        transition: transform 0.18s;
    }
    .cta-btn i {
        transition: transform 0.18s;
    }
    
    /* Style dla linku "Czytaj więcej" */
    .read-more-link {
        color: #1976d2;
        font-size: 0.95rem;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s ease, text-decoration 0.2s ease;
    }
    .read-more-link:hover {
        color: #0d47a1;
        text-decoration: underline;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({ 
        duration: 800, 
        once: true,
        offset: 100
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Count-up: HTML ma już prawdziwe wartości (SEO). Animacja od 0 tylko w viewport,
        // bez osobnego requestu; kończy zawsze na data-count-final ze SSR.
        const initLiveStatCounters = () => {
            const section = document.getElementById('homepage-statistics');
            if (!section) {
                return;
            }

            const counters = Array.from(section.querySelectorAll('.counter[data-count-to]'));
            if (counters.length === 0) {
                return;
            }

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const formatDuring = (value, decimals) => {
                if (decimals > 0) {
                    const rounded = Math.round(value * 10) / 10;
                    if (Math.abs(rounded - Math.round(rounded)) < 0.00001) {
                        return String(Math.round(rounded));
                    }

                    return rounded.toFixed(1);
                }

                return Math.round(value).toLocaleString('pl-PL').replace(/\u00a0/g, ' ');
            };

            const restoreFinal = (el) => {
                const finalText = el.getAttribute('data-count-final');
                if (finalText !== null && finalText !== '') {
                    el.textContent = finalText;
                }
            };

            const animateCounter = (el) => {
                if (el.dataset.countAnimated === '1') {
                    return;
                }
                el.dataset.countAnimated = '1';

                const target = parseFloat(el.getAttribute('data-count-to') || '');
                const decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10) || 0;
                if (!Number.isFinite(target)) {
                    restoreFinal(el);
                    return;
                }

                if (reduceMotion) {
                    restoreFinal(el);
                    return;
                }

                const duration = 1400;
                const start = performance.now();
                el.textContent = decimals > 0 ? formatDuring(0, decimals) : '0';

                const tick = (now) => {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = formatDuring(target * eased, decimals);
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        restoreFinal(el);
                    }
                };

                requestAnimationFrame(tick);
            };

            if (!('IntersectionObserver' in window)) {
                counters.forEach(animateCounter);
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    counters.forEach(animateCounter);
                    observer.disconnect();
                });
            }, { threshold: 0.35 });

            observer.observe(section);
        };

        initLiveStatCounters();

        const initFeaturedOfferSummaries = (root = document) => {
            root.querySelectorAll('[data-featured-offer-summary]').forEach((summary) => {
                if (summary.dataset.summaryBound === '1') {
                    return;
                }
                summary.dataset.summaryBound = '1';

                const toggle = summary.parentElement?.querySelector('[data-featured-offer-summary-toggle]');
                if (!toggle) {
                    return;
                }

                const syncToggleVisibility = () => {
                    if (summary.classList.contains('is-clamped') && summary.scrollHeight > summary.clientHeight + 1) {
                        toggle.classList.remove('d-none');
                    } else if (summary.classList.contains('is-clamped')) {
                        toggle.classList.add('d-none');
                    }
                };

                syncToggleVisibility();
                window.addEventListener('resize', syncToggleVisibility);

                toggle.addEventListener('click', () => {
                    const expanded = summary.classList.toggle('is-clamped') === false;
                    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                    toggle.setAttribute(
                        'aria-label',
                        expanded ? 'Zwiń opis szkolenia' : 'Pokaż pełny opis szkolenia'
                    );
                    const icon = toggle.querySelector('.bi');
                    if (icon) {
                        icon.classList.toggle('bi-chevron-down', !expanded);
                        icon.classList.toggle('bi-chevron-up', expanded);
                    }
                    const sr = toggle.querySelector('.visually-hidden');
                    if (sr) {
                        sr.textContent = expanded ? 'Zwiń opis' : 'Rozwiń opis';
                    }
                    if (!expanded) {
                        syncToggleVisibility();
                    }
                });
            });
        };

        initFeaturedOfferSummaries();

        document.querySelectorAll('[data-featured-offers-carousel]').forEach((carousel) => {
            const track = carousel.querySelector('[data-featured-offers-track]');
            const prevBtn = carousel.querySelector('[data-featured-offers-prev]');
            const nextBtn = carousel.querySelector('[data-featured-offers-next]');
            if (!track || !prevBtn || !nextBtn) {
                return;
            }

            let index = 0;
            let total = parseInt(carousel.dataset.total || '0', 10);
            let loaded = parseInt(carousel.dataset.loaded || '0', 10);
            const batchSize = parseInt(carousel.dataset.batchSize || '6', 10);
            const loadUrl = carousel.dataset.loadUrl || '';
            let loading = false;

            const slides = () => Array.from(track.querySelectorAll('.featured-offers-carousel__slide'));

            const visibleCount = () => {
                if (window.matchMedia('(min-width: 992px)').matches) {
                    return 3;
                }
                if (window.matchMedia('(min-width: 768px)').matches) {
                    return 2;
                }
                return 1;
            };

            const maxIndex = () => Math.max(0, slides().length - visibleCount());

            const update = () => {
                const currentSlides = slides();
                if (currentSlides.length === 0) {
                    prevBtn.classList.add('d-none');
                    nextBtn.classList.add('d-none');
                    return;
                }

                index = Math.min(index, maxIndex());
                const gap = parseFloat(getComputedStyle(track).gap) || 0;
                const slideWidth = currentSlides[0].getBoundingClientRect().width;
                const offset = index * (slideWidth + gap);
                track.style.transform = `translateX(-${offset}px)`;

                const canPrev = index > 0;
                const canNext = index < maxIndex() || loaded < total;
                prevBtn.classList.toggle('d-none', !canPrev);
                nextBtn.classList.toggle('d-none', !canNext);
                prevBtn.disabled = !canPrev || loading;
                nextBtn.disabled = !canNext || loading;
            };

            const loadMore = async () => {
                if (!loadUrl || loading || loaded >= total) {
                    return false;
                }

                loading = true;
                nextBtn.disabled = true;
                nextBtn.setAttribute('aria-busy', 'true');

                try {
                    const url = new URL(loadUrl, window.location.origin);
                    url.searchParams.set('offset', String(loaded));
                    url.searchParams.set('limit', String(batchSize));

                    const response = await fetch(url.toString(), {
                        headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    if (!response.ok) {
                        throw new Error('Nie udało się dociągnąć ofert.');
                    }

                    const headerTotal = response.headers.get('X-Featured-Offers-Total');
                    if (headerTotal !== null) {
                        total = parseInt(headerTotal, 10) || total;
                        carousel.dataset.total = String(total);
                    }

                    const html = await response.text();
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = html.trim();
                    const newSlides = Array.from(wrapper.querySelectorAll('.featured-offers-carousel__slide'));
                    if (newSlides.length === 0) {
                        loaded = total;
                        carousel.dataset.loaded = String(loaded);
                        return false;
                    }

                    newSlides.forEach((slide) => track.appendChild(slide));
                    loaded += newSlides.length;
                    carousel.dataset.loaded = String(loaded);
                    initFeaturedOfferSummaries(track);

                    return true;
                } catch (error) {
                    console.error(error);
                    return false;
                } finally {
                    loading = false;
                    nextBtn.removeAttribute('aria-busy');
                    update();
                }
            };

            prevBtn.addEventListener('click', () => {
                index = Math.max(0, index - 1);
                update();
            });

            nextBtn.addEventListener('click', async () => {
                if (index < maxIndex()) {
                    index += 1;
                    update();
                    return;
                }

                if (loaded < total) {
                    const fetched = await loadMore();
                    if (fetched || slides().length > visibleCount()) {
                        index = Math.min(index + 1, maxIndex());
                        update();
                    }
                }
            });

            window.addEventListener('resize', update);
            update();
        });

        // Initialize Bootstrap tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Enhanced carousel autoplay and transitions
    const heroCarousel = document.querySelector('#heroCarousel');
    if (heroCarousel) {
        const carousel = new bootstrap.Carousel(heroCarousel, {
            interval: 6000,
            pause: 'hover'
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (!targetElement) return;
            
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        });
    });

    // Opinie uczestników — dociąganie kolejnych kart
    (function () {
        const grid = document.getElementById('homepageTestimonialsGrid');
        const btn = document.getElementById('homepageTestimonialsMoreBtn');
        const wrap = document.getElementById('homepageTestimonialsMoreWrap');
        if (!grid || !btn || !wrap) return;

        const fragmentUrl = grid.dataset.fragmentUrl || '';
        let total = parseInt(grid.dataset.total || '0', 10) || 0;
        let loading = false;

        function shownIds() {
            return Array.from(grid.querySelectorAll('[data-testimonial-id]'))
                .map((el) => el.getAttribute('data-testimonial-id'))
                .filter(Boolean);
        }

        function syncButton() {
            if (shownIds().length >= total) {
                wrap.classList.add('d-none');
            }
        }

        btn.addEventListener('click', async function () {
            if (loading || !fragmentUrl) return;
            loading = true;
            btn.disabled = true;
            const prevLabel = btn.textContent;
            btn.textContent = 'Ładowanie…';

            try {
                const url = new URL(fragmentUrl, window.location.origin);
                url.searchParams.set('exclude', shownIds().join(','));
                url.searchParams.set('limit', '6');
                const res = await fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const html = await res.text();
                const headerTotal = res.headers.get('X-Testimonials-Total');
                if (headerTotal) total = parseInt(headerTotal, 10) || total;
                if (html.trim() !== '') {
                    grid.insertAdjacentHTML('beforeend', html);
                }
                syncButton();
            } catch (e) {
                btn.textContent = prevLabel;
                btn.disabled = false;
                loading = false;
                return;
            }

            btn.textContent = prevLabel;
            btn.disabled = false;
            loading = false;
            syncButton();
        });
    })();
</script>
@endpush