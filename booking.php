<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['booking_date'] ?? '';
    $message = $_POST['message'] ?? '';

    if($name && $email && $service && $date){
        $stmt = $pdo->prepare("INSERT INTO bookings (full_name,email,service,booking_date,message) VALUES (?,?,?,?,?)");
        $success = $stmt->execute([$name,$email,$service,$date,$message]);
        if($success){
            // Get the last inserted ID
            $bookingId = $pdo->lastInsertId();
            echo json_encode(['success'=>true, 'id'=>$bookingId]);
        } else {
            echo json_encode(['success'=>false, 'error'=>'Failed to save booking']);
        }
    } else {
        echo json_encode(['success'=>false, 'error'=>'Missing required fields']);
    }
}
?>
