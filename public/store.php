<?php
// File xu ly tao san pham moi
// Nhan du lieu tu form create.php va luu vao database

require_once '../config/database.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Mang de luu cac loi neu co
    $errors = [];
    // Lay du lieu tu form
    $name = $_POST["name"];
    $price = $_POST["price"];
    $desc = $_POST["desc"];
    $image_file = null;

    // Kiem tra ten san pham co trong hay khong
    if(empty($name)){
        $errors['name'] = 'Ten san pham la bat buoc';
    }

    // Kiem tra gia: khong trong va phai la so
    if (empty($price)) {
        $errors['price'] = 'Gia la bat buoc';
    } elseif (!is_numeric($price)) {
        $errors['price'] = 'Gia phai la so';
    }

    // Xu ly upload file anh
    if(isset($_FILES["image_file"]) && $_FILES["image_file"]['error'] === 0){
        $file = $_FILES["image_file"];
        // Tao ten file duy nhat bang uniqid() + ten file goc
        $fileName = uniqid() . $file["name"];
        $filePath = "../images/";
        $fileTmp = $file["tmp_name"];

        // Neu thu muc images khong ton tai thi tao moi
        if(!is_dir($filePath)){
            mkdir($filePath, 0755, true);
        }

        // Di chuyen file tu thu muc tam sang thu muc images
        if(move_uploaded_file($fileTmp, $filePath . $fileName)){
            $image_file = $fileName;
        } else {
            $errors['image'] = 'Loi khi tai len file';
        }
    }

    // Neu khong co loi thi luu vao database
    if(empty($errors)){
        $sql = "INSERT INTO products (name, price, description, image_file) VALUES (:name, :price, :desc, :image_file)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':desc' => $desc,
            ':image_file' => $image_file
        ]);

        // Chuyen huong ve trang danh sach sau khi tao thanh cong
        header('Location: index.php');
        exit();
    } else {
        // Neu co loi thi hien thi thong bao loi
        echo '<pre>';
        print_r($errors);
        echo '</pre>';
    }
}