<?php
// File xu ly xoa san pham
// Xoa san pham va anh cua no khoi database va thu muc

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lay id san pham tu form
    $id = $_POST['id'];
    
    // Lay ten anh de xoa file truoc khi xoa san pham khoi database
    $sqlGet = 'SELECT image_file FROM products WHERE id = :id';
    $stmtGet = $pdo->prepare($sqlGet);
    $stmtGet->execute([':id' => $id]);
    $product = $stmtGet->fetch(PDO::FETCH_ASSOC);
    
    // Xoa file anh neu ton tai
    if($product && $product['image_file']){
        $filePath = '../images/' . $product['image_file'];
        if(file_exists($filePath)){
            unlink($filePath);
        }
    }
    
    // Xoa san pham khoi database
    $sql = 'DELETE FROM products WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
    ]);

    // Chuyen huong ve trang danh sach sau khi xoa thanh cong
    header('Location: index.php');
    exit();
}