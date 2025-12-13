<?php
require 'config.php';

if(isset($_GET['id'])){
    $bookingId = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE bookings SET is_paid=1 WHERE id=?");
    $stmt->execute([$bookingId]);
    echo "<h1>Payment successful!</h1>";
    echo "<p>Thank you for your payment. Your booking is confirmed.</p>";
    echo "<a href='index.php'>Go back to Home</a>";
}
?>
