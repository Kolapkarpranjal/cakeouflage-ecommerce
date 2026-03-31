<aside class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
  <div class="mobile-drawer__panel">
    <button class="mobile-drawer__close" data-mobile-close aria-label="Close menu">Close</button>
    <nav class="mobile-drawer__nav" aria-label="Mobile Navigation">
      <?php foreach ($siteConfig['navLinks'] as $link): ?>
        <a href="<?= htmlspecialchars((string)$link['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$link['label'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</aside>
