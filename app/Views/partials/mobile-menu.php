<?php
/**
 * Mobile drawer — DB-driven accordion menu
 * $navTree injected by View::render()
 */
declare(strict_types=1);
if (!function_exists('catUrl')) {
    function catUrl(string $slug): string {
        return \App\Services\CategoryService::categoryUrl($slug);
    }
}
$navTree = $navTree ?? [];
?>
<div class="mobile-drawer-backdrop" id="mobileBackdrop" aria-hidden="true"></div>

<aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile navigation" aria-hidden="true">
  <div class="mobile-drawer__panel">

    <!-- Header -->
    <div class="mobile-drawer__head">
      <div class="mobile-drawer__logo">
        <span class="site-logo__mark">C</span>
        <span class="site-logo__name">Cakeouflage</span>
        <span class="site-logo__sub-sm">Handcrafted Patisserie</span>
      </div>
      <button class="mobile-drawer__close" id="mobileClose" aria-label="Close menu">
        <svg viewBox="0 0 24 24" width="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="mobile-drawer__nav">
      <ul class="mobile-drawer__list">

        <li class="mobile-drawer__item">
          <a href="/" class="mobile-drawer__link">🏠 Home</a>
        </li>

        <?php foreach ($navTree as $root): ?>
          <?php
            $l1s    = array_filter($root['children'] ?? [], fn($c) => (bool)$c['is_active']);
            $hasKids = !empty($l1s);
            $accId  = 'mob-acc-' . $root['id'];
          ?>
          <li class="mobile-drawer__item">
            <?php if ($hasKids): ?>
              <div class="mobile-acc">
                <button class="mobile-acc__toggle"
                        aria-expanded="false"
                        aria-controls="<?= $accId ?>"
                        data-acc="<?= $accId ?>">
                  <span><?= htmlspecialchars($root['name']) ?></span>
                  <svg class="mobile-acc__chevron" viewBox="0 0 12 7" width="12"><path d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
                </button>
                <div class="mobile-acc__panel" id="<?= $accId ?>" hidden>
                  <a href="<?= htmlspecialchars(catUrl($root['slug'])) ?>" class="mobile-acc__view-all">
                    All <?= htmlspecialchars($root['name']) ?> →
                  </a>
                  <?php foreach ($l1s as $l1): ?>
                    <?php
                      $l2s    = array_filter($l1['children'] ?? [], fn($c) => (bool)$c['is_active']);
                      $hasL2  = !empty($l2s);
                      $l1AccId = 'mob-l1-' . $l1['id'];
                    ?>
                    <?php if ($hasL2): ?>
                      <div class="mobile-acc mobile-acc--nested">
                        <button class="mobile-acc__toggle mobile-acc__toggle--l1"
                                aria-expanded="false"
                                aria-controls="<?= $l1AccId ?>"
                                data-acc="<?= $l1AccId ?>">
                          <span><?= htmlspecialchars($l1['name']) ?></span>
                          <svg class="mobile-acc__chevron" viewBox="0 0 12 7" width="10"><path d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
                        </button>
                        <div class="mobile-acc__panel" id="<?= $l1AccId ?>" hidden>
                          <a href="<?= htmlspecialchars(catUrl($l1['slug'])) ?>" class="mobile-acc__group-link">
                            View all <?= htmlspecialchars($l1['name']) ?>
                          </a>
                          <?php foreach ($l2s as $l2): ?>
                            <a href="<?= htmlspecialchars(catUrl($l2['slug'])) ?>" class="mobile-acc__child-link">
                              <?= htmlspecialchars($l2['name']) ?>
                            </a>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    <?php else: ?>
                      <a href="<?= htmlspecialchars(catUrl($l1['slug'])) ?>" class="mobile-acc__group-link">
                        <?= htmlspecialchars($l1['name']) ?>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php else: ?>
              <a href="<?= htmlspecialchars(catUrl($root['slug'])) ?>" class="mobile-drawer__link">
                <?= htmlspecialchars($root['name']) ?>
              </a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>

        <li class="mobile-drawer__sep"></li>
        <li class="mobile-drawer__item">
          <a href="/about" class="mobile-drawer__link">About Us</a>
        </li>
        <li class="mobile-drawer__item">
          <a href="/contact" class="mobile-drawer__link">Contact</a>
        </li>
      </ul>
    </nav>

    <!-- Footer CTAs -->
    <div class="mobile-drawer__footer">
      <a href="/login" class="btn btn--outline btn--full">Login / Register</a>
      <a href="/cart" class="btn btn--primary btn--full">
        <svg viewBox="0 0 24 24" width="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        View Cart (<span id="mobileCartCount">0</span>)
      </a>
    </div>

  </div>
</aside>

<script>
(function () {
  // Accordion toggle
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-acc]');
    if (!btn) return;
    var panelId = btn.dataset.acc;
    var panel   = document.getElementById(panelId);
    if (!panel) return;
    var expanded = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', String(!expanded));
    if (expanded) { panel.hidden = true; } else { panel.hidden = false; }
  });

  // Open drawer
  var toggleBtn = document.getElementById('mobileMenuToggle');
  var drawer    = document.getElementById('mobileDrawer');
  var backdrop  = document.getElementById('mobileBackdrop');
  var closeBtn  = document.getElementById('mobileClose');

  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    if (backdrop) { backdrop.classList.add('is-visible'); }
    document.body.classList.add('drawer-open');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
  }
  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    if (backdrop) { backdrop.classList.remove('is-visible'); }
    document.body.classList.remove('drawer-open');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
  }

  if (toggleBtn) toggleBtn.addEventListener('click', openDrawer);
  if (closeBtn)  closeBtn.addEventListener('click', closeDrawer);
  if (backdrop)  backdrop.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeDrawer(); });
}());
</script>
