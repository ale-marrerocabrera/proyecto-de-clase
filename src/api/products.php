<?php


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Content-Type: application/json; charset=utf-8');


$jsonFile = '../data/products.json';

function getProducts() {
    global $jsonFile;
    if (!file_exists($jsonFile)) {
        file_put_contents($jsonFile, json_encode([]));
        return [];
    }
    $content = file_get_contents($jsonFile);
    return json_decode($content, true) ?: [];
}

function saveProducts($products) {
    global $jsonFile;
    return file_put_contents($jsonFile, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function findProductById($id) {
    $products = getProducts();
    foreach ($products as $index => $product) {
        if ($product['id'] == $id) {
            return ['product' => $product, 'index' => $index];
        }
    }
    return null;
}

function generateId() {
    $products = getProducts();
    if (empty($products)) {
        return 1;
    }
    $maxId = max(array_column($products, 'id'));
    return $maxId + 1;
}

function sendResponse($status, $data = null, $message = '') {
    http_response_code($status);
    echo json_encode([
        'success' => $status >= 200 && $status < 300,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

$requestUri = $_SERVER['REQUEST_URI'];
$uriParts = explode('/', trim(parse_url($requestUri, PHP_URL_PATH), '/'));
$id = end($uriParts);
$id = is_numeric($id) ? (int)$id : null;

if (!$id && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}


switch ($method) {
    
    case 'GET':
        if ($id) {

            $result = findProductById($id);
            if ($result) {
                sendResponse(200, $result['product'], 'Producto encontrado');
            } else {
                sendResponse(404, null, 'Producto no encontrado');
            }
        } else {

            $products = getProducts();
            
            if (isset($_GET['search'])) {
                $search = strtolower($_GET['search']);
                $products = array_filter($products, function($product) use ($search) {
                    return strpos(strtolower($product['name']), $search) !== false ||
                           strpos(strtolower($product['name_en']), $search) !== false;
                });
                $products = array_values($products);
            }
            
            sendResponse(200, $products, 'Productos obtenidos correctamente');
        }
        break;
    
    case 'POST':
        if (!$input) {
            sendResponse(400, null, 'Datos inválidos');
        }
        
        if (empty($input['name']) || !isset($input['price'])) {
            sendResponse(400, null, 'El nombre y precio son obligatorios');
        }
        
        $products = getProducts();
        
        $newProduct = [
            'id' => generateId(),
            'name' => trim($input['name']),
            'price' => (float)$input['price'],
            'description' => isset($input['description']) ? trim($input['description']) : '',
            'stock' => isset($input['stock']) ? (int)$input['stock'] : 0,
            'image' => isset($input['image']) ? trim($input['image']) : '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $products[] = $newProduct;
        
        if (saveProducts($products)) {
            sendResponse(201, $newProduct, 'Producto creado exitosamente');
        } else {
            sendResponse(500, null, 'Error al guardar el producto');
        }
        break;
    
    case 'PUT':
        if (!$id) {
            sendResponse(400, null, 'ID de producto requerido');
        }
        
        if (!$input) {
            sendResponse(400, null, 'Datos inválidos');
        }
        
        $products = getProducts();
        $result = findProductById($id);
        
        if (!$result) {
            sendResponse(404, null, 'Producto no encontrado');
        }
        
        $index = $result['index'];
        $updatedProduct = $result['product'];
        
        if (isset($input['name'])) $updatedProduct['name'] = trim($input['name']);
        if (isset($input['price'])) $updatedProduct['price'] = (float)$input['price'];
        if (isset($input['description'])) $updatedProduct['description'] = trim($input['description']);
        if (isset($input['stock'])) $updatedProduct['stock'] = (int)$input['stock'];
        if (isset($input['image'])) $updatedProduct['image'] = trim($input['image']);
        $updatedProduct['updated_at'] = date('Y-m-d H:i:s');
        
        $products[$index] = $updatedProduct;
        
        if (saveProducts($products)) {
            sendResponse(200, $updatedProduct, 'Producto actualizado exitosamente');
        } else {
            sendResponse(500, null, 'Error al actualizar el producto');
        }
        break;
    
    case 'DELETE':
        if (!$id) {
            sendResponse(400, null, 'ID de producto requerido');
        }
        
        $products = getProducts();
        $result = findProductById($id);
        
        if (!$result) {
            sendResponse(404, null, 'Producto no encontrado');
        }
        
        array_splice($products, $result['index'], 1);
        
        if (saveProducts($products)) {
            sendResponse(200, null, 'Producto eliminado exitosamente');
        } else {
            sendResponse(500, null, 'Error al eliminar el producto');
        }
        break;
    
    default:
        sendResponse(405, null, 'Método no permitido');
}
?>