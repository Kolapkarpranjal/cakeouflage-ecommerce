<header class="site-header" id="siteHeader">
  <div class="container site-header__inner">
    <a class="site-logo" href="/">
      <span class="site-logo__mark">C</span>
      <span>
        <strong><?= htmlspecialchars((string)$brand['name'], ENT_QUOTES, 'UTF-8') ?></strong>
        <small><?= htmlspecialchars((string)$brand['tagline'], ENT_QUOTES, 'UTF-8') ?></small>
      </span>
    </a>

    <nav class="site-nav" aria-label="Primary Navigation">
      <?php foreach ($siteConfig['navLinks'] as $link): ?>
        <a href="<?= htmlspecialchars((string)$link['href'], ENT_QUOTES, 'UTF-8') ?>" class="site-nav__link"><?= htmlspecialchars((string)$link['label'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="site-header__actions">
      <a href="/login" class="btn btn--secondary">Account</a>
      <a href="/cart" class="btn btn--primary">Cart <span id="cartCount">0</span></a>
      <button class="mobile-toggle" data-mobile-toggle aria-label="Open menu">Menu</button>
    </div>
  </div>
</header>
