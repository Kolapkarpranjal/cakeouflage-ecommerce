<main class="section" data-page="shop">
  <div class="container">
    <div class="section-heading">
      <h1>Shop All Products</h1>
      <p>Filter by category, occasion, dietary preferences, and delivery eligibility.</p>
    </div>

    <div class="shop-toolbar card">
      <div class="form-control">
        <label for="shopSearch">Search</label>
        <input id="shopSearch" type="search" placeholder="Search cakes, hampers, desserts" />
      </div>
      <div class="form-control">
        <label for="shopCategory">Category</label>
        <select id="shopCategory">
          <option value="">All Categories</option>
        </select>
      </div>
      <div class="form-control">
        <label for="shopDietary">Dietary</label>
        <select id="shopDietary">
          <option value="">All</option>
          <option value="regular">Regular</option>
          <option value="eggless">Eggless</option>
          <option value="vegan">Vegan</option>
          <option value="sugar_free">Sugar Free</option>
        </select>
      </div>
      <div class="form-control">
        <label for="shopSort">Sort By</label>
        <select id="shopSort">
          <option value="latest">Latest</option>
          <option value="popular">Popularity</option>
          <option value="price_asc">Price: Low to High</option>
          <option value="price_desc">Price: High to Low</option>
        </select>
      </div>
      <button type="button" class="btn btn--primary" id="shopFilterBtn">Apply</button>
    </div>

    <div class="product-grid" id="shopGrid">
      <article class="card">
        <p class="text-muted">Loading products...</p>
      </article>
    </div>
  </div>
</main>
