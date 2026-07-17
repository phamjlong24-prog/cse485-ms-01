<?php require 'data.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>MiniShop — Catalog (Buoi 1)</title>
</head>
<body>
    <h1>MiniShop — Catalog (Buoi 1)</h1>
    <table border="1">
        <tr>
            <th>SKU</th><th>Ten</th><th>Gia</th><th>So luong</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['sku']); ?></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo number_format($p['price']); ?></td>
            <td><?php echo $p['qty']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
