<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\Transaction;
use PayPal\Api\Payer;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Details;
use PayPal\Api\Amount;
use PayPal\Api\Item;
use PayPal\Api\ItemList;

class paypals implements PaymentGatewayInterface
{
    protected $apiContext;

    public function __construct()
    {
        $clientId = env('PAYPAL_CLIENT_ID');
        $clientSecret = env('PAYPAL_SECRET');
        $mode = env('PAYPAL_MODE', 'sandbox');  // Default to 'sandbox' if not specified

        // Check if credentials are set correctly
        if (empty($clientId) || empty($clientSecret)) {
            throw new \Exception('PayPal client credentials are missing.');
        }

        $this->apiContext = new ApiContext(
            new OAuthTokenCredential($clientId, $clientSecret)
        );

        // Set the mode (sandbox or live)
        $this->apiContext->setConfig([
            'mode' => $mode,
        ]);
    }

    public function charge(float $amount, array $paymentDetails): array
    {
        $payer = new Payer();
        $payer->setPaymentMethod("paypal");

        $item1 = new Item();
        $item1->setName('Item Name')
            ->setCurrency('USD')
            ->setQuantity(1)
            ->setPrice($amount);

        $itemList = new ItemList();
        $itemList->setItems([$item1]);

        $details = new Details();
        $details->setSubtotal($amount);

        // Corrected the Amount object variable
        $paymentAmount = new Amount();  // Use a different variable name
        $paymentAmount->setCurrency("USD")
            ->setTotal($amount)  // Use the float value here
            ->setDetails($details);

        $transaction = new Transaction();
        $transaction->setAmount($paymentAmount)  // Use $paymentAmount here
            ->setItemList($itemList)
            ->setDescription("Payment description");

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(route('payment.success'))
            ->setCancelUrl(route('payment.cancel'));

        $payment = new Payment();
        $payment->setIntent("sale")
            ->setPayer($payer)
            ->setTransactions([$transaction])
            ->setRedirectUrls($redirectUrls);
        try {
            $payment->create($this->apiContext);
        } catch (\Exception $ex) {
            return ['error' => 'Payment creation failed. Please try again later.'];
        }

        return ['approval_url' => $payment->getApprovalLink()];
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
