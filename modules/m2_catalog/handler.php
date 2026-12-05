<?php
declare(strict_types=1);

$rest = $GLOBALS['__route']['rest'] ?? '';
$method = http_method();
$pdo = db();

function catalog_product_row(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'category_id' => (int) $row['category_id'],
        'name' => $row['name'],
        'price' => (float) $row['price'],
        'stock' => (int) $row['stock'],
    ];
}

if ($method === 'GET' && $rest === '/products') {
    $sql = 'SELECT id, category_id, name, price, stock FROM products WHERE 1=1';
    $params = [];

    if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
        $sql .= ' AND category_id = ?';
        $params[] = (int) $_GET['category_id'];
    }

    if (!empty($_GET['q'])) {
        $sql .= ' AND name LIKE ?';
        $params[] = '%' . trim((string) $_GET['q']) . '%';
    }

    $sql .= ' ORDER BY id';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $products = array_map('catalog_product_row', $rows);
    send_json(200, ['data' => $products]);
}

if ($method === 'GET' && preg_match('#^/products/(\d+)$#', $rest, $matches)) {
    $stmt = $pdo->prepare('SELECT id, category_id, name, price, stock FROM products WHERE id = ?');
    $stmt->execute([(int) $matches[1]]);
    $row = $stmt->fetch();

    if (!$row) {
        send_error(404, 'NOT_FOUND');
    }

    send_json(200, catalog_product_row($row));
}

if ($method === 'GET' && $rest === '/categories') {
    $stmt = $pdo->query('SELECT id, name FROM categories ORDER BY id');
    $rows = $stmt->fetchAll();

    $categories = array_map(fn($r) => [
        'id' => (int) $r['id'],
        'name' => $r['name'],
    ], $rows);

    send_json(200, ['data' => $categories]);
}

send_error(404, 'NOT_FOUND');
