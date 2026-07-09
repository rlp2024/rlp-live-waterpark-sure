<?php
session_start();
include_once 'db_connect.php';

// Check kung naka-login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    
    // 1. KUNIN ANG PANGALAN NG CASHIER (From Session)
    $cashier_name = $_SESSION['admin_fullname']; // Ito yung "Jeline Abasola" or "Mark Staff"
    
    // 2. UPDATE DATABASE
    // Set status = paid, save cashier name, save time
    $stmt = $pdo->prepare("
        UPDATE bookings 
        SET payment_status = 'paid', 
            cashier_name = ?, 
            paid_at = NOW() 
        WHERE booking_id = ?
    ");
    
    if ($stmt->execute([$cashier_name, $booking_id])) {
        // 3. REDIRECT SA RECEIPT PAGE (Imbes na bumalik agad)
        header("Location: print_receipt.php?booking_id=" . $booking_id);
        exit;
    } else {
        echo "Error updating record.";
    }
}
?>