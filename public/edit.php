<?php
// Form chinh sua san pham
// Lay thong tin san pham theo id va hien thi trong form

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Lay id san pham tu tren URL
    $id = $_GET['id'];
    // Truy van lay thong tin san pham theo id
    $sql = 'SELECT * FROM products WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id
    ]);
    // Lay du lieu san pham
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sua san pham</title>
</head>
<body>
<!-- Form gui du lieu cap nhat bang POST, enctype="multipart/form-data" de ho tro upload file -->
<form action="update.php" method="POST" enctype="multipart/form-data">
    <!-- Gui id san pham de biet cap nhat cai nao -->
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <div>
        <label for="name">Ten san pham</label>
        <input type="text" name="name" id="name" value="<?= $product['name'] ?>">
    </div>
    <div>
        <label for="price">Gia</label>
        <input type="number" name="price" id="price" value="<?= $product['price'] ?>">
    </div>
    <div>
        <label for="desc">Mo ta</label>
        <textarea name="desc" id="desc" cols="30" rows="10"><?= $product['description'] ?></textarea>
    </div>
    <div>
        <!-- Nhap anh moi -->
        <label for="image_file">Tai len anh</label>
        <!-- Neu ton tai anh hien tai thi hien thi preview -->
        <?php if($product['image_file']): ?>
            <p>Anh hien tai: <img src="../images/<?= $product['image_file'] ?>" width="100"></p>
        <?php endif; ?>
        <input type="file" name="image_file" id="image_file">
        <!-- Luu ten anh cu de xoa khi upload anh moi -->
        <input type="hidden" name="old_image" value="<?= $product['image_file'] ?>">
    </div>
    <button type="submit">Luu</button>
</form>
</body>
</html>