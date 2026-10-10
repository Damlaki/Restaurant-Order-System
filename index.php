<?php
include 'process.php'; // الاتصال بقاعدة البيانات
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JAWAHER RESTAURANT</title>
    <!-- ربط ملف التصميم الجديد -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- الترويسة العلوية -->
    <header>
        <div class="table-badge">Table NO 7</div>
        <h1>JAWAHER RESTAURANT</h1>
        <p class="subtitle">Seasonal plates. Honest prices.</p>
    </header>

    <!-- أزرار التصنيفات -->
    <div class="categories-nav">
        <button class="tab-btn active" data-filter="all">All</button>
        <button class="tab-btn" data-filter="starters">Starters</button>
        <button class="tab-btn" data-filter="mains">Mains</button>
        <button class="tab-btn" data-filter="desserts">Desserts</button>
        <button class="tab-btn" data-filter="drinks">Drinks</button>
    </div>

    <!-- حاوية المنتجات -->
    <div class="container">
        <?php
        // جلب جميع المنتجات من قاعدة البيانات
        $sql = "SELECT * FROM Products";
        $result = $conn->query($sql);
        
        // تجهيز مصفوفة لترتيب المنتجات حسب التصنيف
        $products_by_category = [
            'starters' => [], 
            'mains' => [], 
            'desserts' => [], 
            'drinks' => []
        ];
        
        // توزيع البيانات القادمة من الداتا بيس على الأقسام
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $cat = strtolower(trim($row['Product_Category']));
                if(array_key_exists($cat, $products_by_category)){
                    $products_by_category[$cat][] = $row;
                }
            }
        }
        
        // طباعة المنتجات داخل الـ HTML بالكلاسات الجديدة
        foreach ($products_by_category as $category => $items) {
            echo "<div id='$category' class='menu-section'>";
            
            // الشبكة التي ترتب الكروت بجانب بعضها
            echo "<div class='cards-grid'>"; 
            
            foreach ($items as $item) {
                ?>
                <div class="product-card">
                    <div class="card-img-wrapper">
                        <img src="<?php echo htmlspecialchars($item['Product_Image']); ?>" alt="Product">
                    </div>
                    <div class="card-content">
                        <div class="card-header">
                            <h3 class="product-name"><?php echo htmlspecialchars($item['Product_Name']); ?></h3>
                            <span class="product-price">$<?php echo $item['Product_Price']; ?></span>
                        </div>
                        <p class="product-desc"><?php echo htmlspecialchars($item['Product_Description']); ?></p>
                        
                        <button class="add-to-cart-btn" 
                                data-id="<?php echo $item['Product_Id']; ?>" 
                                data-name="<?php echo htmlspecialchars($item['Product_Name']); ?>" 
                                data-price="<?php echo $item['Product_Price']; ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
                <?php
            }
            
            echo "</div>"; // نهاية cards-grid
            echo "</div>"; // نهاية menu-section
        }
        ?>
    </div>

    <!-- واجهة سلة المشتريات الجانبية -->
    <div id="cart-sidebar" class="cart-sidebar">
      <div class="cart-header">
        <h2>Your Cart</h2>
        <button id="close-cart" class="close-btn">&times;</button>
      </div>
      
      <div id="cart-items" class="cart-items">
        <!-- يتم إضافة الوجبات هنا عبر الجافاسكريبت -->
      </div>
      
      <div class="cart-footer">
        <h3 style="margin-bottom: 10px;">Total: $<span id="cart-total">0.00</span></h3>
        
        <!-- خيارات الدفع المعدلة مع الـ ID -->
        <div style="margin-bottom: 15px; padding: 10px; background: rgba(0,0,0,0.05); border-radius: 5px;">
            <p style="margin-bottom: 8px; font-weight: bold;">Payment Method:</p>
            <label style="margin-right: 15px; cursor: pointer;">
                <input type="radio" name="payment_method" value="Cash" id="pay-cash" checked> 💵 Cash
            </label>
            <label style="cursor: pointer;">
                <input type="radio" name="payment_method" value="Credit Card" id="pay-card"> 💳 Credit Card
            </label>
        </div>

        <!-- حقول البطاقة الائتمانية (مخفية افتراضياً) -->
        <div id="credit-card-info" style="display: none; margin-bottom: 15px; padding: 10px; background: rgba(0,0,0,0.05); border-radius: 5px; border: 1px solid var(--border-subtle);">
            <p style="margin-bottom: 8px; font-size: 0.9rem; color: var(--ink-light);">Enter Card Details:</p>
            <input type="text" id="cc-number" placeholder="Card Number (e.g. 4000 1234 ...)" style="width: 100%; padding: 8px; margin-bottom: 8px; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--card-bg); color: var(--ink);">
            <div style="display: flex; gap: 10px;">
                <input type="text" id="cc-expiry" placeholder="MM/YY" style="width: 50%; padding: 8px; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--card-bg); color: var(--ink);">
                <input type="text" id="cc-cvv" placeholder="CVV" style="width: 50%; padding: 8px; border: 1px solid var(--border-subtle); border-radius: 4px; background: var(--card-bg); color: var(--ink);">
            </div>
        </div>

        <button id="checkout-btn" class="checkout-btn">Checkout</button>
      </div>
    </div> <!-- نهاية السلة -->

    <!-- الزر العائم لفتح السلة -->
    <button id="floating-cart-btn" class="floating-cart-btn">
      🛒 <span id="cart-count">0</span>
    </button>

    <!-- ربط ملف الجافاسكريبت -->
    <script src="script.js"></script>

</body>
</html>