<?php /* Cakeouflage — Checkout */ ?>
<main class="section" data-page="checkout">
  <div class="container">
    <div class="page-inner-header">
      <div>
        <h1 class="page-inner-title">Checkout</h1>
        <p class="page-inner-desc">You're almost there! Choose delivery or pickup, confirm your slot, and place your order.</p>
      </div>
      <a href="/Cakeouflage-E-commerce/cart" class="btn btn--outline">Back to Cart</a>
    </div>

    <div class="checkout-layout">

      <!-- Left: Form -->
      <form class="checkout-form" id="checkoutForm" novalidate>

        <!-- Contact details -->
        <div class="checkout-section card">
          <h2 class="checkout-section__title">Contact Details</h2>
          <div class="form-row-2">
            <label class="form-control">
              <span class="form-label">Full Name <span class="form-required">*</span></span>
              <input id="customerName" name="customer_name" required autocomplete="name" placeholder="Priya Sharma">
            </label>
            <label class="form-control">
              <span class="form-label">Phone <span class="form-required">*</span></span>
              <input id="customerPhone" name="customer_phone" type="tel" required autocomplete="tel" placeholder="+91 98765 43210">
            </label>
          </div>
          <label class="form-control">
            <span class="form-label">Email</span>
            <input id="customerEmail" name="customer_email" type="email" autocomplete="email" placeholder="you@email.com">
          </label>
        </div>

        <!-- Fulfilment mode -->
        <div class="checkout-section card">
          <h2 class="checkout-section__title">Fulfilment Method</h2>
          <div class="fulfilment-options" role="group" aria-label="Select fulfilment method">
            <label class="fulfilment-option">
              <input type="radio" name="fulfilment_mode" value="delivery" checked>
<input type="radio" name="fulfilment_mode" value="pickup">
<input type="radio" name="fulfilment_mode" value="custom_delivery">
              <span class="fulfilment-option__label">
                <span class="fulfilment-option__icon">🚚</span>
                <span>
                  <strong>Home Delivery</strong>
                  <small>Within 30 km of Nashik</small>
                </span>
              </span>
            </label>
            <label class="fulfilment-option">
              <input type="radio" name="fulfilment_mode" value="pickup">
              <span class="fulfilment-option__label">
                <span class="fulfilment-option__icon">🏪</span>
                <span>
                  <strong>Store Pickup</strong>
                  <small>Collect from our Nashik bakery</small>
                </span>
              </span>
            </label>
            <label class="fulfilment-option">
              <input type="radio" name="fulfilment_mode" value="custom_delivery">
              <span class="fulfilment-option__label">
                <span class="fulfilment-option__icon">🎂</span>
                <span>
                  <strong>Custom Cake Delivery</strong>
                  <small>Approval-based, beyond standard zones</small>
                </span>
              </span>
            </label>
          </div>
          <div class="form-control" id="postalCodeWrap" style="margin-top:var(--space-4)">
            <label class="form-label" for="postalCode">Delivery Pincode</label>
            <input id="postalCode" name="postal_code" placeholder="e.g. 422001" autocomplete="postal-code">
            <span class="form-hint" id="serviceabilityHint"></span>
          </div>
        </div>

        <!-- Delivery address -->
        <div class="checkout-section card" id="addressSection">
          <h2 class="checkout-section__title">Delivery Address</h2>
          <textarea name="delivery_address" id="deliveryAddress" rows="3" placeholder="House/flat no., street, area, Nashik"></textarea>
        </div>

        <!-- Slot selection -->
        <div class="checkout-section card">
          <h2 class="checkout-section__title">Date &amp; Time Slot</h2>
          <div class="form-row-2">
            <label class="form-control">
              <span class="form-label">Preferred Date <span class="form-required">*</span></span>
              <input type="date" name="delivery_date" id="deliveryDate" required>
            </label>
            <label class="form-control">
              <span class="form-label">Preferred Slot <span class="form-required">*</span></span>
              <select name="slot_id" id="deliverySlot" required>
                <option value="">Select date first…</option>
              </select>
            </label>
          </div>
        </div>

        <!-- Customisation note -->
        <div class="checkout-section card">
          <h2 class="checkout-section__title">Cake Message / Notes</h2>
          <label class="form-control">
            <span class="form-label">Message on Cake or Order Notes (optional)</span>
            <textarea name="customisation_note" rows="2" placeholder="e.g. \"Happy Birthday Priya!\" or any special requests"></textarea>
          </label>
        </div>

        <!-- Payment method -->
        <div class="checkout-section card">
          <h2 class="checkout-section__title">Payment Method</h2>
          <div class="payment-options" role="group">
            <label class="payment-option">
              <input type="radio" name="payment_method" id="paymentMethod" value="upi_manual" checked>
              <span>📱 UPI (Google Pay / PhonePe / Paytm)</span>
            </label>
            <label class="payment-option">
              <input type="radio" name="payment_method" value="cod">
              <span>💵 Cash on Delivery</span>
            </label>
          </div>
        </div>

        <button class="btn btn--secondary btn--block" type="button" id="previewCheckoutBtn">Preview Total</button>
        <button class="btn btn--primary btn--lg btn--block" type="submit" id="placeOrderBtn">Place Order</button>
        <p id="checkoutStatus" class="form-feedback" aria-live="polite"></p>
      </form>

      <!-- Right: Summary -->
      <aside class="cart-summary card checkout-summary" aria-label="Order preview">
        <h2 class="cart-summary__title">Order Preview</h2>
        <div class="cart-summary__rows">
          <div class="summary-row"><span>Subtotal</span><strong id="checkoutSubtotal">₹0</strong></div>
          <div class="summary-row"><span>Discount</span><strong id="checkoutDiscount" class="text-success">₹0</strong></div>
          <div class="summary-row"><span>Delivery Fee</span><strong id="checkoutDeliveryFee">₹0</strong></div>
          <div class="summary-row summary-row--total"><span>Grand Total</span><strong id="checkoutGrandTotal">₹0</strong></div>
        </div>
        <div id="checkoutItemsList" class="checkout-items-mini">
          <!-- Cart items mini list populated by JS -->
        </div>
        <div class="cart-trust">
          <span>🔒 Secure checkout</span>
          <span>🚚 Fresh delivery</span>
          <span>✅ Freshly baked</span>
        </div>
      </aside>

    </div>
  </div>
</main>
