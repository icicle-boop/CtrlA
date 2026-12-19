<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require __DIR__ . '/db.php';

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->query('SELECT case_id, case_name, description, stock_quantity, price, status FROM cases ORDER BY case_id');
        respond(['success' => true, 'products' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        respond(['success' => false, 'message' => 'Method not allowed.'], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) respond(['success' => false, 'message' => 'Invalid JSON request.'], 400);

    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id === null) respond(['success' => false, 'message' => 'Invalid product ID.'], 400);

    $check = $pdo->prepare('SELECT case_id FROM cases WHERE case_id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) respond(['success' => false, 'message' => 'Product not found.'], 404);

    if (($input['action'] ?? '') !== 'update') respond(['success' => false, 'message' => 'Unknown action.'], 400);

    $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $description = trim((string)($input['description'] ?? ''));
    $status = $input['status'] ?? 'Available';
    $stock = $input['stock'] ?? null;

    if ($price === false || $price <= 0) respond(['success' => false, 'message' => 'Price must be greater than zero.'], 422);
    if (!in_array($status, ['Available', 'Unavailable'], true)) respond(['success' => false, 'message' => 'Invalid availability status.'], 422);
    if (strlen($description) > 5000) respond(['success' => false, 'message' => 'Description is too long.'], 422);
    if ($stock !== null && (!filter_var($stock, FILTER_VALIDATE_INT) && (string)$stock !== '0' || (int)$stock < 0)) {
        respond(['success' => false, 'message' => 'Stock must be a non-negative whole number or null.'], 422);
    }

    $stock = $stock === null ? null : (int)$stock;

    // Status is tied to stock: no stock means the product cannot be Available
    if ($stock === null || $stock <= 0) {
        $status = 'Unavailable';
    }

    $update = $pdo->prepare('UPDATE cases SET price = ?, description = ?, status = ?, stock_quantity = ? WHERE case_id = ?');
    $update->execute([$price, $description, $status, $stock, $id]);
    respond(['success' => true, 'message' => 'Product updated.']);
} catch (Throwable $error) {
    error_log('Products API error: ' . $error->getMessage());
    respond(['success' => false, 'message' => 'A server error occurred while processing products.'], 500);
}