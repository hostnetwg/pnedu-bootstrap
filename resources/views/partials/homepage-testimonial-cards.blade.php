@php
    $showTestimonialDate = (bool) ($showTestimonialDate ?? false);
    $showTestimonialCourseTopic = (bool) ($showTestimonialCourseTopic ?? false);
    $showTestimonialInstructor = (bool) ($showTestimonialInstructor ?? false);
@endphp
@foreach($testimonials as $testimonial)
    @php
        $courseTopic = $showTestimonialCourseTopic ? $testimonial->homepageCourseTopic() : '';
        $instructorName = $showTestimonialInstructor ? $testimonial->homepageInstructorName() : '';
        $instructorLabel = $instructorName !== '' ? $testimonial->homepageInstructorLabel() : '';
        $hasCourseMeta = $courseTopic !== '' || $instructorName !== '';
    @endphp
    <div class="col-md-5" data-testimonial-id="{{ $testimonial->id }}">
        <div class="card border-0 shadow h-100 p-4">
            <div class="d-flex mb-4">
                @php $stars = max(1, min(5, (int) ($testimonial->rating ?? 5))); @endphp
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi bi-star{{ $i <= $stars ? '-fill' : '' }} text-warning{{ $i < 5 ? ' me-1' : '' }}"></i>
                @endfor
            </div>
            <p class="fs-5 {{ $hasCourseMeta ? 'mb-3' : 'mb-4' }}">„{{ $testimonial->quote }}”</p>
            @if($hasCourseMeta)
                <div class="rounded-3 bg-light px-3 py-2 mb-4 small">
                    @if($courseTopic !== '')
                        <div class="d-flex gap-2 {{ $instructorName !== '' ? 'mb-2' : '' }}">
                            <i class="bi bi-journal-text text-primary flex-shrink-0" aria-hidden="true"></i>
                            <div class="min-w-0">
                                <div class="text-uppercase text-muted fw-semibold" style="font-size:.68rem;letter-spacing:.04em;">Temat szkolenia</div>
                                <div class="fw-semibold text-body text-break">{{ $courseTopic }}</div>
                            </div>
                        </div>
                    @endif
                    @if($instructorName !== '')
                        <div class="d-flex gap-2">
                            <i class="bi bi-person text-primary flex-shrink-0" aria-hidden="true"></i>
                            <div class="min-w-0">
                                <div class="text-uppercase text-muted fw-semibold" style="font-size:.68rem;letter-spacing:.04em;">{{ $instructorLabel }}</div>
                                <div class="fw-semibold text-body text-break">{{ $instructorName }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
            <div class="d-flex align-items-center mt-auto">
                @if($testimonial->hasAvatar())
                    <img src="{{ $testimonial->avatarUrl() }}" alt="{{ $testimonial->author_name }}"
                         class="rounded-circle me-3" width="70" height="70" style="object-fit:cover;background:#eef2f6;">
                @else
                    <div class="rounded-circle me-3 d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:70px;height:70px;background:#6c757d;font-size:.95rem;"
                         aria-hidden="true">{{ $testimonial->initials() }}</div>
                @endif
                <div>
                    <h6 class="fw-bold mb-1">{{ $testimonial->author_name }}</h6>
                    @if($testimonial->subtitle() !== '')
                        <small class="text-muted d-block">{{ $testimonial->subtitle() }}</small>
                    @endif
                    @if($showTestimonialDate && $testimonial->created_at)
                        <small class="text-muted">{{ $testimonial->created_at->timezone('Europe/Warsaw')->format('d.m.Y') }}</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach
