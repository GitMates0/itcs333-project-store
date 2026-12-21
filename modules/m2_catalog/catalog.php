<?php

$dbName = 'project333_2';
$dbError = null;
$categories = [];
$products = [];
$selectedProduct = null;
$notFound = false;

$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['category_id'] ?? '');
$viewId = trim($_GET['id'] ?? '');

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;dbname={$dbName};charset=utf8mb4",
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

    if ($viewId !== '') {
        $stmtOne = $pdo->prepare(
            "SELECT p.id, p.name, p.price, p.stock, p.category_id, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id"
        );
        $stmtOne->execute([':id' => (int)$viewId]);
        $selectedProduct = $stmtOne->fetch();
        if (!$selectedProduct) {
            http_response_code(404);
            $notFound = true;
        }
    } else {
        $sql = "SELECT p.id, p.name, p.price, p.stock, p.category_id, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND p.name LIKE :q";
            $params[':q'] = "%{$q}%";
        }
        if ($cat !== '') {
            $sql .= " AND p.category_id = :cat";
            $params[':cat'] = (int)$cat;
        }
        $sql .= " ORDER BY p.id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Catalog (m2_catalog)</title>
  <style>
  :root {
    --bg: #faf7f4;
    --surface: #ffffff;
    --ink: #2b2623;
    --muted: #6f665f;
    --line: #e7dfd8;
    --accent: #c97a63;
    --accent-dark: #a85c46;
    --accent-soft: #f7ece7;
    --err-bg: #ffeaea;
    --err-line: #d9534f;
    --err-ink: #842029;
  }

  * { box-sizing: border-box; }

  body {
    font-family: Arial, sans-serif;
    background-color: var(--bg);
    color: var(--ink);
    max-width: 920px;
    margin: 30px auto;
    padding: 0 16px;
    line-height: 1.5;
  }

  nav {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    align-items: center;
    background-color: var(--surface);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 16px;
  }

  nav a {
    color: var(--ink);
    text-decoration: none;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
  }

  nav a:hover {
    background-color: var(--accent-soft);
    color: var(--accent-dark);
  }

  form {
    margin: 16px 0;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
    background-color: var(--surface);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 12px;
  }

  input[type="text"],
  select {
    flex: 1 1 180px;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background-color: var(--bg);
    color: var(--ink);
  }

  input[type="text"]:focus,
  select:focus {
    outline: none;
    border-color: var(--accent);
    background-color: var(--surface);
  }

  button {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    background-color: var(--accent);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
  }

  button:hover { background-color: var(--accent-dark); }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    background-color: var(--surface);
  }

  th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
  }

  th {
    background-color: var(--accent-soft);
    color: var(--accent-dark);
  }

  tbody tr:hover { background-color: #fcf9f7; }

  .box {
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-top: 12px;
    background-color: var(--surface);
  }

  .err {
    background: #ffeaea;
    border-color: #d9534f;
    color: #842029;
  }

  @media (max-width: 600px) {
    nav, form { flex-direction: column; align-items: stretch; }
    table { display: block; overflow-x: auto; }
  }
</style>
</head>
<body>
  <nav>
    <a href="catalog.php">Catalog (m2_catalog)</a>
    <a href="../../index.php">Home</a>
   
  </nav>

  <h1>Catalog </h1>

  <?php if ($dbError !== null): ?>
    <div class="box err">
      <strong>Database connection error:</strong> <?= htmlspecialchars($dbError) ?>
    </div>
  <?php elseif ($notFound): ?>
    <div class="box err">
      <strong>404:</strong> Product #<?= htmlspecialchars($viewId) ?> was not found.
    </div>
    <p><a href="catalog.php">Back to all products</a></p>
  <?php elseif ($selectedProduct !== null): ?>
    <div class="box">
      <h2><?= htmlspecialchars($selectedProduct['name']) ?></h2>
      <p><strong>ID:</strong> <?= (int)$selectedProduct['id'] ?></p>
      <p><strong>Category:</strong> <?= htmlspecialchars($selectedProduct['category_name'] ?? ('#' . $selectedProduct['category_id'])) ?></p>
      <p><strong>Price:</strong> <?= htmlspecialchars($selectedProduct['price']) ?></p>
      <p><strong>Stock:</strong> <?= (int)$selectedProduct['stock'] ?></p>
      <p><a href="catalog.php">Back to all products</a></p>
    </div>
  <?php else: ?>
    <form method="get">
      <input type="text" name="q" placeholder="Search product..." value="<?= htmlspecialchars($q) ?>">
      <select name="category_id">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= ($cat !== '' && (int)$cat === (int)$c['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Filter</button>
      <a href="catalog.php">Reset</a>
    </form>

    <table>
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Details</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$products): ?>
          <tr><td colspan="6">No products found.</td></tr>
        <?php else: ?>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><?= (int)$p['id'] ?></td>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td><?= htmlspecialchars($p['category_name'] ?? ('#' . $p['category_id'])) ?></td>
              <td><?= htmlspecialchars($p['price']) ?></td>
              <td><?= (int)$p['stock'] ?></td>
              <td><a href="catalog.php?id=<?= (int)$p['id'] ?>">View</a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>