<?php
include 'process.php'; // استدعاء ملف الاتصال بقاعدة البيانات

// استلام البيانات القادمة من الجافاسكريبت (والتي تكون بصيغة JSON)
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من وجود بيانات وأن السلة ليست فارغة
if ($data && !empty($data['cart'])) {
    $total = $data['total'];
    $cartItems = $data['cart'];
    // سحب طريقة الدفع مع وضع قيمة افتراضية في حال وجود خطأ
    $paymentMethod = isset($data['paymentMethod']) ? $data['paymentMethod'] : 'Cash'; 
    
    // تحويل تفاصيل السلة إلى نص مقروء عشان نحفظه في حقل Order_Details
    $orderDetails = "";
    foreach ($cartItems as $item) {
        $orderDetails .= $item['quantity'] . "x " . $item['name'] . " ($" . $item['price'] . ") - ";
    }
    
    // استخدام "الاستعلامات المحضرة" للحماية (تم إضافة Payment_Method هنا)
    $stmt = $conn->prepare("INSERT INTO Orders (Order_Details, Total_Price, Payment_Method) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $orderDetails, $total, $paymentMethod);
    
    // تنفيذ الاستعلام والرد على الجافاسكريبت بالنتيجة
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Order placed successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to place order."]);
    }
    
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Cart is empty!"]);
}

$conn->close();
?>