<?php
include_once "../data/database_connection.php";
$jsonFile = '../data/products.json';

function getProducts()
{
    $database = new Database();
    $conn = $database->getConexion();
    $sql = "SELECT * FROM productos";
    $result = $conn->query($sql);
    $productos = [];

    if ($result && $result->num_rows > 0) {
        while ($fila = $result->fetch_assoc()) {
            $productos[] = $fila;
        }
    }

    $database->cerrarConexion();
    return $productos;
}

function getProductName($productId, $lang)
{
    $database = new Database();
    $conn = $database->getConexion();

    $sql = "SELECT nombre, nombre_en FROM productos WHERE id = " . $productId;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    $nombre = null;

    if ($result && $result->num_rows > 0) {
        $fila = $result->fetch_assoc();
        $nombre = ($lang === 'en') ? $fila['nombre_en'] : $fila['nombre'];
    }

    $stmt->close();
    $database->cerrarConexion();

    return $nombre;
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

function getProductById($id)
{
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function deleteProduct($id)
{
    $database = new Database();
    $conn = $database->getConexion();

    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $database->cerrarConexion();
        return false;
    }

    $stmt->bind_param("i", $id);
    $result = $stmt->execute();

    $stmt->close();
    $database->cerrarConexion();

    return $result;
}

