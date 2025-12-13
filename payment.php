<?php
require 'config.php';
require 'vendor/autoload.php'; // Stripe SDK

\Stripe\Stripe::setApiKey('sk_test_YOUR_SECRET_KEY'); // Replace with your Stripe Secret Key

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bookingId = $_POST['booking_id'];
    // Fetch booking from DB
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();

    if(!$booking){
        echo json_encode(['error'=>'Booking not found']);
        exit;
    }

    // Map service to amount in cents
    $servicePrices = [
        'Residential Cleaning - $30'=>3000,
        'Office Cleaning - $50'=>5000,
        'Carpet & Sofa - $40'=>4000
    ];
    $amount = $servicePrices[$booking['service']] ?? 3000;

    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => $booking['service'],
                ],
                'unit_amount' => $amount,
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => 'https://yourdomain.com/payment-success.php?id='.$bookingId,
        'cancel_url' => 'https://yourdomain.com/',
    ]);

    echo json_encode(['id' => $checkout_session->id]);
}
?>
