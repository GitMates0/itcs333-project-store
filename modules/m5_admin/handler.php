<?php
declare(strict_types=1);

/**
 * M5 Admin Module
 * Product management and sales reports.
 */

$rest = $GLOBALS['__route']['rest'] ?? '';
$method = http_method();
$pdo = db();

function requireAdmin(PDO $pdo): int
{
    if (empty($_SESSION['user_id'])) {
        send_error(401, 'AUTH_REQUIRED');
    }

    $userId = (int) $_SESSION['user_id'];

    $stmt = $pdo->prepare(
        'SELECT is_admin FROM users WHERE id = ?'
    );

    $stmt->execute([$userId]);

    $user = $stmt->fetch();

    if (!$user || (int) $user['is_admin'] !== 1) {
        send_error(403, 'FORBIDDEN');
    }

    return $userId;
}
function validateProduct(array $data): array
{
    $errors = [];

    if (trim((string) ($data['name'] ?? '')) === '') {
        $errors['name'] = 'required';
    }

    if (!isset($data['price']) ||
        !is_numeric($data['price']) ||
        (float) $data['price'] < 0) {
        $errors['price'] = 'must be >= 0';
    }

    if (isset($data['stock']) &&
        (!is_numeric($data['stock']) ||
        (int) $data['stock'] < 0)) {
        $errors['stock'] = 'must be >= 0';
    }

    if (empty($data['category_id']) ||
        !is_numeric($data['category_id'])) {
        $errors['category_id'] = 'required';
    }

    return $errors;
}
function formatProduct(array $product): array
{
    return [
        'id' => (int) $product['id'],
        'category_id' => (int) $product['category_id'],
        'name' => (string) $product['name'],
        'price' => (float) $product['price'],
        'stock' => (int) $product['stock']
    ];
}

function logAdminAction(PDO $pdo, int $adminId, string $action): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO admin_log (admin_id, action, created_at)
         VALUES (?, ?, ?)'
    );

    $stmt->execute([
        $adminId,
        $action,
        gmdate('Y-m-d\TH:i:s\Z')
    ]);
}




if ($method === 'POST' && $rest === '/products') {

    $adminId = requireAdmin($pdo);
    $data = json_body();

    $errors = validateProduct($data);

    if (!empty($errors)) {
        send_error(422, 'VALIDATION', [
            'fields' => $errors
        ]);
    }

    $product = [
        'category_id' => (int) $data['category_id'],
        'name' => trim($data['name']),
        'price' => (float) $data['price'],
        'stock' => (int) ($data['stock'] ?? 0)
    ];

    $product['id'] = db_insert_and_get_id(
        $pdo,
        'products',
        $product
);
logAdminAction($pdo, $adminId, 'CREATE_PRODUCT');


send_json(201, formatProduct($product));
}


if ($method === 'PUT' &&
    preg_match('#^/products/(\d+)$#', $rest, $matches)) {

    $adminId = requireAdmin($pdo);

    $id = (int) $matches[1];

    $stmt = $pdo->prepare(
        'SELECT * FROM products WHERE id = ?'
    );

    $stmt->execute([$id]);

    if (!$stmt->fetch()) {
        send_error(404, 'NOT_FOUND');
    }

    $data = json_body();

    $errors = validateProduct($data);

    if (!empty($errors)) {
        send_error(422, 'VALIDATION', [
            'fields' => $errors
        ]);
    }

    $product = [
        'id' => $id,
        'category_id' => (int) $data['category_id'],
        'name' => trim((string) $data['name']),
        'price' => (float) $data['price'],
        'stock' => (int) ($data['stock'] ?? 0)
    ];

    $stmt = $pdo->prepare(
        'UPDATE products
         SET category_id = ?, name = ?, price = ?, stock = ?
         WHERE id = ?'
    );

    $stmt->execute([
        $product['category_id'],
        $product['name'],
        $product['price'],
        $product['stock'],
        $id
    ]);

    logAdminAction($pdo, $adminId, 'UPDATE_PRODUCT');
    send_json(200, formatProduct($product));
}

if ($method === 'DELETE' &&
    preg_match('#^/products/(\d+)$#', $rest, $matches)) {

    $adminId = requireAdmin($pdo);

    $id = (int) $matches[1];

    $stmt = $pdo->prepare(
        'DELETE FROM products WHERE id = ?'
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        send_error(404, 'NOT_FOUND');
    }

    logAdminAction($pdo, $adminId, 'DELETE_PRODUCT');

    send_json(200, ['deleted' => true]);
}

if ($method === 'GET' && $rest === '/reports/sales') {

    requireAdmin($pdo);

    $stmt = $pdo->prepare(
        'SELECT order_id, user_id, total, created_at
         FROM v_sales
         ORDER BY order_id'
    );

    $stmt->execute();

    $rows = $stmt->fetchAll();

    $sales = [];
    $revenue = 0.0;

    foreach ($rows as $row) {

        $sales[] = [
            'order_id' => (int) $row['order_id'],
            'user_id' => (int) $row['user_id'],
            'total' => (float) $row['total'],
            'created_at' => $row['created_at']
        ];

        $revenue += (float) $row['total'];
    }

    send_json(200, [
        'data' => $sales,
        'revenue' => round($revenue, 2)
    ]);
}




send_error(404, 'NOT_FOUND');