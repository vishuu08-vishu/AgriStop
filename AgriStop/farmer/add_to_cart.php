<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if ($product_id > 0 && $quantity > 0) {
        // Check if product exists and has enough stock
        $product = getProductById($pdo, $product_id);
        
        if ($product && $product['stock'] >= $quantity) {
            addToCart($product_id, $quantity);
            $_SESSION['success'] = 'Product added to cart successfully';
        } else {
            $_SESSION['error'] = 'Product not available or insufficient stock';
        }
    } else {
        $_SESSION['error'] = 'Invalid product or quantity';
    }
}

// Redirect back to previous page or market page
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'buy.php';
header("Location: $redirect");
exit();
?>