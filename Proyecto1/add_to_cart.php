<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0.0;
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;
$image = isset($_POST['image']) ? trim($_POST['image']) : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
// Validación de datos mínimos
if ($id === '' || $name === '' || $price <= 0 || $qty <= 0) {
    // datos inválidos
    header('Location: index.php');
    exit;
}

// Asegurar carrito
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Añadir o actualizar ítem (solo una vez)
if (isset($_SESSION['cart'][$id])) {
    // sumar cantidad
    $_SESSION['cart'][$id]['qty'] += $qty;

    // actualizar imagen/categoría si vienen nuevas
    if (!empty($image)) {
        $_SESSION['cart'][$id]['image'] = $image;
    }
    if (!empty($category)) {
        $_SESSION['cart'][$id]['category'] = $category;
    }
} else {
    $_SESSION['cart'][$id] = [
        'name' => $name,
        'price' => $price,
        'qty' => $qty,
        'image' => $image,
        'category' => $category,
    ];
}

// Recalcular total
$total_qty = 0;
foreach ($_SESSION['cart'] as $it) {
    $total_qty += isset($it['qty']) ? (int)$it['qty'] : 0;
}

// Guardar mensaje flash
$_SESSION['flash_cart'] = [
    'message' => "Producto agregado: {$name}",
    'item_id' => $id,
    'name' => $name,
    'image' => $image,
    'price' => $price,
    'total_qty' => $total_qty,
];

// Redirigir a la página anterior o al index
$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header('Location: ' . $back);
exit;

