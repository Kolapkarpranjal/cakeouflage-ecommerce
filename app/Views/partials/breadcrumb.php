<?php if (is_array($breadcrumbs) && count($breadcrumbs) > 0): ?>
<section class="page-banner">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a>
      <?php foreach ($breadcrumbs as $crumb): ?>
        <span>/</span>
        <?php if (isset($crumb['href'])): ?>
          <a href="<?= htmlspecialchars((string)$crumb['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$crumb['label'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php else: ?>
          <strong><?= htmlspecialchars((string)$crumb['label'], ENT_QUOTES, 'UTF-8') ?></strong>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</section>
<?php endif; ?>
