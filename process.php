<?php
$servername = "localhost";
$username = "root"; // اسم المستخدم الافتراضي في XAMPP
$password = "";     // كلمة المرور الافتراضية في XAMPP تكون فارغة
$dbname = "restaurant_db"; // اسم قاعدة البيانات اللي أنشأتها

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>