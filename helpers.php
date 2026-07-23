<?php

function lineTotal(array $product): int
{
    return $product['price'] * $product['qty'];
}

function inventoryValue(array $products): int
{
    $sum = 0;

    foreach ($products as $product) {
        $sum += lineTotal($product);
    }

    return $sum;
}

function findProductBySku(array $products, string $sku): ?array
{
    foreach ($products as $product) {
        if ($product['sku'] === $sku) {
            return $product;
        }
    }

    return null;
}

function countByCategory(array $products, int $categoryId): int
{
    $count = 0;

    foreach ($products as $product) {
        if ($product['category_id'] === $categoryId) {
            $count++;
        }
    }

    return $count;
}

function stockLevel(array $product): string
{
    if ($product['qty'] >= 5) {
        return 'Du';
    }

    if ($product['qty'] >= 2) {
        return 'Sap het';
    }

    return 'Can nhap';
}

function filterByCategory(array $products, ?int $categoryId): array
{
    if ($categoryId === null) {
        return $products;
    }

    $filteredProducts = [];

    foreach ($products as $product) {
        if ($product['category_id'] === $categoryId) {
            $filteredProducts[] = $product;
        }
    }

    return $filteredProducts;
}

function rankInventory(int $totalValue): string
{
    if ($totalValue < 15000000) {
        return 'Nho';
    }

    if ($totalValue < 35000000) {
        return 'Trung binh';
    }

    return 'Lon';
}

function renderProductRows(array $products, array $categoryMap): void
{
    foreach ($products as $product) {
        $sku = htmlspecialchars($product['sku'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');

        $categoryName = $categoryMap[$product['category_id']] ?? '—';
        $categoryName = htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8');

        $price = $product['price'];
        $qty = $product['qty'];
        $total = lineTotal($product);
        $level = htmlspecialchars(stockLevel($product), ENT_QUOTES, 'UTF-8');

        echo '<tr>';
        echo '<td>' . $sku . '</td>';
        echo '<td>' . $name . '</td>';
        echo '<td>' . $categoryName . '</td>';
        echo '<td class="number">' . $price . '</td>';
        echo '<td class="number">' . $qty . '</td>';
        echo '<td class="number">' . $total . '</td>';
        echo '<td>' . $level . '</td>';
        echo '</tr>';
    }
}
