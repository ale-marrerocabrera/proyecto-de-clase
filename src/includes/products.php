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
    $database = new Database();
    $conn = $database->getConexion();

    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $product = null;

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }

    $stmt->close();
    $database->cerrarConexion();

    return $product;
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

function updateProduct($id, $input)
{
    $database = new Database();
    $conn = $database->getConexion();


    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        $stmt->close();
        $database->cerrarConexion();
        return false;
    }


    $nombre = $input['nombre'] ?? $product['nombre'];
    $nombre_en = $input['nombre_en'] ?? $product['nombre_en'];
    $precio = isset($input['precio']) ? (float)$input['precio'] : $product['precio']; 
    $stock = isset($input['stock']) ? (int)$input['stock'] : $product['stock'];
    $imagen = $input['imagen'] ?? $product['imagen'];
    $created_at = $product['created_at'];

    
    $sqlUpdate = "
        UPDATE productos 
        SET nombre = ?, nombre_en = ?, precio = ?, stock = ?, imagen = ?
        WHERE id = ?
    ";

    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param(
        'ssdisi',
        $nombre,
        $nombre_en,
        $precio,
        $stock,
        $imagen,
        $id
    );

    $ok = $stmtUpdate->execute();

    $stmt->close();
    $stmtUpdate->close();
    $database->cerrarConexion();

    if (!$ok) {
        return false;
    }

    
    return [
        'id' => $id,
        'nombre' => $nombre,
        'nombre_en' => $nombre_en,
        'precio' => $precio,
        'stock' => $stock,
        'imagen' => $imagen,
        'created_at' => $created_at
    ];
}

function createProduct($data)
{
    $database = new Database();
    $conn = $database->getConexion();

    $nombre = $data['nombre'] ?? '';
    $nombre_en = $data['nombre_en'] ?? '';
    $precio = isset($data['precio']) ? (float)$data['precio'] : 0;
    $stock = isset($data['stock']) ? (int)$data['stock'] : 0;
    $imagen = $data['imagen'] ?? null;

    if (empty($nombre) || $precio <= 0) {
        $database->cerrarConexion();
        return false;
    }

    $sql = "INSERT INTO productos (nombre, nombre_en, precio, stock, imagen)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdss", $nombre, $nombre_en, $precio, $stock, $imagen);

    $ok = $stmt->execute();
    $insertId = $stmt->insert_id;

    $stmt->close();
    $database->cerrarConexion();

    if (!$ok) return false;

    return [
        'id' => $insertId,
        'nombre' => $nombre,
        'nombre_en' => $nombre_en,
        'precio' => $precio,
        'stock' => $stock,
        'imagen' => $imagen,
        'created_at' => date('Y-m-d H:i:s')
    ];
}

