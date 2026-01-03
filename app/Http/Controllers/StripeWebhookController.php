<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Stripe\Webhook;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $donationId = $session->metadata->donation_id ?? null;

            if ($donationId) {
                Donation::where('id', $donationId)
                    ->where('status', '!=', 'paid') // اختياري
                    ->update([
                        'status'            => 'paid',
                        'payment_method'    => 'stripe',
                        'payment_reference' => $session->payment_intent ?? $session->id,
                    ]);
            }
        }

        return response('Webhook handled', Response::HTTP_OK);
    }
}