<?php
session_start(); // استدعاء الجلسة الحالية
session_unset(); // تفريغ كل المتغيرات
session_destroy(); // تدمير الجلسة بالكامل

// إعادة التوجيه لصفحة تسجيل الدخول
header("Location: login.php");
exit();
?>