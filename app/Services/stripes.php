<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class stripes implements PaymentGatewayInterface
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
    }

    public function charge(float $amount, array $paymentDetails): array
    {
        $paymentMethodId = $paymentDetails['payment_method_id'];

        try {
            // Create a PaymentIntent with automatic payment methods enabled
            $paymentIntent = PaymentIntent::create([
                'amount' => $amount * 100, // Amount in cents
                'currency' => 'usd',
                'payment_method' => $paymentMethodId,
                'confirm' => true,
                'automatic_payment_methods' => ['enabled' => true],
                'metadata' => [
                    'integration_check' => 'accept_a_payment',
                ],
                'return_url' => $paymentDetails['return_url'],
            ]);

            // Check if the payment requires additional action (e.g., 3D Secure)
            if ($paymentIntent->status === 'requires_action' || $paymentIntent->status === 'requires_source_action') {
                return [
                    'requires_action' => true,
                    'payment_intent_client_secret' => $paymentIntent->client_secret
                ];
            }

            // Return successful payment information
            return [
                'status' => 'success',
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $amount,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function refund(string $transactionId, float $amount): array
    {
        // Implement refund logic here
        return ['status' => 'Refunded'];
    }

    public function getTransactionStatus(string $transactionId): array
    {
        // Implement transaction status retrieval here
        return ['status' => 'Completed'];
    }
}
