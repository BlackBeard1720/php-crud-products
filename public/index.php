<?php
// File trang chu - hien thi danh sach tat ca san pham
require_once "../config/database.php";

// Lay tat ca san pham tu bang products, sap xep theo ngay tao (moi nhat tren dau)
$sql = 'SELECT * FROM products ORDER BY created_at DESC';
$stmt = $pdo->query($sql);
// Lay du lieu va chuyen thanh mang associative
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quan ly san pham</title>
</head>
<body>
    <!-- Nut them san pham moi -->
    <a href="create.php">Them san pham moi</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ten</th>
                <th>Gia</th>
                <th>Mo ta</th>
                <th>Anh</th>
                <th>Thao tac</th>
            </tr>
        </thead>
        <tbody>
            <!-- Duyet qua tung san pham va hien thi trong bang -->
            <?php foreach($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>
                <td><?= $product['name'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><?= $product['description'] ?></td>
                <td>
                    <!-- Kiem tra neu co anh thi hien thi, neu khong thi hien thi "No image" -->
                    <?php if($product['image_file']): ?>
                        <img src="../images/<?= $product['image_file'] ?>" width="80" height="80" style="object-fit: cover;">
                    <?php else: ?>
                        <span>Khong co anh</span>
                    <?php endif; ?>
                </td>
                <td>
                    <!-- Nut chinh sua: chuyen den trang edit.php va truyen id tren URL -->
                    <a href="edit.php?id=<?= $product['id'] ?>">Sua</a>
                    <!-- Form xoa: gui id qua POST method -->
                    <form action="delete.php" method="POST">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button>Xoa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>