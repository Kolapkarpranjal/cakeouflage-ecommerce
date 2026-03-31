<footer class="site-footer">
  <div class="container site-footer__grid">
    <section>
      <h3><?= htmlspecialchars((string)$brand['name'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars((string)$brand['tagline'], ENT_QUOTES, 'UTF-8') ?></p>
      <p><?= htmlspecialchars((string)$siteConfig['contact']['city'], ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars((string)$siteConfig['contact']['phone'], ENT_QUOTES, 'UTF-8') ?></p>
      <p><a href="mailto:<?= htmlspecialchars((string)$siteConfig['contact']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$siteConfig['contact']['email'], ENT_QUOTES, 'UTF-8') ?></a></p>
    </section>
    <section>
      <h4>Quick Links</h4>
      <ul>
        <?php foreach ($siteConfig['navLinks'] as $link): ?>
          <li><a href="<?= htmlspecialchars((string)$link['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$link['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <section>
      <h4>Policies</h4>
      <ul>
        <?php foreach ($siteConfig['footerLinks'] as $link): ?>
          <li><a href="<?= htmlspecialchars((string)$link['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$link['label'], ENT_QUOTES, 'UTF-8') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</footer>
