<div class="text-center mb-4">
    <h1 class="h3 mb-2">{{ $headingTitle ?? 'Nagranie szkolenia' }}</h1>
    <p class="fs-5 fw-semibold mb-3">„{{ $courseTitle }}”</p>
    @if(($showAccessLine ?? true) && $schoolName !== '')
        <p class="mb-0 text-body-secondary">
            Dostęp do nagrania: <strong class="text-body">{{ $schoolName }}</strong>
            @if($expiresOn !== '')
                <span class="text-nowrap">(link wygasa: {{ $expiresOn }})</span>
            @endif
        </p>
    @endif
</div>
