<?php
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Content-Type: application/json; charset=utf-8');

include_once "../includes/products.php";

function sendResponse($status, $data = null, $message = '')
{
    http_response_code($status);
    echo json_encode([
        'success' => $status >= 200 && $status < 300,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && ($_POST['_method'] ?? '') === 'PUT') {
    $method = 'PUT';
}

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
                $products = array_filter($products, function ($product) use ($search) {
                    return strpos(strtolower($product['name']), $search) !== false ||
                        strpos(strtolower($product['name_en']), $search) !== false;
                });
                $products = array_values($products);
            }

            sendResponse(200, $products, 'Productos obtenidos correctamente');
        }
        break;

    case 'POST':

        $data = $_POST;

        // Subida de imagen
        if (!empty($_FILES['imagen']['name'])) {
            $uploadDir = '../public/products/img/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('product_') . '.' . $extension;
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $filePath)) {
                $data['imagen'] = $fileName;
            }
        }

        $product = createProduct($data);

        if (!$product) {
            sendResponse(400, $product, 'No se pudo crear el producto');
        }

        sendResponse(201, $product, 'Producto creado correctamente');
        break;



    case 'PUT':
        
        if (!$id) {
            sendResponse(400, null, 'ID de producto requerido');
        }

        $input = $_POST;
        unset($input['_method']);

        if (!$input) {
            sendResponse(400, null, 'Datos inválidos');
        }

        if (!empty($_FILES['imagen']['name'])) {
            $uploadDir = '../public/products/img/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('product_') . '.' . $extension;
            $filePath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $filePath)) {
                $input['imagen'] = $fileName;
            }
        }

        $updatedProduct = updateProduct($id, $input);

        if ($updatedProduct) {
            sendResponse(200, $updatedProduct, 'Producto actualizado correctamente');
        } else {
            sendResponse(500, null, 'Error al actualizar el producto');
        }

        break;

    case 'DELETE':

        if (!$id) {
            sendResponse(400, null, 'ID de producto requerido');
        }

        $product = getProductById($id);
        if (!$product) {
            sendResponse(404, null, 'Producto no encontrado');
        }

        if (deleteProduct($id)) {
            sendResponse(200, null, 'Producto eliminado exitosamente');
        } else {
            sendResponse(500, null, 'Error al eliminar el producto');
        }
        break;


    default:
        sendResponse(405, null, 'Método no permitido');
}
