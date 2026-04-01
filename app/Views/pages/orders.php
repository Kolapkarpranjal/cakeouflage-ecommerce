<?php /* Cakeouflage — Order History */ ?>
<main class="section" data-page="orders">
  <div class="container">
    <div class="page-inner-header">
      <div>
        <h1 class="page-inner-title">My Orders</h1>
        <p class="page-inner-desc">Your complete order history with tracking and invoice access.</p>
      </div>
      <a href="/shop" class="btn btn--outline">Order Again</a>
    </div>

    <!-- Auth gate -->
    <div class="account-gate" id="ordersAuthGate" style="display:none">
      <div class="account-gate__inner">
        <span class="account-gate__icon">📦</span>
        <h2>View Your Orders</h2>
        <p>Sign in to track your orders and download invoices.</p>
        <a href="/login" class="btn btn--primary btn--lg">Sign In</a>
      </div>
    </div>

    <!-- Empty state -->
    <div class="empty-state" id="ordersEmpty" style="display:none">
      <span class="empty-state__icon">📦</span>
      <h3>No orders yet</h3>
      <p>Your delicious orders will appear here once you place them.</p>
      <a href="/shop" class="btn btn--primary">Browse Cakes</a>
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
