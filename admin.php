<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'process.php';

// 1. معالجة إضافة منتج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $desc = $_POST['description'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO Products (Product_Name, Product_Price, Product_Category, Product_Description, Product_Image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $name, $price, $category, $desc, $image);
    if ($stmt->execute()) {
        echo "<script>alert('تم الإضافة بنجاح!'); window.location.href='admin.php';</script>";
    }
    $stmt->close();
}

// 2. معالجة حذف منتج
if (isset($_GET['delete_product'])) {
    $id = $_GET['delete_product'];
    $stmt = $conn->prepare("DELETE FROM Products WHERE Product_Id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

// 3. معالجة إكمال الطلب (إخفاؤه من الشاشة)
if (isset($_GET['complete_order'])) {
    $id = $_GET['complete_order'];
    $stmt = $conn->prepare("UPDATE Orders SET Status = 'Completed' WHERE Order_Id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php");
    exit();
}

// جلب الطلبات النشطة فقط (Pending)
$sql_orders = "SELECT * FROM Orders WHERE Status = 'Pending' ORDER BY Order_Date DESC";
$result_orders = $conn->query($sql_orders);

// جلب كل المنتجات لعرضها في قسم الحذف
$sql_products = "SELECT * FROM Products ORDER BY Product_Category";
$result_products = $conn->query($sql_products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { padding-top: 2rem; background-color: var(--bg-main); }
        .admin-header { text-align: center; margin-bottom: 2rem; }
        .logout-link { color: #ff4757; text-decoration: none; font-weight: bold; }
        
        /* أزرار التنقل */
        .admin-nav { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
        .tab-btn { padding: 10px 20px; background: var(--card-bg); border: 1px solid var(--border-subtle); color: var(--ink); cursor: pointer; border-radius: 30px; font-weight: bold; transition: all 0.25s ease; }
        .tab-btn.active { background: var(--primary); color: #ffffff; border-color: var(--primary); }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* الطلبات */
        .orders-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .order-card { background-color: var(--card-bg); border: 1px solid var(--border-subtle); border-top: 4px solid var(--primary); border-radius: var(--radius-sm); padding: 1.5rem; }
        .done-btn { display: block; text-align: center; background: #10b981; color: #ffffff; padding: 10px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 15px; }
        
        /* النماذج */
        .add-product-form { background: var(--card-bg); padding: 30px; border-radius: 5px; border: 1px solid var(--border-subtle); max-width: 600px; margin: 0 auto; }
        .form-input { width: 100%; padding: 10px; margin-bottom: 15px; background: rgba(0,0,0,0.05); color: var(--ink); border: 1px solid var(--border-subtle); border-radius: 5px; }
    </style>
</head>
<body>

    <div class="admin-header">
        <h1 style="color: var(--primary); font-family: var(--font-display);">Control Panel</h1>
        <div style="margin-top: 15px;">
            <a href="logout.php" class="logout-link">Logout 🚪</a>
        </div>
    </div>

    <!-- أزرار التنقل -->
    <div class="admin-nav">
        <button class="tab-btn active" onclick="switchTab('orders', this)">🔔 Live Orders</button>
        <button class="tab-btn" onclick="switchTab('menu', this)">➕ Manage Menu</button>
        <button class="tab-btn" onclick="switchTab('qr-code', this)">📱 QR Code</button>
    </div>

    <!-- 1. قسم الطلبات -->
    <div id="orders" class="tab-content active">
        <div class="orders-grid">
            <?php
            if ($result_orders->num_rows > 0) {
                while($row = $result_orders->fetch_assoc()) {
                    echo "<div class='order-card'>";
                    echo "<strong style='color: var(--primary); font-size:1.2rem;'>Order #" . $row['Order_Id'] . "</strong><br><br>";
                    $details = explode(" - ", $row['Order_Details']);
                    foreach($details as $item) {
                        if(trim($item) != "") echo "<span style='color:var(--ink-light); display:block; margin-bottom:4px;'>✔️ " . htmlspecialchars($item) . "</span>";
                    }
                    echo "<hr style='border: 0; border-top: 1px solid var(--border-subtle); margin: 15px 0;'>";
                    
                    // الإجمالي وطريقة الدفع
                    echo "<div style='display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;'>";
                    echo "<span style='color: var(--primary); font-size: 1.1rem; font-weight: 700;'>Total: $" . $row['Total_Price'] . "</span>";
                    $payIcon = ($row['Payment_Method'] == 'Credit Card') ? '💳' : '💵';
                    echo "<span style='color: var(--ink-light); font-weight: bold; font-size: 0.95rem; background: rgba(0,0,0,0.05); padding: 4px 8px; border-radius: 5px; border: 1px solid var(--border-subtle);'>$payIcon " . htmlspecialchars($row['Payment_Method']) . "</span>";
                    echo "</div>";

                    echo "<a href='?complete_order=" . $row['Order_Id'] . "' class='done-btn'>✔️ Mark as Done</a>";
                    echo "</div>";
                }
            } else {
                echo "<h3 style='text-align:center; color:var(--ink-light); width: 100%;'>No active orders. Great job!</h3>";
            }
            ?>
        </div>
    </div>

    <!-- 2. قسم إضافة وحذف المنتجات -->
    <div id="menu" class="tab-content">
        <div class="add-product-form">
            <h2 style="color: var(--primary); margin-bottom: 20px;">Add New Menu Item</h2>
            <form method="POST">
                <input type="text" name="name" class="form-input" placeholder="Item Name" required>
                <input type="number" step="0.01" name="price" class="form-input" placeholder="Price ($)" required>
                <select name="category" class="form-input" required>
                    <option value="starters">Starters</option>
                    <option value="mains">Mains</option>
                    <option value="desserts">Desserts</option>
                    <option value="drinks">Drinks</option>
                </select>
                <input type="text" name="image" class="form-input" placeholder="Image URL" required>
                <textarea name="description" class="form-input" placeholder="Description" rows="4" required></textarea>
                <button type="submit" name="add_product" style="width:100%; padding: 12px; background: var(--primary); color: #fff; border:none; border-radius:5px; font-weight:bold; cursor:pointer;">Save Item</button>
            </form>

            <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-subtle);">
            
            <h2 style="color: var(--primary); margin-bottom: 20px;">Current Menu Items</h2>
            <div style="display:grid; gap:10px;">
                <?php
                if ($result_products->num_rows > 0) {
                    while($p = $result_products->fetch_assoc()) {
                        echo "<div style='display:flex; justify-content:space-between; align-items:center; background:rgba(0,0,0,0.05); padding:12px; border:1px solid var(--border-subtle); border-radius:5px;'>";
                        echo "<span style='color:var(--ink); font-weight:bold;'>" . htmlspecialchars($p['Product_Name']) . " <span style='color:var(--primary);'>($" . $p['Product_Price'] . ")</span></span>";
                        echo "<a href='?delete_product=" . $p['Product_Id'] . "' onclick=\"return confirm('هل أنت متأكد من الحذف؟');\" style='color:#ff4757; text-decoration:none; font-weight:bold; font-size:0.9rem; padding:5px 10px; background:rgba(255, 71, 87, 0.1); border-radius:3px;'>🗑️ Delete</a>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

  <!-- 3. قسم توليد الـ QR Code -->
    <div id="qr-code" class="tab-content">
        <div style="background: var(--card-bg); padding: 40px 30px; border-radius: 5px; border: 1px solid var(--border-subtle); max-width: 600px; margin: 0 auto; text-align: center;">
            <h2 style="color: var(--primary); margin-bottom: 15px; font-family: var(--font-display);">Table Menu QR Code</h2>
            <p style="color: var(--ink-light); margin-bottom: 30px; line-height: 1.6;">
                هذا هو الكود الخاص بمطعمك. يمكنك طباعته ووضعه على الطاولات.<br>
                أي زبون يمسح الكود سيتم توجيهه مباشرة إلى قائمة الطعام ليقوم بالطلب.
            </p>
            
            <!-- تم التعديل لاستخدام رابط Ngrok الثابت -->
            <div style="background: #fff; padding: 15px; display: inline-block; border-radius: 10px; margin-bottom: 30px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=https://resident-crewless-yippee.ngrok-free.dev/WorkPlacementProject2/" alt="Menu QR Code">
            </div>
            
            <br>
            <a href="https://api.qrserver.com/v1/create-qr-code/?size=1000x1000&data=https://resident-crewless-yippee.ngrok-free.dev/WorkPlacementProject2/" target="_blank" style="display: inline-block; padding: 12px 25px; background: var(--primary); color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.2s;">
                🖨️ Download High Quality QR
            </a>
        </div>
    </div>

    <script>
        // الكود المسؤول عن التبديل بين الأقسام
        function switchTab(tabId, btn) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            btn.classList.add('active');
        }
    </script>
</body>
</html>