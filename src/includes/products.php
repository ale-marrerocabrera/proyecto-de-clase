<?php

$jsonFile = '../data/products.json';

function getProducts()
{
    global $jsonFile;
    if (!file_exists($jsonFile)) {
        file_put_contents($jsonFile, json_encode([]));
        return [];
    }
    $content = file_get_contents($jsonFile);
    return json_decode($content, true) ?: [];
}

function getProductName($product, $lang) {
    return $lang === 'en' ? $product['name_en'] : $product['name'];
}

function saveProducts($products)
{
    global $jsonFile;
    return file_put_contents($jsonFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function findProductById($id)
{
    $products = getProducts();
    foreach ($products as $index => $product) {
        if ($product['id'] == $id) {
            return ['product' => $product, 'index' => $index];
        }
    }
    return null;
}

function generateId()
{
    $products = getProducts();
    if (empty($products)) {
        return 1;
    }
    $maxId = max(array_column($products, 'id'));
    return $maxId + 1;
}

function getProductById($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}