<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DonationType;
use App\Models\Donor;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeCheckoutSession;

class DonationController extends Controller
{
    /**
     * عرض فورم التبرّع لمشروع معيّن.
     */
    public function create(Project $project)
    {
        $user = Auth::user();
        $donor = Donor::where('user_id', $user->id)->firstOrFail();
        $donationTypes = DonationType::orderBy('name')->get();

        return view('donations.create', [
            'project' => $project,
            'donor' => $donor,
            'donationTypes' => $donationTypes,
        ]);
    }

    /**
     * حفظ التبرّع + (Stripe Checkout عند الدفع الدولي).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $donor = Donor::where('user_id', $user->id)->firstOrFail();

        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'donation_type_id' => ['nullable', 'exists:donation_types,id'],
            'amount' => ['required', 'numeric', 'min:1'],

            // الجديد
            'payment_method' => ['required', 'in:local_wallet,international'],

            // محافظ محلية
            'wallet_provider' => ['nullable', 'in:jib,onecash,kuraimi,other'],
            'wallet_phone' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:255'],

            // دولي
            'gateway' => ['nullable', 'in:stripe,paypal,other'],
        ]);

        // قواعد إضافية حسب طريقة الدفع
        if ($data['payment_method'] === 'local_wallet') {
            $request->validate([
                'wallet_provider' => ['required', 'in:jib,onecash,kuraimi,other'],
                'payment_reference' => ['required', 'string', 'max:255'],
            ]);
        }

        if ($data['payment_method'] === 'international') {
            $request->validate([
                'gateway' => ['required', 'in:stripe'],
            ]);
        }

        // إنشاء سجل التبرع أولا
        $donation = Donation::create([
            'donor_id' => $donor->id,
            'project_id' => $data['project_id'],
            'donation_type_id' => $data['donation_type_id'] ?? null,
            'amount' => $data['amount'],
            'is_recurring' => false,

            // الحالة: بانتظار الدفع
            'status' => 'pending_payment',

            // الدفع
            'payment_method' => $data['payment_method'],
            'gateway' => $data['payment_method'] === 'international' ? ($data['gateway'] ?? null) : null,

            // المحافظ
            'wallet_provider' => $data['payment_method'] === 'local_wallet' ? ($data['wallet_provider'] ?? null) : null,
            'wallet_phone' => $data['payment_method'] === 'local_wallet' ? ($data['wallet_phone'] ?? null) : null,
            'payment_reference' => $data['payment_method'] === 'local_wallet' ? ($data['payment_reference'] ?? null) : null,

            'donation_date' => now(),
        ]);

        /**
         * Stripe Checkout (عند الدفع الدولي)
         */
        if ($data['payment_method'] === 'international' && ($data['gateway'] ?? null) === 'stripe') {

            Stripe::setApiKey(config('services.stripe.secret'));

            $amountInCents = (int) round($donation->amount * 100);

            $session = StripeCheckoutSession::create([
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'quantity' => 1,
                        'price_data' => [
                            'currency' => 'usd',
                            'unit_amount' => $amountInCents,
                            'product_data' => [
                                'name' => 'تبرع لمشروع: ' . ($donation->project?->name ?? 'مشروع'),
                            ],
                        ],
                    ]
                ],

                'metadata' => [
                    'donation_id' => (string) $donation->id,
                    'project_id' => (string) $donation->project_id,
                    'donor_id' => (string) $donation->donor_id,
                ],

                // ✅ تعديل بسيط: نضيف session_id في الرجوع
                'success_url' => route('donations.success', ['donation' => $donation->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('donations.cancel', ['donation' => $donation->id]),
            ]);

            // خزّن session id
            $donation->update([
                'stripe_session_id' => $session->id,
            ]);

            return redirect()->away($session->url);
        }

        // إذا محفظة محلية: يرجع للوحة المتبرع مباشرة
        return redirect()
            ->route('donor.dashboard')
            ->with('success', 'تم تسجيل تبرعك. الرجاء إتمام التحويل بالمحفظة وإدخال رقم العملية، وسيتم التحقق من قبل الإدارة.');
    }

    /**
     * صفحة نجاح (بعد رجوع المستخدم من Stripe)
     * ✅ هنا نؤكد التبرع مباشرة (حل سريع بدون webhook)
     */
    public function success(Request $request, Donation $donation)
    {
        $sessionId = $request->query('session_id');

        // تحديث فقط لو لسه مش مدفوع
        if ($donation->status !== 'paid') {
            $donation->update([
                'status' => 'paid',
                'paid_at' => now(),
                'stripe_session_id' => $sessionId ?: $donation->stripe_session_id,
            ]);
        }

        return redirect()
            ->route('donor.dashboard')
            ->with('success', 'تم تأكيد التبرع بنجاح. شكراً لك!');
    }

    /**
     * صفحة إلغاء
     */
    public function cancel(Donation $donation)
    {
        // إذا ما فيه مشروع مرتبط، رجّعه للمشاريع بدل error 500
        if (!$donation->project_id) {
            return redirect()
                ->route('projects.index')
                ->with('error', 'تم إلغاء عملية الدفع، لكن التبرع لا يحتوي مشروع مرتبط.');
        }

        return redirect()
            ->route('donations.create', ['project' => $donation->project_id])
            ->with('error', 'تم إلغاء عملية الدفع، يمكنك المحاولة مرة أخرى');
    }
    public function cancelFallback()
    {
        return redirect()
            ->route('projects.index')
            ->with('error', 'تم إلغاء عملية الدفع.');
    }
}