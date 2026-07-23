<?php

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

$categoryMap = [];

foreach ($categories as $category) {
    $categoryMap[$category['id']] = $category['name'];
}

$selectedCategoryId = null;

if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
    $candidateCategoryId = (int) $_GET['category_id'];

    if (isset($categoryMap[$candidateCategoryId])) {
        $selectedCategoryId = $candidateCategoryId;
    }
}

$displayProducts = filterByCategory($products, $selectedCategoryId);
$totalInventoryValue = inventoryValue($products);
$inventoryRank = rankInventory($totalInventoryValue);

$categoryReport = [];

foreach ($categories as $category) {
    $categoryId = $category['id'];
    $categoryValue = 0;

    foreach ($products as $product) {
        if ($product['category_id'] === $categoryId) {
            $categoryValue += lineTotal($product);
        }
    }

    $categoryReport[] = [
        'name' => $category['name'],
        'count' => countByCategory($products, $categoryId),
        'value' => $categoryValue,
    ];
}

$mn02 = findProductBySku($products, 'MN-02');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MiniShop — Bao cao kho (Buoi 2)</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 16px;
            background: #f4f6f8;
            color: #222222;
        }

        h1,
        h2 {
            color: #1f2937;
        }

        nav {
            margin-bottom: 20px;
            padding: 14px;
            background: white;
            border: 1px solid #d1d5db;
        }

        nav a {
            display: inline-block;
            margin-right: 12px;
            padding: 8px 12px;
            text-decoration: none;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 5px;
        }

        nav a:hover {
            background: #eff6ff;
        }

        table {
            width: 100%;
            margin-bottom: 24px;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #d1d5db;
            text-align: left;
        }

        th {
            background: #e5e7eb;
        }

        .number {
            text-align: right;
        }

        .summary {
            margin-bottom: 24px;
            padding: 16px;
            background: white;
            border: 1px solid #d1d5db;
        }

        .checkpoint {
            padding: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }
    </style>
</head>

<body>
    <!-- MS_EXPECT inventory_value=41380000 rank=Lon -->

    <h1>MiniShop — Bao cao kho (Buoi 2)</h1>

    <nav>
        <strong>Loc danh muc:</strong>
        <a href="index.php">Tat ca</a>

        <?php foreach ($categories as $category): ?>
            <a href="?category_id=<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <h2>Danh sach san pham</h2>

    <p>
        So dong dang hien thi:
        <strong><?= count($displayProducts) ?></strong>
    </p>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Ten</th>
                <th>Danh muc</th>
                <th>Gia</th>
                <th>So luong</th>
                <th>Thanh tien</th>
                <th>Muc ton</th>
            </tr>
        </thead>

        <tbody>
            <?php renderProductRows($displayProducts, $categoryMap); ?>
        </tbody>
    </table>

    <div class="summary">
        <p>
            <strong>Tong gia tri kho:</strong>
            <?= $totalInventoryValue ?>
        </p>

        <p>
            <strong>Quy mo kho:</strong>
            <?= htmlspecialchars($inventoryRank, ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>

    <h2>Bao cao theo danh muc</h2>

    <table>
        <thead>
            <tr>
                <th>Danh muc</th>
                <th>So san pham</th>
                <th>Tong gia tri</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categoryReport as $row): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="number">
                        <?= $row['count'] ?>
                    </td>
                    <td class="number">
                        <?= $row['value'] ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="checkpoint">
        <strong>Checkpoint MN-02:</strong>
        <?= htmlspecialchars($mn02['name'] ?? 'NOT FOUND', ENT_QUOTES, 'UTF-8') ?>
    </div>
</body>
</html>
