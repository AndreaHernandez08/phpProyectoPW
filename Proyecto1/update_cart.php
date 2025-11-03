<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$qtys = isset($_POST['qty']) && is_array($_POST['qty']) ? $_POST['qty'] : [];
foreach ($qtys as $id => $q) {
    $q = intval($q);
    if ($q <= 0) {
        // eliminar
        unset($_SESSION['cart'][$id]);
    } else {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $q;
        }
    }
}

header('Location: cart.php');
exit;
