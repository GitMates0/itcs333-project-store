<?php
declare(strict_types=1);

$rest = trim($GLOBALS['__route']['rest'] ?? '', '/');
$method = http_method();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    send_error(401, 'AUTH_REQUIRED');
}

$userId = (int) $_SESSION['user_id'];
$pdo = db();
// Convert cart item to the required response format
function cart_item_row(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'product_id' => (int) $row['product_id'],
        'qty' => (int) $row['qty'],
        'unit_price' => (float) $row['price'],
        'subtotal' => (int) $row['qty'] * (float) $row['price']
    ];
}

// GET /api/cart
if ($method === 'GET' && $rest === '') {

    $stmt = $pdo->prepare(
        'SELECT c.id, c.product_id, c.qty, p.price
         FROM cart_items c
         JOIN products p ON c.product_id = p.id
         WHERE c.user_id = ?
         ORDER BY c.id'
    );

    $stmt->execute([$userId]);

    $items = array_map('cart_item_row', $stmt->fetchAll());

    $total = array_sum(array_column($items, 'subtotal'));

    send_json(200, [
        'data' => $items,
        'total' => $total
    ]);
}
// POST /api/cart
if ($method === 'POST' && $rest === '') {

    $data = json_body();

    $productId = $data['product_id'] ?? 0;
    $qty = $data['qty'] ?? 0;

    // Validate quantity
    if (!is_int($qty) || $qty < 1) {
        send_error(422, 'VALIDATION', [
            'fields' => ['qty' => 'must be >= 1']
        ]);
    }

    // Check if the product exists
    $stmt = $pdo->prepare(
        'SELECT id, price FROM products WHERE id = ?'
    );

    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        send_error(404, 'PRODUCT_NOT_FOUND');
    }

    // Add product to the cart
    $id = db_insert_and_get_id($pdo, 'cart_items', [
        'user_id' => $userId,
        'product_id' => (int) $productId,
        'qty' => $qty
    ]);

    send_json(201, cart_item_row([
        'id' => $id,
        'product_id' => $productId,
        'qty' => $qty,
        'price' => $product['price']
    ]));
}
// PATCH /api/cart/{id}
if ($method === 'PATCH' && preg_match('/^\d+$/', $rest)) {

    $id = (int) $rest;
    $data = json_body();
    $qty = $data['qty'] ?? 0;

    // Check if the cart item belongs to the user
    $stmt = $pdo->prepare(
        'SELECT c.id, c.product_id, p.price
         FROM cart_items c
         JOIN products p ON c.product_id = p.id
         WHERE c.id = ? AND c.user_id = ?'
    );

    $stmt->execute([$id, $userId]);
    $item = $stmt->fetch();

    if (!$item) {
        send_error(404, 'NOT_FOUND');
    }

    // Validate quantity
    if (!is_int($qty) || $qty < 1) {
        send_error(422, 'VALIDATION', [
            'fields' => ['qty' => 'must be >= 1']
        ]);
    }

    // Update quantity
    $stmt = $pdo->prepare(
        'UPDATE cart_items SET qty = ?
         WHERE id = ? AND user_id = ?'
    );

    $stmt->execute([$qty, $id, $userId]);

    $item['qty'] = $qty;

    send_json(200, cart_item_row($item));
}
// DELETE /api/cart/{id}
if ($method === 'DELETE' && preg_match('/^\d+$/', $rest)) {

    $id = (int) $rest;

    $stmt = $pdo->prepare(
        'DELETE FROM cart_items
         WHERE id = ? AND user_id = ?'
    );

    $stmt->execute([$id, $userId]);

    if ($stmt->rowCount() === 0) {
        send_error(404, 'NOT_FOUND');
    }

    send_json(200, ['deleted' => true]);
}

// Unknown endpoint
send_error(404, 'NOT_FOUND');