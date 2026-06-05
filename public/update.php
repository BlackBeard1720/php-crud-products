<?php
// File xu ly cap nhat san pham
// Nhan du lieu tu form edit.php va cap nhat trong database

require_once "../config/database.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lay du lieu tu form
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['desc'];
    // Lay ten anh cu (de phuc vu xoa anh cu khi upload anh moi)
    $image_file = $_POST['old_image'];

    // Kiem tra xem co upload file moi hay khong
    if(isset($_FILES["image_file"]) && $_FILES["image_file"]['error'] === 0){
        $file = $_FILES["image_file"];
        // Tao ten file duy nhat
        $fileName = uniqid() . $file["name"];
        $filePath = "../images/";
        $fileTmp = $file["tmp_name"];

        // Tao thu muc images neu chua ton tai
        if(!is_dir($filePath)){
            mkdir($filePath, 0755, true);
        }

        // Di chuyen file moi
        if(move_uploaded_file($fileTmp, $filePath . $fileName)){
            // Xoa anh cu neu ton tai
            if($image_file && file_exists($filePath . $image_file)){
                unlink($filePath . $image_file);
            }
            // Cap nhat ten anh moi
            $image_file = $fileName;
        }
    }

    // Cap nhat san pham trong database
    $sql = "UPDATE products 
            SET name = :name, price = :price, description = :desc, image_file = :image_file
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':desc' => $desc,
        ':image_file' => $image_file,
        ':id' => $id
    ]);

    // Chuyen huong ve trang danh sach sau khi cap nhat thanh cong
    header('Location: index.php');
    exit();
}