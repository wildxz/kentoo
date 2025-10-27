<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['checkout_data'] = [
        'name' => $_POST['name'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address']
    ];
    
    header('Location: payment.php');
    exit;
}

header('Location: checkout.php');
exit;
