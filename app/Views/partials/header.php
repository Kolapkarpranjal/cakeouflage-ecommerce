<?php
/**
 * Site header — DB-driven mega menu
 * $navTree is injected by View::render() via CategoryService::getNavTree()
 * Each node: id, parent_id, name, slug, has_children, children[], show_in_menu, is_active
 */
declare(strict_types=1);

use App\Services\CategoryService;

// Helper: resolve category URL (special slugs → dedicated pages)
function catUrl(string $slug): string {
    return CategoryService::categoryUrl($slug);
}

// Current path for active-state detection
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

/** @var list<array<string,mixed>> $navTree */
$navTree = $navTree ?? [];
?>
<!-- Announcement bar -->
<div class="announcement-bar" id="announcementBar">
  <div class="announcement-bar__inner container">
    <span class="announcement-bar__item">🎂 Free delivery in Nashik for orders above ₹500</span>
    <span class="announcement-bar__sep">·</span>
    <span class="announcement-bar__item">Same-day delivery available</span>
    <span class="announcement-bar__sep">·</span>
    <span class="announcement-bar__item">✨ Custom cakes on order</span>
  </div>
  <button class="announcement-bar__close" id="announcementClose" aria-label="Close announcement">×</button>
</div>

<!-- Main header -->
<header class="site-header" id="siteHeader">
  <div class="site-header__inner container">

    <!-- Logo -->
    <a href="/" class="site-logo" aria-label="Cakeouflage — Home">
      <span class="site-logo__mark">C</span>
      <span class="site-logo__text">
        <strong class="site-logo__name">Cakeouflage</strong>
        <span class="site-logo__sub">Handcrafted Patisserie</span>
      </span>
    </a>

    <!-- Primary navigation -->
    <nav class="site-nav" role="navigation" aria-label="Main navigation">
      <ul class="site-nav__list">

        <!-- Static Home link -->
        <li class="site-nav__item">
          <a href="/" class="site-nav__link<?= $currentPath === '/' ? ' is-active' : '' ?>">Home</a>
        </li>

        <?php foreach ($navTree as $root): ?>
          <?php
            $rootUrl  = catUrl($root['slug']);
            $isActive = str_starts_with($currentPath, '/category/' . $root['slug'])
                     || $currentPath === $rootUrl;
            $hasKids  = !empty($root['children']);
            // Get L1 children (direct children of root that are active)
            $l1s = array_filter($root['children'] ?? [], fn($c) => (bool)$c['is_active']);
          ?>
          <li class="site-nav__item<?= $hasKids ? ' has-mega' : '' ?>">
            <a href="<?= htmlspecialchars($rootUrl) ?>"
               class="site-nav__link<?= $isActive ? ' is-active' : '' ?>"
               <?= $hasKids ? 'aria-haspopup="true" aria-expanded="false"' : '' ?>>
              <?= htmlspecialchars($root['name']) ?>
              <?php if ($hasKids): ?><svg class="nav-chevron" viewBox="0 0 12 7" width="10"><path d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg><?php endif; ?>
            </a>

            <?php if ($hasKids): ?>
            <!-- Mega menu panel -->
            <div class="nav-mega" role="region" aria-label="<?= htmlspecialchars($root['name']) ?> submenu">
              <div class="nav-mega__inner container">
                <?php foreach ($l1s as $l1): ?>
                  <?php
                    $l2s = array_filter($l1['children'] ?? [], fn($c) => (bool)$c['is_active']);
                  ?>
                  <div class="nav-mega__col">
                    <a href="<?= htmlspecialchars(catUrl($l1['slug'])) ?>" class="nav-mega__heading">
                      <?= htmlspecialchars($l1['name']) ?>
                    </a>
                    <?php if (!empty($l2s)): ?>
                      <ul class="nav-mega__links">
                        <?php foreach ($l2s as $l2): ?>
                          <li>
                            <a href="<?= htmlspecialchars(catUrl($l2['slug'])) ?>" class="nav-mega__link">
                              <?= htmlspecialchars($l2['name']) ?>
                            </a>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                      <a href="<?= htmlspecialchars(catUrl($l1['slug'])) ?>" class="nav-mega__view-all">
                        View all <?= htmlspecialchars($l1['name']) ?> →
                      </a>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>

                <!-- Mega footer -->
                <div class="nav-mega__footer">
                  <a href="<?= htmlspecialchars($rootUrl) ?>" class="btn btn--sm btn--outline">
                    Browse all <?= htmlspecialchars($root['name']) ?>
                  </a>
                  <a href="/custom-cake-inquiry" class="btn btn--sm btn--primary">✨ Custom Cake</a>
                </div>
              </div>
            </div>
            <?php endif; ?>

          </li>
        <?php endforeach; ?>

        <!-- Static About + Contact -->
        <li class="site-nav__item">
          <a href="/about" class="site-nav__link<?= $currentPath === '/about' ? ' is-active' : '' ?>">About</a>
        </li>
        <li class="site-nav__item">
          <a href="/contact" class="site-nav__link<?= $currentPath === '/contact' ? ' is-active' : '' ?>">Contact</a>
        </li>
      </ul>
    </nav>

    <!-- Action buttons -->
    <div class="site-header__actions">
      <button class="header-action-btn" id="searchToggle" aria-label="Search">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
      </button>
      <a href="/wishlist" class="header-action-btn" aria-label="Wishlist">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </a>
      <a href="/account" class="header-action-btn" aria-label="Account">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
      <a href="/cart" class="header-action-btn header-cart-btn" aria-label="Cart">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span class="cart-bubble" id="cartCount">0</span>
      </a>
      <button class="header-action-btn mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu" aria-expanded="false">
        <span class="hamburger-icon">
          <span></span><span></span><span></span>
        </span>
      </button>
    </div>

  </div>

  <!-- Search overlay -->
  <div class="search-overlay" id="searchOverlay" role="search" aria-hidden="true">
    <div class="search-overlay__inner container">
      <form class="search-overlay__form" action="/shop" method="get">
        <input type="search" name="q" id="searchInput" class="search-overlay__input"
               placeholder="Search for cakes, cupcakes, hampers…" autocomplete="off" aria-label="Search products">
        <button type="submit" class="search-overlay__submit" aria-label="Submit search">
          <svg viewBox="0 0 24 24" width="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        </button>
        <button type="button" class="search-overlay__close" id="searchClose" aria-label="Close search">×</button>
      </form>
    </div>
  </div>
</header>
