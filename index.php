<?php 
    // Nhúng file dữ liệu vào
    require 'data.php'; 

    // Tính thành tiền từng dòng + tổng giá trị kho
    $inventoryValue = 0;
    foreach ($products as $i => $p) {
        $lineTotal = $p['price'] * $p['qty'];
        $products[$i]['line_total'] = $lineTotal;
        $inventoryValue += $lineTotal;
    }
    $productCount = count($products);

    // Xay mang phu: category_id => ten danh muc
    $categoryMap = [];
    foreach ($categories as $c) {
        $categoryMap[$c['id']] = $c['name'];
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>MiniShop — Catalog (Buoi 1)</title>
</head>
<body>
    <h1>MiniShop — Catalog (Buoi 1)</h1>
    <table border="1">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Ten</th>
                <th>Gia</th>
                <th>So luong</th>
                <th>Thanh tien</th>
                <th>Danh muc</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product['sku']); ?></td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo number_format($product['price']); ?></td>
                <td><?php echo $product['qty']; ?></td>
                <td><?php echo number_format($product['line_total']); ?></td>
                <td><?php echo htmlspecialchars($categoryMap[$product['category_id']]); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Tong gia tri kho = <?php echo $inventoryValue; ?></p>
    <p>So san pham = <?php echo $productCount; ?></p>

    <h2>Debug (var_dump)</h2>
    <pre><?php var_dump($products); ?></pre>

    <!-- MS_EXPECT product_count=<?php echo $productCount; ?> inventory_value=<?php echo $inventoryValue; ?> -->
</body>
</html>