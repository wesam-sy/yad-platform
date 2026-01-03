<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StripeCheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();

        // تحقق من البيانات
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'donation_type_id' => ['nullable', 'exists:donation_types,id'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        // تأكد أن عند المستخدم سجل donor
        $donorId = optional($user->donor)->id;
        abort_if(!$donorId, 403, 'Donor profile not found for this user.');

        // Stripe Secret
        Stripe::setApiKey(config('services.stripe.secret'));

        return DB::transaction(function () use ($user, $donorId, $data) {

            // 1) أنشئ سجل التبرع Pending قبل تحويل Stripe (أفضل ممارسة للتتبع)
            $donation = Donation::create([
                'donor_id' => $donorId,
                'project_id' => $data['project_id'],
                'donation_type_id' => $data['donation_type_id'] ?? null,
                'amount' => $data['amount'],
                'is_recurring' => false,
                'status' => 'pending_payment',
                'payment_method' => 'stripe',
                'payment_reference' => null, // سنملأها لاحقًا
                'donation_date' => now(),
            ]);

            // 2) Checkout Session
            $session = StripeSession::create([
                'mode' => 'payment',

                // يعطي نص Donate في الزر (مناسب للتبرعات)
                'submit_type' => 'donate',

                // لو خليتها card فقط تمام، ويمكن لاحقاً توسع
                'payment_method_types' => ['card'],

                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'تبرع لمشروع رقم #' . $donation->project_id,
                            ],
                            'unit_amount' => (int) round($donation->amount * 100),
                        ],
                        'quantity' => 1,
                    ]
                ],

                // مفيد جداً في webhook لمعرفة السجل
                'metadata' => [
                    'donation_id' => (string) $donation->id,
                    'project_id' => (string) $donation->project_id,
                    'donor_id' => (string) $donation->donor_id,
                ],

                // يملأ الإيميل في Checkout
                'customer_email' => $user->email,

                // العودة بعد الدفع/الإلغاء
                'success_url' => route('donations.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('donations.cancel', ['donation' => $donation->id]),
            ]);

            // 3) خزّن session id للربط لاحقًا (مرجع دفع)
            $donation->update([
                'payment_reference' => $session->id,
            ]);

            return redirect()->away($session->url);
        });
    }
}