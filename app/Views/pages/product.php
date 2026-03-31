<main class="section" data-page="product" data-product-slug="<?= htmlspecialchars((string)($productSlug ?? ''), ENT_QUOTES, 'UTF-8') ?>">
  <div class="container">
    <div class="section-heading">
      <h1 id="productTitle">Loading product...</h1>
      <p id="productMeta">Fetching variants and product details.</p>
    </div>

    <div class="product-detail-grid">
      <div class="card">
        <div class="product-card__image" id="productImage" aria-hidden="true"></div>
      </div>

      <div class="card">
        <p id="productShortDescription">Please wait while the product details are loaded.</p>
        <div class="form-control">
          <label for="variantSelect">Choose Size / Variant</label>
          <select id="variantSelect"></select>
        </div>
        <p class="price-text" id="productPrice">Rs 0</p>
        <button class="btn btn--primary" id="addToCartButton" type="button">Add To Cart</button>
        <p class="text-muted" id="customisationNote"></p>
      </div>
    </div>

    <section class="section section--compact">
      <div class="section-heading">
        <h2>Related Products</h2>
      </div>
      <div class="product-grid" id="relatedProductsGrid"></div>
    </section>
  </div>
</main>
