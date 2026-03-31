<main class="section" data-page="checkout">
  <div class="container">
    <div class="section-heading">
      <h1>Checkout</h1>
      <p>Choose delivery or pickup, confirm your slot, and place your order.</p>
    </div>

    <div class="checkout-layout">
      <form class="card form-grid" id="checkoutForm">
        <div class="form-control">
          <label for="customerName">Full Name</label>
          <input id="customerName" name="customer_name" required />
        </div>
        <div class="form-control">
          <label for="customerEmail">Email</label>
          <input id="customerEmail" name="customer_email" type="email" required />
        </div>
        <div class="form-control">
          <label for="customerPhone">Phone</label>
          <input id="customerPhone" name="customer_phone" required />
        </div>
        <div class="form-control">
          <label for="fulfilmentMode">Fulfilment Mode</label>
          <select id="fulfilmentMode" name="fulfilment_mode">
            <option value="delivery">Local Delivery</option>
            <option value="pickup">Store Pickup / Takeaway</option>
            <option value="custom_delivery">Custom Cake Delivery (Approval Based)</option>
          </select>
        </div>
        <div class="form-control" id="postalCodeWrap">
          <label for="postalCode">Delivery Pincode</label>
          <input id="postalCode" name="postal_code" placeholder="422001" />
        </div>
        <div class="form-control">
          <label for="paymentMethod">Payment Method</label>
          <select id="paymentMethod" name="payment_method">
            <option value="upi_manual">UPI Manual</option>
            <option value="cod">Cash On Delivery</option>
            <option value="gateway">Online Gateway (Ready)</option>
          </select>
        </div>
        <button class="btn btn--secondary" type="button" id="previewCheckoutBtn">Preview Total</button>
        <button class="btn btn--primary" type="submit">Place Order</button>
      </form>

      <aside class="card">
        <h2>Preview</h2>
        <div class="summary-row"><span>Subtotal</span><strong id="checkoutSubtotal">Rs 0</strong></div>
        <div class="summary-row"><span>Discount</span><strong id="checkoutDiscount">Rs 0</strong></div>
        <div class="summary-row"><span>Delivery Fee</span><strong id="checkoutDeliveryFee">Rs 0</strong></div>
        <div class="summary-row summary-row--total"><span>Grand Total</span><strong id="checkoutGrandTotal">Rs 0</strong></div>
        <p id="checkoutStatus" class="text-muted">Preview your total before placing the order.</p>
      </aside>
    </div>
  </div>
</main>
