<?php
$open_connect = 1;

if ($open_connect != 1) {
    die(header('Location: form-login.php'));
}

$hostname = '127.0.0.1'; // เปลี่ยนจาก 'localhost' เพื่อหลีกเลี่ยงปัญหา IPv6
$username = 'root';
$password = '';
$database = 'web';
$port = 3307; // ใส่พอร์ตให้ตรงกับ MySQL ของคุณ

$connect = mysqli_connect($hostname, $username, $password, $database, $port);

if (!$connect) {
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
} else {
    mysqli_set_charset($connect, 'utf8');
}
?>
