<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\Admin\AdminContactMessageController;

use App\Http\Controllers\Donor\DonorRegistrationController;
use App\Http\Controllers\Donor\DonorDashboardController;
use App\Http\Controllers\Donor\DonorSuggestionController;
use App\Http\Controllers\Donor\DonorFeedbackController;
use App\Http\Controllers\Donor\ProjectReviewController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminBeneficiaryRequestController;
use App\Http\Controllers\Admin\AdminBeneficiaryController;
use App\Http\Controllers\Admin\AdminPartnerController;
use App\Http\Controllers\Admin\AdminDonorInsightsController;
use App\Http\Controllers\Admin\AdminPartnerReportController;

use App\Http\Controllers\BeneficiaryRequestController;

use App\Http\Controllers\Partner\PartnerDashboardController;
use App\Http\Controllers\Partner\PartnerReportController;
use App\Http\Controllers\Partner\PartnerRegistrationController;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Donor\DonationController;

use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\ImpactController;
use Illuminate\Http\Request;



Route::post('/locale', function (Request $request) {
    $locale = $request->input('locale', 'ar');
    if (!in_array($locale, ['ar', 'en']))
        $locale = 'ar';

    session(['locale' => $locale]);

    return back()->withCookie(cookie()->forever('locale', $locale));
})->name('locale.switch');
/*
|--------------------------------------------------------------------------
| Public: الصفحة الرئيسية + صفحات عامة
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/donation-stats', [HomeController::class, 'donationStats'])
    ->name('donation.stats');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::view('/terms', 'terms')->name('terms');

/*
|--------------------------------------------------------------------------
| Auth Choice
|--------------------------------------------------------------------------
*/
Route::get('/choose-login', fn() => view('auth.choice'))->name('auth.choice');

/*
|--------------------------------------------------------------------------
| Dashboard Redirect (Breeze) – حسب الدور
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user)
        return redirect()->route('home');

    if ($user->hasRole('admin'))
        return redirect()->route('admin.dashboard');
    if ($user->hasRole('donor'))
        return redirect()->route('donor.dashboard');
    if ($user->hasRole('partner'))
        return redirect()->route('partners.dashboard');

    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Donor: تسجيل + لوحة المتبرع
|--------------------------------------------------------------------------
*/
Route::prefix('donor')->name('donor.')->group(function () {

    // تسجيل متبرع جديد (Guest)
    Route::middleware('guest')->group(function () {
        Route::get('/register', [DonorRegistrationController::class, 'create'])->name('register');
        Route::post('/register', [DonorRegistrationController::class, 'store'])->name('register.store');
    });

    // لوحة المتبرع (Auth + role:donor)
    Route::middleware(['auth', 'role:donor'])->group(function () {
        Route::get('/dashboard', [DonorDashboardController::class, 'index'])->name('dashboard');
    });
});

/*
|--------------------------------------------------------------------------
| Beneficiary Request (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/need-help', [BeneficiaryRequestController::class, 'create'])
        ->name('beneficiary.request.create');

    Route::post('/need-help', [BeneficiaryRequestController::class, 'store'])
        ->name('beneficiary.request.store');

    Route::get('/need-help/thank-you', [BeneficiaryRequestController::class, 'thankyou'])
        ->name('beneficiary.request.thankyou');
});

// تتبع حالة الطلب (مفتوح للجميع)
Route::get('/need-help/track', [BeneficiaryRequestController::class, 'trackForm'])
    ->name('beneficiary.request.track');

Route::post('/need-help/track', [BeneficiaryRequestController::class, 'trackSearch'])
    ->name('beneficiary.request.track.search');

/*
|--------------------------------------------------------------------------
| Public: المشاريع + الأثر
|--------------------------------------------------------------------------
*/
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');

/*
|--------------------------------------------------------------------------
| Donations (Auth + role:donor)
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'role:donor'])->group(function () {

    Route::get('/donations/create/{project}', [DonationController::class, 'create'])
        ->name('donations.create');

    Route::post('/donations', [DonationController::class, 'store'])
        ->name('donations.store');

    Route::get('/donations/success', [DonationController::class, 'success'])
        ->name('donations.success');

    Route::get('/donations/{donation}/cancel', [DonationController::class, 'cancel'])
        ->name('donations.cancel');

    Route::get('/donations/cancel', [DonationController::class, 'cancelFallback'])
        ->name('donations.cancel.fallback');

    Route::post('/donations/stripe/checkout', [StripeCheckoutController::class, 'checkout'])
        ->name('donations.stripe.checkout');

    // ✅ جديد: اقتراحات المتبرع
    Route::post('/donor/suggestions', [DonorSuggestionController::class, 'store'])
        ->name('donor.suggestions.store');

    // ✅ جديد: تقييم مشروع
    Route::post('/donor/reviews', [ProjectReviewController::class, 'store'])
        ->name('donor.reviews.store');

    // ✅ جديد: Feedback (التقييم العام للوحة)
    Route::post('/donor/feedback', [DonorFeedbackController::class, 'store'])
        ->name('donor.feedback.store');
});

/*
|--------------------------------------------------------------------------
| Stripe Webhook (بدون auth)
|--------------------------------------------------------------------------
*/
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->name('stripe.webhook');

/*
|--------------------------------------------------------------------------
| Admin: لوحة التحكم (Auth + role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Projects
        Route::resource('projects', AdminProjectController::class)->except('show');

        // Beneficiary Requests
        Route::get('/beneficiary-requests', [AdminBeneficiaryRequestController::class, 'index'])
            ->name('beneficiary_requests.index');

        Route::get('/beneficiary-requests/{beneficiaryRequest}', [AdminBeneficiaryRequestController::class, 'show'])
            ->name('beneficiary_requests.show');

        // ✅ جديد: تحت المراجعة
        Route::post('/beneficiary-requests/{beneficiaryRequest}/review', [AdminBeneficiaryRequestController::class, 'review'])
            ->name('beneficiary_requests.review');

        Route::post('/beneficiary-requests/{beneficiaryRequest}/approve', [AdminBeneficiaryRequestController::class, 'approve'])
            ->name('beneficiary_requests.approve');

        Route::post('/beneficiary-requests/{beneficiaryRequest}/reject', [AdminBeneficiaryRequestController::class, 'reject'])
            ->name('beneficiary_requests.reject');

        // Beneficiaries
        Route::get('/beneficiaries', [AdminBeneficiaryController::class, 'index'])->name('beneficiaries.index');
        Route::get('/beneficiaries/{beneficiary}', [AdminBeneficiaryController::class, 'show'])->name('beneficiaries.show');

        // Partners
        Route::resource('partners', AdminPartnerController::class)->except('show');
        Route::post('/partners/{partner}/approve', [AdminPartnerController::class, 'approve'])->name('partners.approve');
        Route::post('/partners/{partner}/reject', [AdminPartnerController::class, 'reject'])->name('partners.reject');

        // Partner Reports
        Route::get('/partner-reports', [AdminPartnerReportController::class, 'index'])->name('partner_reports.index');
        Route::get('/partner-reports/{report}', [AdminPartnerReportController::class, 'show'])->name('partner_reports.show');
        Route::post('/partner-reports/{report}/approve', [AdminPartnerReportController::class, 'approve'])->name('partner_reports.approve');
        Route::post('/partner-reports/{report}/reject', [AdminPartnerReportController::class, 'reject'])->name('partner_reports.reject');

        // Contact Messages
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])
            ->name('contact_messages.index');

        Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])
            ->name('contact_messages.show');

        Route::patch('/contact-messages/{contactMessage}/status', [AdminContactMessageController::class, 'updateStatus'])
            ->name('contact_messages.status');

        Route::post('/contact-messages/{contactMessage}/reply', [AdminContactMessageController::class, 'reply'])
            ->name('contact_messages.reply');

        Route::get('/donor-insights', [AdminDonorInsightsController::class, 'index'])
            ->name('donor_insights.index');

        Route::patch('/donor-insights/suggestions/{suggestion}/status', [AdminDonorInsightsController::class, 'updateSuggestionStatus'])
            ->name('donor_insights.suggestions.status');

        Route::patch('/donor-suggestions/{suggestion}/status',[AdminDonorInsightsController::class, 'updateStatus']
        )->name('donor_suggestions.status');
    });

/*
|--------------------------------------------------------------------------
| Partners: تسجيل + لوحة الشريك
|--------------------------------------------------------------------------
*/
Route::prefix('partners')->name('partners.')->group(function () {

    // تسجيل شريك عمل جديد (Guest)
    Route::middleware('guest')->group(function () {
        Route::get('/register', [PartnerRegistrationController::class, 'create'])->name('register');
        Route::post('/register', [PartnerRegistrationController::class, 'store'])->name('register.store');
        Route::get('/register/thankyou', [PartnerRegistrationController::class, 'thankyou'])->name('register.thankyou');
    });

    // لوحة الشريك والتقارير (Auth + role:partner)
    Route::middleware(['auth', 'role:partner'])->group(function () {
        Route::get('/dashboard', [PartnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reports', [PartnerReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [PartnerReportController::class, 'create'])->name('reports.create');
        Route::post('/reports', [PartnerReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/{report}', [PartnerReportController::class, 'show'])->name('reports.show');
    });
});

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';