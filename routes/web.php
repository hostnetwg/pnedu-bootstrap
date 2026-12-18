<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExternalSurveyGateController;
use App\Http\Controllers\FreeCourseSignupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalDocumentController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OnlineCourseStorefrontController;
use App\Http\Controllers\ProductCheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SesNotificationWebhookController;
use App\Http\Controllers\TrainingOfferController;
use App\Http\Controllers\TrainingOfferInquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');

Route::get('/media/pneadm/{path}', [App\Http\Controllers\PneadmMediaController::class, 'show'])
    ->where('path', '.*')
    ->name('pneadm.media');

Route::post('/api/internal/cache/upcoming-courses', [App\Http\Controllers\Internal\PneduCacheInvalidationController::class, 'forgetUpcomingCourses'])
    ->middleware('internal.api')
    ->name('internal.cache.upcoming-courses');

Route::post('/api/internal/cache/survey-settings', [App\Http\Controllers\Internal\PneduCacheInvalidationController::class, 'forgetSurveySettings'])
    ->middleware('internal.api')
    ->name('internal.cache.survey-settings');

Route::post('/api/internal/form-orders/{id}/send-online-payment-recovery', [App\Http\Controllers\Internal\FormOrderOnlinePaymentRecoveryController::class, 'send'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.send-online-payment-recovery');

Route::get('/api/internal/form-orders/{id}/preview-online-payment-recovery', [App\Http\Controllers\Internal\FormOrderOnlinePaymentRecoveryController::class, 'preview'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.preview-online-payment-recovery');

Route::post('/api/internal/form-orders/{id}/fulfill-product', [App\Http\Controllers\Internal\ProductOrderFulfillmentController::class, 'fulfill'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.fulfill-product');

Route::post('/api/internal/form-orders/{id}/revoke-product', [App\Http\Controllers\Internal\ProductOrderFulfillmentController::class, 'revoke'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.revoke-product');

Route::get('/api/internal/form-orders/{id}/preview-product-access-email', [App\Http\Controllers\Internal\ProductOrderFulfillmentController::class, 'previewAccessEmail'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.preview-product-access-email');

Route::post('/api/internal/form-orders/{id}/resend-product-access-email', [App\Http\Controllers\Internal\ProductOrderFulfillmentController::class, 'resendAccessEmail'])
    ->middleware('internal.api')
    ->whereNumber('id')
    ->name('internal.form-orders.resend-product-access-email');

Route::get('/l/{campaign_code}', App\Http\Controllers\MarketingCampaignShortLinkController::class)
    ->where('campaign_code', '[A-Za-z0-9._-]+')
    ->middleware('throttle:180,1')
    ->name('marketing.short-link');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/fragments/featured-training-offers', [App\Http\Controllers\HomepageFragmentController::class, 'featuredTrainingOffers'])
    ->middleware('throttle:60,1')
    ->name('fragments.featured-training-offers');

Route::get('/fragments/homepage-testimonials', [App\Http\Controllers\HomepageFragmentController::class, 'homepageTestimonials'])
    ->middleware('throttle:60,1')
    ->name('fragments.homepage-testimonials');

// Bramka ankiet (link dla uczestników bez ujawniania adresu panelu administratora).
Route::get('/ankieta/{token}', [ExternalSurveyGateController::class, 'visit'])
    ->middleware('throttle:120,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.visit');
Route::post('/ankieta/{token}', [ExternalSurveyGateController::class, 'submit'])
    ->middleware('throttle:30,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.submit');
Route::get('/ankieta/{token}/rekomendacja', [ExternalSurveyGateController::class, 'recommend'])
    ->middleware('throttle:60,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.recommend');
Route::post('/ankieta/{token}/rekomendacja', [ExternalSurveyGateController::class, 'submitRecommendation'])
    ->middleware('throttle:20,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.recommend.submit');
Route::get('/ankieta/{token}/rekomendacja/pomin', [ExternalSurveyGateController::class, 'skipRecommendation'])
    ->middleware('throttle:60,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.recommend.skip');
Route::get('/ankieta/{token}/dziekujemy', [ExternalSurveyGateController::class, 'thanks'])
    ->middleware('throttle:60,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.thanks');
Route::get('/ankieta/{token}/juz-wypelniona', [ExternalSurveyGateController::class, 'already'])
    ->middleware('throttle:60,1')
    ->where('token', '[a-z0-9]+')
    ->name('survey.gate.already');

Route::get('/rodo', function () {
    return view('rodo');
})->name('rodo');
Route::get('/rodo-art-14', function () {
    return view('rodo-art-14');
})->name('rodo.art14');

Route::get('/regulamin', [LegalDocumentController::class, 'terms'])->name('regulamin');
Route::get('/regulamin/{version}', [LegalDocumentController::class, 'terms'])
    ->where('version', '\d{4}-\d{2}-\d{2}')
    ->name('regulamin.version');
Route::get('/regulamin/{version}.pdf', [LegalDocumentController::class, 'termsPdf'])
    ->where('version', '\d{4}-\d{2}-\d{2}')
    ->name('regulamin.pdf');
Route::get('/odstapienie-od-umowy', [LegalDocumentController::class, 'withdrawal'])
    ->name('withdrawal');
Route::get('/odstapienie-od-umowy/formularz.pdf', [LegalDocumentController::class, 'withdrawalPdf'])
    ->name('withdrawal.pdf');

Route::get('/po-szkoleniu', App\Http\Controllers\PostTrainingThankYouController::class)
    ->middleware('throttle:120,1')
    ->name('post-training.thank-you');

Route::get('/polityka-prywatnosci', function () {
    return view('polityka-prywatnosci');
})->name('polityka-prywatnosci');

// Blog: artykuły publikowane z panelu adm.pnedu.pl.
Route::get('/api/blog/new-count', [BlogController::class, 'newCount'])
    ->middleware('throttle:120,1')
    ->name('blog.new-count');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// O nas - Zespół
Route::get('/o-nas/zespol', [App\Http\Controllers\AboutController::class, 'team'])->name('about.team');

// O nas - Akredytacja MKO
Route::get('/o-nas/akredytacja-mko', [App\Http\Controllers\AboutController::class, 'accreditation'])
    ->name('about.accreditation');

// Szkolenia online LIVE
Route::get('/szkolenia-online-live', [App\Http\Controllers\CourseController::class, 'onlineLive'])
    ->name('courses.online-live');

// Szkolenia indywidualne
Route::get('/szkolenia-indywidualne', [App\Http\Controllers\CourseController::class, 'individualCourses'])
    ->name('courses.individual');

// Kursy nagrane dostępne do zakupu (oddzielnie od szkoleń terminowych).
Route::get('/kursy', [OnlineCourseStorefrontController::class, 'index'])
    ->name('online-courses.catalog.index');
Route::get('/kursy/{product:slug}/zapis', [FreeCourseSignupController::class, 'create'])
    ->name('online-courses.free-signup.create');
Route::post('/kursy/{product:slug}/zapis', [FreeCourseSignupController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('online-courses.free-signup.store');
Route::get('/kursy/{product:slug}/zamowienie', [ProductCheckoutController::class, 'create'])
    ->name('online-courses.checkout.create');
Route::get('/kursy/{product:slug}/zamowienie/{ident}', [ProductCheckoutController::class, 'edit'])
    ->name('online-courses.checkout.edit');
Route::post('/kursy/{product:slug}/zamowienie', [ProductCheckoutController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('online-courses.checkout.store');
Route::get('/kursy/{product:slug}', [OnlineCourseStorefrontController::class, 'show'])
    ->name('online-courses.catalog.show');
Route::get('/zamowienia-kursow/{ident}', [ProductCheckoutController::class, 'summary'])
    ->name('online-courses.checkout.summary');

// Szkolenia rad pedagogicznych - oferty bez ustalonego terminu
Route::get('/szkolenia-rad-pedagogicznych', [TrainingOfferController::class, 'pedagogicalCouncils'])
    ->name('training-offers.pedagogical-councils.index');
// Ogólne zapytanie PRZED trasą {slug}, żeby "zapytanie" nie było traktowane jako slug.
Route::get('/szkolenia-rad-pedagogicznych/zapytanie', [TrainingOfferInquiryController::class, 'create'])
    ->name('training-offers.pedagogical-councils.inquiry.general');
Route::post('/szkolenia-rad-pedagogicznych/zapytanie', [TrainingOfferInquiryController::class, 'storeGeneral'])
    ->middleware('throttle:5,1')
    ->name('training-offers.pedagogical-councils.inquiry.general.store');
Route::get('/szkolenia-rad-pedagogicznych/{slug}', [TrainingOfferController::class, 'showPedagogicalCouncilOffer'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->name('training-offers.pedagogical-councils.show');
Route::post('/szkolenia-rad-pedagogicznych/{slug}/zapytanie', [TrainingOfferInquiryController::class, 'store'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->middleware('throttle:5,1')
    ->name('training-offers.pedagogical-councils.inquiry.store');

// Bezpłatne szkolenia (TIK w pracy NAUCZYCIELA)
Route::get('/bezplatne/tik-w-pracy-nauczyciela', [App\Http\Controllers\CourseController::class, 'freeCourses'])
    ->name('courses.free');

// Bezpłatne szkolenia (Szkolny ADMINISTRATOR Office 365)
Route::get('/bezplatne/szkolny-administrator-office-365', [App\Http\Controllers\CourseController::class, 'office365Courses'])
    ->name('courses.office365');

// Bezpłatne szkolenia (Akademia Rodzica)
Route::get('/bezplatne/akademia-rodzica', [App\Http\Controllers\CourseController::class, 'parentAcademyCourses'])
    ->name('courses.parent-academy');

// Bezpłatne szkolenia (Akademia Dyrektora)
Route::get('/bezplatne/akademia-dyrektora', [App\Http\Controllers\CourseController::class, 'directorAcademyCourses'])
    ->name('courses.director-academy');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->middleware(\App\Http\Middleware\TrackArticlePageView::class)
    ->name('blog.show');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('trener')->name('trainer.')->group(function () {
    Route::post('/podglad/{instructor}', [App\Http\Controllers\TrainerImpersonationController::class, 'start'])
        ->whereNumber('instructor')
        ->name('preview.start');
    Route::post('/podglad/zakoncz', [App\Http\Controllers\TrainerImpersonationController::class, 'stop'])
        ->name('preview.stop');
});

Route::middleware(['auth', 'verified', 'trainer'])->prefix('trener')->name('trainer.')->group(function () {
    Route::get('/', [App\Http\Controllers\TrainerPortalController::class, 'index'])->name('index');
    Route::get('/kalendarz', [App\Http\Controllers\TrainerPortalController::class, 'calendar'])->name('calendar');
    Route::get('/powiadomienia', [App\Http\Controllers\TrainerPortalController::class, 'notifications'])->name('notifications');
    Route::get('/powiadomienia/{notification}', [App\Http\Controllers\TrainerPortalController::class, 'openNotification'])
        ->whereNumber('notification')
        ->name('notifications.open');
    Route::get('/zapytania/{case}', [App\Http\Controllers\TrainerPortalController::class, 'show'])
        ->whereNumber('case')
        ->name('cases.show');
    Route::get('/zapytania/{case}/kalendarz.ics', [App\Http\Controllers\TrainerPortalController::class, 'calendarIcs'])
        ->whereNumber('case')
        ->name('cases.calendar-ics');
    Route::post('/zapytania/{case}/termin', [App\Http\Controllers\TrainerPortalController::class, 'schedule'])
        ->whereNumber('case')
        ->name('cases.schedule');
    Route::post('/zapytania/{case}/rezygnacja', [App\Http\Controllers\TrainerPortalController::class, 'decline'])
        ->whereNumber('case')
        ->name('cases.decline');
});

Route::get('/dashboard/szkolenia', [App\Http\Controllers\DashboardController::class, 'szkolenia'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.szkolenia');

Route::get('/dashboard/fragments/aktualna-oferta', [App\Http\Controllers\DashboardFragmentController::class, 'aktualnaOferta'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.fragments.aktualna-oferta');

Route::get('/dashboard/fragments/szkolenia-list', [App\Http\Controllers\DashboardFragmentController::class, 'szkoleniaList'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.fragments.szkolenia-list');

Route::get('/dashboard/szkolenia/{participant}/wideo', [App\Http\Controllers\DashboardController::class, 'szkoleniaWideo'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.szkolenia.wideo');

Route::get('/dashboard/szkolenia/{participant}/transmisja', [App\Http\Controllers\DashboardController::class, 'szkoleniaTransmisja'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.szkolenia.transmisja');

Route::post('/dashboard/szkolenia/{participant}/transmisja/heartbeat', [App\Http\Controllers\DashboardController::class, 'szkoleniaTransmisjaHeartbeat'])
    ->middleware(['auth', 'verified', 'throttle:60,1'])
    ->name('dashboard.szkolenia.transmisja.heartbeat');

Route::post('/dashboard/szkolenia/{participant}/transmisja/leave', [App\Http\Controllers\DashboardController::class, 'szkoleniaTransmisjaLeave'])
    ->middleware(['auth', 'verified', 'throttle:60,1'])
    ->name('dashboard.szkolenia.transmisja.leave');

Route::get('/dashboard/szkolenia/{participant}/transmisja/meeting-status', [App\Http\Controllers\DashboardController::class, 'szkoleniaTransmisjaMeetingStatus'])
    ->middleware(['auth', 'verified', 'throttle:30,1'])
    ->name('dashboard.szkolenia.transmisja.meeting-status');

Route::post('/dashboard/szkolenia/{participant}/wideo/{video}/notatka', [App\Http\Controllers\DashboardController::class, 'saveTrainingVideoNote'])
    ->middleware(['auth', 'verified', 'throttle:60,1'])
    ->whereNumber('video')
    ->name('dashboard.szkolenia.wideo-note.save');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/zaswiadczenia', [App\Http\Controllers\CertificateController::class, 'dashboardCertificatesIndex'])
        ->name('dashboard.zaswiadczenia');
    Route::get('/dashboard/zaswiadczenia/{course}/download-with-redirect', [App\Http\Controllers\CertificateController::class, 'dashboardCertificateDownloadWithRedirectPage'])
        ->whereNumber('course')
        ->name('dashboard.zaswiadczenia.course.download-redirect');
    Route::get('/dashboard/zaswiadczenia/{course}/download', [App\Http\Controllers\CertificateController::class, 'dashboardCertificateDownload'])
        ->whereNumber('course')
        ->name('dashboard.zaswiadczenia.course.download');
    Route::post('/dashboard/zaswiadczenia/{course}', [App\Http\Controllers\CertificateController::class, 'dashboardSubmitBirth'])
        ->whereNumber('course')
        ->name('dashboard.zaswiadczenia.course.birth');
    Route::get('/dashboard/zaswiadczenia/{course}', [App\Http\Controllers\CertificateController::class, 'dashboardCertificateShow'])
        ->whereNumber('course')
        ->name('dashboard.zaswiadczenia.course');

    Route::get('/dashboard/kursy-online', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'index'])
        ->name('dashboard.online-courses.index');
    Route::post('/dashboard/kursy-online/oczekujace/{ident}/rezygnacja', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'resignPending'])
        ->middleware('throttle:10,1')
        ->name('dashboard.online-courses.pending.resign');
    Route::get('/dashboard/kursy-online/{enrollment}', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'show'])
        ->name('dashboard.online-courses.show');
    Route::get('/dashboard/kursy-online/{enrollment}/lekcje/{lesson}', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'lesson'])
        ->whereNumber('lesson')
        ->name('dashboard.online-courses.lesson');
    Route::post('/dashboard/kursy-online/{enrollment}/lekcje/{lesson}/ukonczenie', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'toggleLessonCompletion'])
        ->whereNumber('lesson')
        ->middleware('throttle:120,1')
        ->name('dashboard.online-courses.lesson-completion.toggle');
    Route::post('/dashboard/kursy-online/{enrollment}/lekcje/{lesson}/notatka', [App\Http\Controllers\DashboardOnlineCoursesController::class, 'saveLessonNote'])
        ->whereNumber('lesson')
        ->middleware('throttle:60,1')
        ->name('dashboard.online-courses.lesson-note.save');
    Route::post('/dashboard/kursy-online/{enrollment}/lekcje/{lesson}/zaswiadczenie', [App\Http\Controllers\OnlineCourseLessonCertificateController::class, 'submit'])
        ->whereNumber('lesson')
        ->middleware('throttle:30,1')
        ->name('dashboard.online-courses.lesson-certificate.submit');

    Route::get('/dashboard/kursy-online/{enrollment}/zaswiadczenie', [App\Http\Controllers\OnlineCourseCertificateController::class, 'show'])
        ->name('dashboard.online-courses.certificate.show');
    Route::post('/dashboard/kursy-online/{enrollment}/zaswiadczenie/profil', [App\Http\Controllers\OnlineCourseCertificateController::class, 'updateProfile'])
        ->name('dashboard.online-courses.certificate.profile');
    Route::get('/dashboard/kursy-online/{enrollment}/zaswiadczenie/pobierz', [App\Http\Controllers\OnlineCourseCertificateController::class, 'download'])
        ->name('dashboard.online-courses.certificate.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Handle contact form submissions from the welcome page
Route::post('/kontakt', [ContactController::class, 'send'])->name('contact.send');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:10,1')
    ->name('newsletter.subscribe');

Route::post('/webhooks/ses/notifications', SesNotificationWebhookController::class)
    ->middleware('throttle:120,1')
    ->name('webhooks.ses.notifications');

// Lookup uczestnika po e-mailu (musi być przed /courses/{id})
Route::get('/courses/participant-lookup-by-email', [App\Http\Controllers\CourseController::class, 'participantLookupByEmail'])->name('courses.participant-lookup');
Route::get('/courses/{id}/participant-email-availability', [App\Http\Controllers\CourseController::class, 'participantEmailAvailability'])
    ->middleware('throttle:60,1')
    ->name('courses.participant-email-availability');
Route::post('/courses/gus-lookup-by-nip', App\Http\Controllers\GusLookupController::class)
    ->middleware('throttle:20,1')
    ->name('courses.gus-lookup');
// Szczegóły szkolenia
Route::get('/courses/{id}', [App\Http\Controllers\CourseController::class, 'show'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':course_show')
    ->name('courses.show');
Route::post('/courses/{id}/register', [App\Http\Controllers\CourseController::class, 'register'])->name('courses.register');
// Płatność online
Route::get('/courses/{id}/pay-online', [App\Http\Controllers\CourseController::class, 'payOnline'])->name('payment.online');
Route::post('/courses/{id}/pay-online', [App\Http\Controllers\CourseController::class, 'storePayOnline'])->name('payment.online.store');

// PayU – webhook i return (CSRF exclude dla notify w bootstrap/app.php)
Route::post('/payment/payu/notify', [App\Http\Controllers\PaymentController::class, 'payuNotify'])->name('payment.payu.notify');
Route::get('/payment/payu/return', [App\Http\Controllers\PaymentController::class, 'payuReturn'])->name('payment.payu.return');

// PayNow – webhook i return (CSRF exclude dla notify w bootstrap/app.php)
Route::post('/payment/paynow/notify', [App\Http\Controllers\PaymentController::class, 'paynowNotify'])->name('payment.paynow.notify');
Route::get('/payment/paynow/return', [App\Http\Controllers\PaymentController::class, 'paynowReturn'])->name('payment.paynow.return');

// Strony po płatności
Route::get('/payment/success/{ident}', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/pending/{ident}', [App\Http\Controllers\PaymentController::class, 'pending'])->name('payment.pending');
Route::get('/orders/{ident}/retry-payment', [App\Http\Controllers\PaymentController::class, 'retryFormOrderPayment'])
    ->middleware('signed')
    ->name('orders.retry-payment');
Route::get('/orders/{ident}/convert-to-deferred', [App\Http\Controllers\PaymentController::class, 'showConvertToDeferred'])
    ->middleware('signed')
    ->name('orders.convert-to-deferred');
Route::post('/orders/{ident}/convert-to-deferred', [App\Http\Controllers\PaymentController::class, 'confirmConvertToDeferred'])
    ->middleware('signed')
    ->name('orders.convert-to-deferred.confirm');
// Zamówienie z odroczonym terminem
Route::get('/courses/{id}/deferred-order/test', [App\Http\Controllers\CourseController::class, 'deferredOrder'])->name('payment.deferred.test');
Route::get('/courses/{id}/deferred-order/edit/{ident}', [App\Http\Controllers\CourseController::class, 'deferredOrder'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':order_form')
    ->name('payment.deferred.edit');
Route::get('/courses/{id}/deferred-order', [App\Http\Controllers\CourseController::class, 'deferredOrder'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':order_form')
    ->name('payment.deferred');
Route::post('/courses/{id}/deferred-order', [App\Http\Controllers\CourseController::class, 'storeDeferredOrder'])->name('payment.deferred.store');

// Formularz zamówienia (główny)
Route::get('/courses/{id}/order-form/edit/{ident}', [App\Http\Controllers\CourseController::class, 'orderForm'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':order_form')
    ->name('payment.order-form.edit');
Route::get('/courses/{id}/order-form', [App\Http\Controllers\CourseController::class, 'orderForm'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':order_form')
    ->name('payment.order-form');
Route::post('/courses/{id}/order-form', [App\Http\Controllers\CourseController::class, 'storeOrderForm'])->name('payment.order-form.store');
Route::get('/courses/{id}/order-form-v2', [App\Http\Controllers\CourseController::class, 'orderFormV2'])
    ->middleware(\App\Http\Middleware\TrackCoursePageView::class.':order_form')
    ->name('payment.order-form-v2');
Route::post('/courses/{id}/order-form-v2', [App\Http\Controllers\CourseController::class, 'storeOrderFormV2'])
    ->name('payment.order-form-v2.store');

// Etap B1 — publiczny endpoint JS analityki (batch eventów formularza). Fail-silent, zawsze 204.
Route::post('/analytics/client-events', [App\Http\Controllers\Analytics\ClientEventController::class, 'store'])
    ->middleware('throttle:analytics-client-events')
    ->name('analytics.client-events.store');

// Podsumowanie i PDF zamówienia
Route::get('/orders/{ident}/summary', [App\Http\Controllers\CourseController::class, 'orderSummary'])->name('orders.summary');
Route::get('/orders/{ident}/pdf', [App\Http\Controllers\CourseController::class, 'orderPdf'])->name('orders.pdf');

// Rejestracja zaświadczenia (formularz po tokenie – zapis do participants w pneadm)
Route::middleware([
    \App\Http\Middleware\CacheCertificateRegistrationPage::class,
])->withoutMiddleware([
    \App\Http\Middleware\CaptureMarketingSource::class,
])->group(function () {
    Route::get('/certificate-registration/{token}', [App\Http\Controllers\CertificateRegistrationController::class, 'show'])->name('certificate-registration.show');
    Route::post('/certificate-registration/{token}', [App\Http\Controllers\CertificateRegistrationController::class, 'submit'])->name('certificate-registration.submit');
});

// Link szkoły do nagrania bez konta. Nie w sitemapie.
Route::withoutMiddleware([
    \App\Http\Middleware\CaptureMarketingSource::class,
])->group(function () {
    Route::get('/nagranie/{token}', [App\Http\Controllers\RecordingShareController::class, 'show'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('recording-share.show');
    Route::post('/nagranie/{token}', [App\Http\Controllers\RecordingShareController::class, 'unlock'])
        ->middleware('throttle:10,1')
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('recording-share.unlock');
    Route::post('/nagranie/{token}/odtworzenie', [App\Http\Controllers\RecordingShareController::class, 'play'])
        ->middleware('throttle:60,1')
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('recording-share.play');
});

// Dopisanie do nagrania po szkoleniu (link dla dyrektora, token).
Route::middleware('throttle:30,1')->withoutMiddleware([
    \App\Http\Middleware\CaptureMarketingSource::class,
])->group(function () {
    Route::get('/dostep-do-szkolenia/{token}', [App\Http\Controllers\RecordingEnrollmentController::class, 'show'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('recording-enrollment.show');
    Route::post('/dostep-do-szkolenia/{token}', [App\Http\Controllers\RecordingEnrollmentController::class, 'submit'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('recording-enrollment.submit');
});

// Sekretny live bez konta (zamknięte szkolenia). Nie w sitemapie / katalogu.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/live/{token}', [App\Http\Controllers\GuestLiveController::class, 'show'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('guest-live.show');
    Route::post('/live/{token}', [App\Http\Controllers\GuestLiveController::class, 'register'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('guest-live.register');
    Route::get('/live/{token}/meeting-status', [App\Http\Controllers\GuestLiveController::class, 'meetingStatus'])
        ->where('token', '[A-Za-z0-9]{32,64}')
        ->name('guest-live.meeting-status');
});

// Link szkoły do zaświadczeń jednego zakończonego szkolenia zamkniętego. Nie w sitemapie.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/szkolenie-zamkniete/zaswiadczenia/{token}', [App\Http\Controllers\ClosedTrainingSchoolCertificateController::class, 'show'])
        ->where('token', '[a-f0-9]{64}')
        ->name('closed-training-certificates.show');
    Route::get('/szkolenie-zamkniete/zaswiadczenia/{token}/{participant}/pobierz', [App\Http\Controllers\ClosedTrainingSchoolCertificateController::class, 'download'])
        ->where('token', '[a-f0-9]{64}')
        ->whereNumber('participant')
        ->name('closed-training-certificates.download');
    Route::post('/szkolenie-zamkniete/zaswiadczenia/{token}/uniewaznij', [App\Http\Controllers\ClosedTrainingSchoolCertificateController::class, 'revoke'])
        ->where('token', '[a-f0-9]{64}')
        ->name('closed-training-certificates.revoke');
});

// Link z tokenem – lista szkoleń i pobieranie zaświadczeń (bez logowania)
Route::get('/certificates/{token}', [App\Http\Controllers\CertificateController::class, 'showListByToken'])->name('certificates.list-by-token');
Route::get('/certificate/{token}/{course}', [App\Http\Controllers\CertificateController::class, 'showCertificateByToken'])->name('certificates.show-by-token');
Route::post('/certificate/{token}/{course}', [App\Http\Controllers\CertificateController::class, 'submitBirthDataByToken'])->name('certificates.submit-birth-data');
Route::get('/certificate/{token}/{course}/download-with-redirect', [App\Http\Controllers\CertificateController::class, 'downloadWithRedirectPage'])->name('certificates.download-with-redirect');
Route::get('/certificate/{token}/{course}/download', [App\Http\Controllers\CertificateController::class, 'downloadByToken'])->name('certificates.download-by-token');

// Generowanie zaświadczeń (tylko dla zalogowanych użytkowników)
Route::middleware(['auth', 'verified'])->group(function () {
    // Route z course_id (dla kompatybilności wstecznej)
    Route::get('/courses/{course}/certificate', [App\Http\Controllers\CertificateController::class, 'generate'])->name('certificates.generate');
    // Route z participant_id (bardziej precyzyjne, jak w pneadm-bootstrap)
    Route::get('/certificates/generate/{participant}', [App\Http\Controllers\CertificateController::class, 'generateByParticipant'])->name('certificates.generate.by-participant');
});
