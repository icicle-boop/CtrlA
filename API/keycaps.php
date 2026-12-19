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
        $stmt = $pdo->query('SELECT keycaps_id, theme, profile, price, keycaps_stocks FROM keycaps ORDER BY keycaps_id');
        respond(['success' => true, 'keycaps' => $stmt->fetchAll()]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        respond(['success' => false, 'message' => 'Method not allowed.'], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) respond(['success' => false, 'message' => 'Invalid JSON request.'], 400);
    if (($input['action'] ?? '') !== 'update_stock') respond(['success' => false, 'message' => 'Unknown action.'], 400);

    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $stock = $input['stock'] ?? null;

    if ($id === false || $id === null) respond(['success' => false, 'message' => 'Invalid keycap ID.'], 400);
    if ($stock !== null && (!filter_var($stock, FILTER_VALIDATE_INT) && (string)$stock !== '0' || (int)$stock < 0)) {
        respond(['success' => false, 'message' => 'Stock must be a non-negative whole number or empty.'], 422);
    }

    $check = $pdo->prepare('SELECT keycaps_id FROM keycaps WHERE keycaps_id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) respond(['success' => false, 'message' => 'Keycap not found.'], 404);

    $update = $pdo->prepare('UPDATE keycaps SET keycaps_stocks = ? WHERE keycaps_id = ?');
    $update->execute([$stock === null ? null : (int)$stock, $id]);
    respond(['success' => true, 'message' => 'Keycap stock updated.']);
} catch (Throwable $error) {
    error_log('Keycaps API error: ' . $error->getMessage());
    respond(['success' => false, 'message' => 'A server error occurred while processing keycaps.'], 500);
}
