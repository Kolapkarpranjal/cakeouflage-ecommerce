<main class="section" data-page="cart">
  <div class="container">
    <div class="section-heading">
      <h1>Your Cart</h1>
      <p>Review your selected cakes and continue to checkout.</p>
    </div>

    <div class="cart-layout">
      <section class="card" id="cartItemsContainer">
        <p class="text-muted">Loading cart items...</p>
      </section>

      <aside class="card">
        <h2>Order Summary</h2>
        <div class="summary-row"><span>Subtotal</span><strong id="cartSubtotal">Rs 0</strong></div>
        <div class="summary-row"><span>Discount</span><strong id="cartDiscount">Rs 0</strong></div>
        <div class="summary-row summary-row--total"><span>Total</span><strong id="cartGrandTotal">Rs 0</strong></div>

        <div class="form-control">
          <label for="couponInput">Coupon</label>
          <input id="couponInput" type="text" placeholder="Enter coupon code" />
        </div>
        <button class="btn btn--secondary" id="applyCouponBtn" type="button">Apply Coupon</button>
        <a href="/checkout" class="btn btn--primary btn--block">Proceed To Checkout</a>
      </aside>
    </div>
  </div>
</main>
