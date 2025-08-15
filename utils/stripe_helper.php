<?php
require_once(__DIR__ . '/../vendor/autoload.php');

\Stripe\Stripe::setApiKey(''); // Replace with your secret key

function createCheckoutSession($serviceName, $servicePrice, $userId, $serviceId)
{
    return \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [
            [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $serviceName,
                    ],
                    'unit_amount' => $servicePrice * 100,
                ],
                'quantity' => 1,
            ]
        ],
        'mode' => 'payment',
        'success_url' => 'http://localhost:9000/pages/stripe/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'http://localhost:9000/pages/stripe/cancel.php?service_id=' . $serviceId,
        'metadata' => [
            'user_id' => $userId,
            'service_name' => $serviceName,
            'service_id' => $serviceId
        ]
    ]);
}

