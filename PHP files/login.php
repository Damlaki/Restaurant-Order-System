<?php
// بدء الجلسة عشان نقدر نحفظ حالة تسجيل الدخول
session_start();
include 'process.php';

$error = "";

// التحقق إذا تم الضغط على زر تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // البحث عن المستخدم في قاعدة البيانات (مع حماية من ثغرات الحقن)
    $stmt = $conn->prepare("SELECT User_Id, Role FROM Users WHERE Username = ? AND Password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // إذا لقينا حساب يطابق البيانات
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // حفظ بيانات الدخول في الجلسة
        $_SESSION['user_id'] = $row['User_Id'];
        $_SESSION['role'] = $row['Role'];
        
        // توجيه المستخدم لصفحة الإدارة إذا كان مدير
        if ($row['Role'] == 'admin') {
            header("Location: admin.php");
            exit();
        } else {
            header("Location: index.php");
            exit();
        }
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JAWAHER RESTAURANT</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background-color: var(--panel);
            padding: 40px;
            border-radius: var(--radius);
            border: 1px solid var(--panel-border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-box h2 {
            color: var(--brass);
            font-family: var(--font-display);
            margin-bottom: 25px;
            font-size: 2rem;
        }
        .login-input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            background-color: var(--black);
            color: var(--parchment);
            border: 1px solid var(--panel-border);
            border-radius: 5px;
            font-family: var(--font-body);
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--brass);
            color: var(--ink);
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .login-btn:hover {
            opacity: 0.8;
        }
        .error-msg {
            color: #ff4757;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Admin Login</h2>
        
        <!-- رسالة الخطأ تظهر هنا لو كلمة السر غلط -->
        <?php if($error != "") echo "<div class='error-msg'>$error</div>"; ?>
        
        <form method="POST" action="">
            <input type="text" name="username" class="login-input" placeholder="Username" required>
            <input type="password" name="password" class="login-input" placeholder="Password" required>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

</body>
</html>