<?php /* Cakeouflage — Order History */ ?>
<main class="section" data-page="orders">
  <div class="container">
<div id="orderSuccessBox" class="order-success" style="display:none">
  <div class="order-success__card modern-success">
    
    <div class="success-icon">✅</div>
    
    <h2>Order Placed Successfully!</h2>
    
    <p id="successOrderId" class="order-id"></p>
    
    <p class="sub-text">We are preparing your order 🍰</p>
    <p class="brand-text">Thank you for ordering with <strong>Cakeouflage</strong> ❤️</p>

    <div class="success-actions">
      <a href="<?= $baseUrl ?>/shop" class="btn btn--primary">Continue Shopping</a>
    </div>

  </div>
</div>
    <div class="page-inner-header">
      <div>
        <h1 class="page-inner-title">My Orders</h1>
        <p class="page-inner-desc">Your complete order history with tracking and invoice access.</p>
      </div>
      <a href="<?= $baseUrl ?>/shop" class="btn btn--outline">Order Again</a>
    </div>

    <!-- Auth gate -->
    <div class="account-gate" id="ordersAuthGate" style="display:none">
      <div class="account-gate__inner">
        <span class="account-gate__icon">📦</span>
        <h2>View Your Orders</h2>
        <p>Sign in to track your orders and download invoices.</p>
        <a href="<?= $baseUrl ?>/login" class="btn btn--primary btn--lg">Sign In</a>
      </div>
    </div>

    <!-- Empty state -->
    <div class="empty-state" id="ordersEmpty" style="display:none">
      <span class="empty-state__icon">📦</span>
      <h3>No orders yet</h3>
      <p>Your delicious orders will appear here once you place them.</p>
      <a href="<?= $baseUrl ?>/shop" class="btn btn--primary">Browse Cakes</a>
      
    </div>

    <!-- Orders list -->
    <div id="ordersContainer">
      <!-- Populated by account.js -->
    </div>

    <!-- Order detail drawer -->
    <div class="drawer-overlay" id="orderDrawerOverlay"></div>
    <aside class="drawer" id="orderDetailDrawer" aria-label="Order details" aria-hidden="true">
      <button class="drawer__close" id="orderDrawerClose" aria-label="Close">&times;</button>
      <div class="drawer__body" id="orderDetailBody">
        <!-- Populated by JS -->
      </div>
    </aside>
  </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(window.location.search);

  if (params.get("success") === "1") {
    const orderId = params.get("order");

    const box = document.getElementById("orderSuccessBox");
    const text = document.getElementById("successOrderId");

    if (box && text) {
      box.style.display = "block";
      text.innerText = "Order ID: " + orderId;

        window.scrollTo({ top: 0, behavior: "smooth" }); // 🔥 add this
    }
  }
});
</script>