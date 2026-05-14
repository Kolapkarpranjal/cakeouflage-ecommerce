<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "cakeouflage");

$query = "
SELECT 
  p.*, 
  c1.name AS collection,
  c2.name AS subcategory
FROM products p
LEFT JOIN categories c1 ON p.collection_category_id = c1.id
LEFT JOIN categories c2 ON p.subcategory_id = c2.id
WHERE p.deleted_at IS NULL
ORDER BY p.id DESC
";

$result = $conn->query($query);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$collections = [];
$subcategories = [];
foreach ($products as $p) {
    $collectionName = trim((string)($p['collection'] ?? ''));
    $subcategoryName = trim((string)($p['subcategory'] ?? ''));
    if ($collectionName !== '') {
        $collections[$collectionName] = true;
    }
    if ($subcategoryName !== '') {
        $subcategories[$subcategoryName] = true;
    }
}
ksort($collections);
ksort($subcategories);

$pageTitle = "Products";
include "layout.php";
?>
<style>
  .products-page {
    display: grid;
    grid-template-columns: 248px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
  }

  .products-sidebar {
    position: sticky;
    top: 14px;
    background: linear-gradient(170deg, rgba(255, 255, 255, 0.97), rgba(255, 246, 248, 0.95));
    border: 1px solid rgba(128, 0, 31, 0.1);
    border-radius: 22px;
    box-shadow: 0 12px 26px rgba(97, 20, 45, 0.08);
    padding: 15px;
  }

  .products-sidebar__title {
    margin: 0 0 6px;
    font-family: 'DM Serif Display', Georgia, serif;
    color: #80001F;
    font-size: 1.08rem;
    font-weight: 400;
  }

  .products-sidebar__hint {
    margin: 0 0 12px;
    color: #866772;
    font-size: 0.76rem;
    line-height: 1.5;
  }

  .products-sidebar__block + .products-sidebar__block {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed rgba(128, 0, 31, 0.16);
  }

  .products-sidebar__label {
    margin: 0 0 7px;
    color: #6e2a3e;
    font-size: 0.69rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-weight: 600;
  }

  .products-sidebar__list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 5px;
    max-height: 180px;
    overflow: auto;
    padding-right: 2px;
  }

  .products-sidebar__list::-webkit-scrollbar {
    width: 6px;
  }

  .products-sidebar__list::-webkit-scrollbar-thumb {
    background: rgba(128, 0, 31, 0.26);
    border-radius: 999px;
  }

  .products-sidebar__item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 6px 9px;
    border-radius: 9px;
    color: #5d3a46;
    font-size: 0.82rem;
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid rgba(128, 0, 31, 0.06);
    transition: background 160ms ease, border-color 160ms ease;
  }

  .products-sidebar__item:hover {
    background: rgba(255, 248, 250, 0.95);
    border-color: rgba(128, 0, 31, 0.14);
  }

  .products-sidebar__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(128, 0, 31, 0.35);
    flex-shrink: 0;
  }

  .products-content {
    min-width: 0;
  }

  .products-toolbar {
    position: sticky;
    top: 10px;
    z-index: 8;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(128, 0, 31, 0.1);
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(82, 16, 37, 0.07);
    backdrop-filter: blur(9px);
    padding: 12px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 10px;
    margin-bottom: 14px;
  }

  .products-toolbar__controls {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) 170px 170px;
    gap: 9px;
  }

  .products-input,
  .products-select {
    width: 100%;
    min-height: 40px;
    border-radius: 11px;
    border: 1px solid rgba(128, 0, 31, 0.16);
    background: linear-gradient(180deg, #fffefe, #fff8fa);
    color: #432530;
    padding: 0 12px;
    font: inherit;
    font-size: 0.85rem;
    box-sizing: border-box;
    transition: border-color 150ms ease, box-shadow 150ms ease, background 150ms ease;
  }

  .products-input:focus,
  .products-select:focus {
    outline: none;
    border-color: rgba(128, 0, 31, 0.46);
    box-shadow: 0 0 0 3px rgba(248, 216, 222, 0.45);
    background: #fff;
  }

  .products-toolbar__actions {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .products-stats {
    background: linear-gradient(180deg, #fff, #fffafc);
    border: 1px solid rgba(128, 0, 31, 0.09);
    border-radius: 14px;
    padding: 9px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    color: #69424e;
    font-size: 0.8rem;
  }

  .products-stats strong {
    color: #80001F;
    font-size: 0.9rem;
  }

  .add-btn {
    background: linear-gradient(145deg, #80001F 0%, #9f1137 100%);
    color: #fff;
    padding: 10px 15px;
    border-radius: 999px;
    text-decoration: none;
    font-size: 0.77rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-weight: 600;
    transition: transform 180ms ease, box-shadow 180ms ease;
    box-shadow: 0 7px 16px rgba(128, 0, 31, 0.2);
    white-space: nowrap;
  }

  .add-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 22px rgba(128, 0, 31, 0.29);
  }

  .products-table-wrap {
    background: #fff;
    border: 1px solid rgba(128, 0, 31, 0.11);
    border-radius: 16px;
    box-shadow: 0 10px 24px rgba(68, 16, 34, 0.07);
    overflow: auto;
  }

  .products-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 980px;
  }

  .products-table th,
  .products-table td {
    padding: 11px 13px;
    border-bottom: 1px solid rgba(128, 0, 31, 0.09);
    text-align: left;
    vertical-align: middle;
  }

  .products-table th {
    position: sticky;
    top: 0;
    z-index: 1;
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #80001F;
    background: #fff6f8;
    font-weight: 700;
  }

  .products-table tbody tr {
    transition: background 140ms ease;
  }

  .products-table tbody tr:hover {
    background: #fff8fb;
  }

  .products-table__thumb {
    width: 54px;
    height: 54px;
    border-radius: 11px;
    object-fit: cover;
    border: 1px solid rgba(128, 0, 31, 0.12);
    background: #f8e6ea;
  }

  .products-title {
    margin: 0;
    font-size: 0.9rem;
    color: #2e1f24;
    font-weight: 600;
    line-height: 1.35;
  }

  .products-subtitle {
    margin: 3px 0 0;
    color: #8b7580;
    font-size: 0.75rem;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 68px;
    min-height: 26px;
    padding: 0 9px;
    border-radius: 999px;
    font-size: 0.67rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: 1px solid transparent;
  }

  .status-badge--active {
    background: rgba(34, 197, 94, 0.13);
    color: #166534;
    border-color: rgba(34, 197, 94, 0.34);
  }

  .status-badge--draft {
    background: rgba(245, 158, 11, 0.16);
    color: #92400e;
    border-color: rgba(245, 158, 11, 0.35);
  }

  .status-badge--hidden {
    background: rgba(148, 163, 184, 0.22);
    color: #374151;
    border-color: rgba(107, 114, 128, 0.3);
  }

  .products-price {
    color: #7b122f;
    font-weight: 700;
    font-size: 0.91rem;
  }

  .products-actions {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }

  .product-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 30px;
    padding: 0 9px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.71rem;
    font-weight: 600;
    letter-spacing: 0.03em;
    transition: transform 120ms ease, box-shadow 120ms ease, background 120ms ease;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.22);
  }

  .product-action:hover {
    transform: translateY(-1px);
  }

  .product-action--edit {
    background: #f8d8de;
    color: #7a0e2f;
  }

  .product-action--delete {
    background: #fee2e2;
    color: #9f1239;
  }

  .products-grid {
    display: none;
  }

  .product-card {
    background: #fff;
    border: 1px solid rgba(128, 0, 31, 0.12);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 18px rgba(68, 16, 34, 0.07);
    transition: transform 160ms ease, box-shadow 160ms ease;
  }

  .product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(68, 16, 34, 0.1);
  }

  .product-card__media {
    height: 170px;
    background: #f7e9ed;
    overflow: hidden;
  }

  .product-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .product-card__body {
    padding: 13px;
  }

  .product-card__body h3 {
    margin: 0 0 6px;
    font-size: 0.95rem;
    color: #2d1f25;
  }

  .product-card__meta {
    font-size: 0.76rem;
    color: #8a7480;
    margin-bottom: 7px;
  }

  .product-card__status {
    margin-bottom: 8px;
  }

  .product-card__price {
    font-weight: 700;
    color: #80001F;
    margin-bottom: 10px;
    font-size: 0.92rem;
  }

  .product-card__actions {
    display: flex;
    gap: 8px;
  }

  .products-pagination {
    margin-top: 12px;
    background: linear-gradient(180deg, #fff, #fffafc);
    border: 1px solid rgba(128, 0, 31, 0.09);
    border-radius: 13px;
    padding: 9px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    color: #7a626c;
    font-size: 0.77rem;
  }

  .products-pagination__controls {
    display: inline-flex;
    gap: 6px;
  }

  .products-page-btn {
    min-height: 28px;
    min-width: 28px;
    border-radius: 8px;
    border: 1px solid rgba(128, 0, 31, 0.17);
    background: #fff;
    color: #7b1a39;
    font-size: 0.74rem;
    font-weight: 600;
    padding: 0 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 120ms ease, color 120ms ease, border-color 120ms ease;
  }

  .products-page-btn.is-active {
    background: #80001F;
    color: #fff;
    border-color: #80001F;
  }

  .products-page-btn.is-disabled {
    opacity: 0.5;
    pointer-events: none;
  }

  @media (max-width: 1200px) {
    .products-page {
      grid-template-columns: 208px minmax(0, 1fr);
    }

    .products-toolbar__controls {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  @media (max-width: 960px) {
    .products-page {
      grid-template-columns: 1fr;
    }

    .products-sidebar {
      position: static;
    }

    .products-table-wrap {
      display: none;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 12px;
    }

    .products-toolbar {
      position: static;
      grid-template-columns: 1fr;
    }

    .products-toolbar__actions {
      justify-content: flex-end;
    }
  }

  @media (max-width: 580px) {
    .products-grid {
      grid-template-columns: 1fr;
    }

    .products-pagination {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
    }

    .products-toolbar,
    .products-stats {
      border-radius: 12px;
    }
  }
</style>

<section class="products-page">
  <aside class="products-sidebar" aria-label="Product category navigation">
    <h2 class="products-sidebar__title">Category Navigation</h2>
    <p class="products-sidebar__hint">Quickly scan collections and subcategories.</p>

    <div class="products-sidebar__block">
      <p class="products-sidebar__label">Collections</p>
      <ul class="products-sidebar__list">
        <?php if (!empty($collections)): ?>
          <?php foreach (array_keys($collections) as $name): ?>
            <li class="products-sidebar__item"><span class="products-sidebar__dot"></span><span><?php echo htmlspecialchars((string)$name); ?></span></li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="products-sidebar__item"><span class="products-sidebar__dot"></span><span>Uncategorized</span></li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="products-sidebar__block">
      <p class="products-sidebar__label">Subcategories</p>
      <ul class="products-sidebar__list">
        <?php if (!empty($subcategories)): ?>
          <?php foreach (array_keys($subcategories) as $name): ?>
            <li class="products-sidebar__item"><span class="products-sidebar__dot"></span><span><?php echo htmlspecialchars((string)$name); ?></span></li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="products-sidebar__item"><span class="products-sidebar__dot"></span><span>None available</span></li>
        <?php endif; ?>
      </ul>
    </div>
  </aside>

  <div class="products-content">
    <div class="products-toolbar">
      <div class="products-toolbar__controls">
        <input id="productSearch" class="products-input" type="search" placeholder="Search product name..." aria-label="Search products">
        <select id="collectionFilter" class="products-select" aria-label="Filter by collection">
          <option value="">All Collections</option>
          <?php foreach (array_keys($collections) as $name): ?>
            <option value="<?php echo htmlspecialchars((string)$name); ?>"><?php echo htmlspecialchars((string)$name); ?></option>
          <?php endforeach; ?>
        </select>
        <select id="subcategoryFilter" class="products-select" aria-label="Filter by subcategory">
          <option value="">All Subcategories</option>
          <?php foreach (array_keys($subcategories) as $name): ?>
            <option value="<?php echo htmlspecialchars((string)$name); ?>"><?php echo htmlspecialchars((string)$name); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="products-toolbar__actions">
        <a href="add-product.php" class="add-btn">+ Add Product</a>
      </div>
    </div>

    <div class="products-stats">
      <span>Total products</span>
      <strong id="visibleCount"><?php echo count($products); ?></strong>
    </div>

    <div class="products-table-wrap">
      <table class="products-table" id="productsTable">
        <thead>
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Collection</th>
            <th>Subcategory</th>
            <th>Status</th>
            <th>Price</th>
            <th>Quick Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $row): ?>
            <?php
              $statusRaw = strtolower(trim((string)($row['status'] ?? '')));
              if ($statusRaw === 'draft' || $statusRaw === 'hidden' || $statusRaw === 'active') {
                  $status = $statusRaw;
              } elseif (isset($row['is_active']) && (int)$row['is_active'] === 0) {
                  $status = 'hidden';
              } else {
                  $status = 'active';
              }
              $collection = (string)($row['collection'] ?? '');
              $subcategory = (string)($row['subcategory'] ?? '');
              $price = $row['discount_price'] ?: $row['starting_price'];
            ?>
            <tr class="product-row" data-name="<?php echo htmlspecialchars(strtolower((string)$row['name'])); ?>" data-collection="<?php echo htmlspecialchars(strtolower($collection)); ?>" data-subcategory="<?php echo htmlspecialchars(strtolower($subcategory)); ?>">
              <td><img class="products-table__thumb" src="/Cakeouflage-E-commerce<?php echo $row['featured_image']; ?>" alt="<?php echo htmlspecialchars((string)$row['name']); ?>"></td>
              <td>
                <p class="products-title"><?php echo $row['name']; ?></p>
                <p class="products-subtitle">ID #<?php echo (int)$row['id']; ?></p>
              </td>
              <td><?php echo $collection !== '' ? $collection : '—'; ?></td>
              <td><?php echo $subcategory !== '' ? $subcategory : '—'; ?></td>
              <td><span class="status-badge status-badge--<?php echo htmlspecialchars($status); ?>"><?php echo ucfirst($status); ?></span></td>
              <td><span class="products-price">₹<?php echo $price; ?></span></td>
              <td>
                <div class="products-actions">
                  <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="product-action product-action--edit" title="Edit product">✏ Edit</a>
                  <a href="delete-product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')" class="product-action product-action--delete" title="Delete product">🗑 Delete</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="products-grid" id="productsCards">
      <?php foreach ($products as $row): ?>
        <?php
          $statusRaw = strtolower(trim((string)($row['status'] ?? '')));
          if ($statusRaw === 'draft' || $statusRaw === 'hidden' || $statusRaw === 'active') {
              $status = $statusRaw;
          } elseif (isset($row['is_active']) && (int)$row['is_active'] === 0) {
              $status = 'hidden';
          } else {
              $status = 'active';
          }
          $collection = (string)($row['collection'] ?? '');
          $subcategory = (string)($row['subcategory'] ?? '');
          $price = $row['discount_price'] ?: $row['starting_price'];
        ?>
        <article class="product-card product-row" data-name="<?php echo htmlspecialchars(strtolower((string)$row['name'])); ?>" data-collection="<?php echo htmlspecialchars(strtolower($collection)); ?>" data-subcategory="<?php echo htmlspecialchars(strtolower($subcategory)); ?>">
          <div class="product-card__media">
            <img src="/Cakeouflage-E-commerce<?php echo $row['featured_image']; ?>" alt="<?php echo htmlspecialchars((string)$row['name']); ?>">
          </div>
          <div class="product-card__body">
            <h3><?php echo $row['name']; ?></h3>
            <div class="product-card__meta"><?php echo $collection !== '' ? $collection : '—'; ?> / <?php echo $subcategory !== '' ? $subcategory : '—'; ?></div>
            <div class="product-card__status"><span class="status-badge status-badge--<?php echo htmlspecialchars($status); ?>"><?php echo ucfirst($status); ?></span></div>
            <div class="product-card__price">₹<?php echo $price; ?></div>
            <div class="product-card__actions">
              <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="product-action product-action--edit">Edit</a>
              <a href="delete-product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')" class="product-action product-action--delete">Delete</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="products-pagination" aria-label="Pagination">
      <span>Showing <strong id="visibleRange">1-<?php echo count($products); ?></strong> of <?php echo count($products); ?></span>
      <div class="products-pagination__controls">
        <span class="products-page-btn is-disabled">Prev</span>
        <span class="products-page-btn is-active">1</span>
        <span class="products-page-btn is-disabled">Next</span>
      </div>
    </div>
  </div>
</section>

<script>
  (function () {
    const search = document.getElementById('productSearch');
    const collection = document.getElementById('collectionFilter');
    const subcategory = document.getElementById('subcategoryFilter');
    const rows = Array.from(document.querySelectorAll('.product-row'));
    const visibleCount = document.getElementById('visibleCount');
    const visibleRange = document.getElementById('visibleRange');

    function normalize(v) {
      return String(v || '').toLowerCase().trim();
    }

    function applyFilters() {
      const q = normalize(search ? search.value : '');
      const c = normalize(collection ? collection.value : '');
      const s = normalize(subcategory ? subcategory.value : '');
      let visible = 0;

      rows.forEach((row) => {
        const name = normalize(row.getAttribute('data-name'));
        const rc = normalize(row.getAttribute('data-collection'));
        const rs = normalize(row.getAttribute('data-subcategory'));
        const ok = (!q || name.includes(q)) && (!c || rc === c) && (!s || rs === s);
        row.style.display = ok ? '' : 'none';
        if (ok) visible += 1;
      });

      if (visibleCount) visibleCount.textContent = String(visible);
      if (visibleRange) visibleRange.textContent = visible > 0 ? ('1-' + visible) : '0-0';
    }

    ['input', 'change'].forEach((evt) => {
      if (search) search.addEventListener(evt, applyFilters);
      if (collection) collection.addEventListener(evt, applyFilters);
      if (subcategory) subcategory.addEventListener(evt, applyFilters);
    });
  })();
</script>

</div>
</div>
</body>
</html>