// ==========================================
// 1. برمجة أزرار الفلترة (التصنيفات)
// ==========================================
const tabBtns = document.querySelectorAll('.tab-btn');
const menuSections = document.querySelectorAll('.menu-section');

tabBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    tabBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filterValue = btn.getAttribute('data-filter');

    menuSections.forEach(section => {
      if (filterValue === 'all' || section.id === filterValue) {
        section.style.display = 'block';
      } else {
        section.style.display = 'none';
      }
    });
  });
});

// ==========================================
// 2. برمجة سلة المشتريات (Cart)
// ==========================================
let cart = []; 
const cartSidebar = document.getElementById('cart-sidebar');
const floatingCartBtn = document.getElementById('floating-cart-btn');
const closeCartBtn = document.getElementById('close-cart');
const cartItemsContainer = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartTotal = document.getElementById('cart-total');
const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');

// فتح وإغلاق السلة عند الضغط على الزر العائم
floatingCartBtn.addEventListener('click', (e) => {
  e.preventDefault(); 
  cartSidebar.classList.toggle('open'); 
});

// إغلاق السلة عند الضغط على علامة X
closeCartBtn.addEventListener('click', () => {
  cartSidebar.classList.remove('open');
});

// إضافة الوجبة إلى السلة
addToCartBtns.forEach(btn => {
  btn.addEventListener('click', (e) => {
    const id = e.target.getAttribute('data-id');
    const name = e.target.getAttribute('data-name');
    const price = parseFloat(e.target.getAttribute('data-price'));

    const existingItem = cart.find(item => item.id === id);

    if (existingItem) {
      existingItem.quantity += 1; 
    } else {
      cart.push({ id, name, price, quantity: 1 }); 
    }

    updateCartUI(); 
    
    // ❌ تم إزالة السطر الذي كان يفتح السلة تلقائياً من هنا ❌
    // الزبون الآن سيلاحظ زيادة الرقم في السلة العائمة فقط وسيستمر بالتصفح براحة
  });
});

// دالة تحديث واجهة السلة
function updateCartUI() {
  cartItemsContainer.innerHTML = ''; 
  
  let total = 0;
  let count = 0;

  cart.forEach((item, index) => {
    total += item.price * item.quantity;
    count += item.quantity;

    const cartItemHTML = `
      <div class="cart-item">
        <div>
          <h4 style="color: var(--ink); margin-bottom: 5px;">${item.name}</h4>
          <small style="color: #666;">$${item.price.toFixed(2)} x ${item.quantity}</small>
        </div>
        <div>
          <strong style="color: var(--primary);">$${(item.price * item.quantity).toFixed(2)}</strong>
          <button onclick="removeFromCart(${index})" style="background: none; border: none; color: #ff4757; cursor: pointer; margin-left: 15px; font-size: 1.2rem;">&times;</button>
        </div>
      </div>
    `;
    cartItemsContainer.insertAdjacentHTML('beforeend', cartItemHTML);
  });

  cartCount.innerText = count;
  cartTotal.innerText = total.toFixed(2);
}

// دالة لحذف وجبة من السلة
window.removeFromCart = function(index) {
  cart.splice(index, 1);
  updateCartUI();
};

// ==========================================
// 3. برمجة زر إتمام الطلب وعملية الدفع
// ==========================================

// منطق إظهار وإخفاء حقول البطاقة
const payCash = document.getElementById('pay-cash');
const payCard = document.getElementById('pay-card');
const ccInfo = document.getElementById('credit-card-info');

payCash.addEventListener('change', () => {
  if (payCash.checked) ccInfo.style.display = 'none';
});

payCard.addEventListener('change', () => {
  if (payCard.checked) ccInfo.style.display = 'block';
});

const checkoutBtn = document.getElementById('checkout-btn');

checkoutBtn.addEventListener('click', () => {
  if (cart.length === 0) {
    alert("السلة فارغة!");
    return;
  }

  const paymentMethodElement = document.querySelector('input[name="payment_method"]:checked');
  const paymentMethod = paymentMethodElement ? paymentMethodElement.value : 'Cash';

  if (paymentMethod === 'Credit Card') {
    const ccNum = document.getElementById('cc-number').value.trim();
    const ccExp = document.getElementById('cc-expiry').value.trim();
    const ccCvv = document.getElementById('cc-cvv').value.trim();
    
    if (!ccNum || !ccExp || !ccCvv) {
      alert("Please fill in all credit card details! (الرجاء إدخال بيانات البطاقة)");
      return; 
    }
  }

  const originalText = checkoutBtn.innerText;
  checkoutBtn.innerText = "Processing Payment...";
  checkoutBtn.disabled = true;

  let total = 0;
  cart.forEach(item => {
    total += item.price * item.quantity;
  });

  const orderData = {
    cart: cart,
    total: total,
    paymentMethod: paymentMethod 
  };

  fetch('checkout.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(orderData)
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      alert("Payment Successful! تم إرسال طلبك بنجاح.");
      
      cart = [];
      document.getElementById('cc-number').value = '';
      document.getElementById('cc-expiry').value = '';
      document.getElementById('cc-cvv').value = '';
      
      updateCartUI();
      cartSidebar.classList.remove('open');
      
      payCash.checked = true;
      ccInfo.style.display = 'none';
      
    } else {
      alert("حدث خطأ: " + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert("حدث خطأ أثناء الاتصال بالسيرفر.");
  })
  .finally(() => {
    checkoutBtn.innerText = originalText;
    checkoutBtn.disabled = false;
  });
});