<?php

session_start();

$lang = isset($_COOKIE['language']) ? $_COOKIE['language'] : 'es';
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

if (!in_array($lang, ['es', 'en'])) {
    $lang = 'es';
}

if (!in_array($theme, ['light', 'dark'])) {
    $theme = 'light';
}

require_once "lang.php";
include_once "products.php";

function isAdmin()
{
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

function getUsername()
{
    return $_SESSION['username'] ?? '';
}

function isLoggedIn()
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function getCart()
{
    if (isset($_COOKIE['cart'])) {
        return json_decode($_COOKIE['cart'], true) ?? [];
    }
    return [];
}

function getCartTotal()
{
    global $products;
    $cart = getCart();
    $total = 0;

    foreach ($cart as $productId => $quantity) {
        $product = getProductById($productId);
        if ($product) {
            $total += $product['precio'] * $quantity;
        }
    }

    return $total;
}

function getCartCount()
{
    $cart = getCart();
    return array_sum($cart);
}
