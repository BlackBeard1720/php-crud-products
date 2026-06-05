<?php
// File cau hinh ket noi database
// Khai bao thong tin: host, ten database, tai khoan, mat khau

$host = 'localhost';
$dbname = 'php_crud';
$username = 'root';
$password = '';

try {
    // Tao chuoi ket noi va khai bao charset utf8mb4 de ho tro tieng viet
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    // Tao ket noi PDO
    $pdo = new PDO($dsn, $username, $password);
    // Cau hinh che do loi: neu co loi thi ném exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Neu ket noi that bai thi hien thi thong bao loi
    die("Database connection failed: " . $e->getMessage());
}