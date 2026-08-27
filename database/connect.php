<?php

$host = "localhost";
$dbname = "laptopStores";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối MySQL thành công!";

} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>