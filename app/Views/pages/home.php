<?php
/**
 * Cakeouflage — Homepage
 * Dependencies: $featuredCategories, $bestsellerProducts, $testimonials, $faqs
 */
$featuredCategories = $featuredCategories ?? [];
$bestsellerProducts = $bestsellerProducts ?? [];
$testimonials       = $testimonials ?? [];
$faqs               = $faqs ?? [];
?>

<!-- ════════════════════════════════════════════════════════════
     1. HERO SECTION
     ════════════════════════════════════════════════════════════ -->
<section class="hero-section" aria-label="Hero">
  <div class="container hero-inner">

    <!-- Left: Copy -->
    <div class="hero-copy" data-animate="fade-up">
      <div class="hero-eyebrow">✦ Nashik's Favourite Patisserie</div>
      <h1 class="hero-title">
        Handcrafted with<br>
        <em>Love &amp; Artistry</em>
      </h1>
      <p class="hero-subtitle">
        Every cake is a small piece of edible art — baked fresh, decorated by hand,
        and delivered to your doorstep in Nashik.
      </p>
      <div class="hero-cta-row">
        <a href="/shop" class="btn btn--primary btn--lg">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Shop Now
        </a>
        <a href="/shop?filter=custom" class="btn btn--secondary btn--lg">Design a Custom Cake</a>
      </div>
      <div class="hero-trust">
        <div class="hero-trust__item"><span>🎂</span> 500+ Happy Orders</div>
        <div class="hero-trust__item"><span>⭐</span> 4.9 Rating</div>
        <div class="hero-trust__item"><span>🚚</span> Same-day Delivery</div>
      </div>
    </div>

    <!-- Right: Visual -->
    <div class="hero-visual" data-animate="fade-in">
      <div class="hero-dot"></div>
      <div class="hero-image-card">
        <img src="/uploads/media/hero-cake.jpg" alt="Signature Cakeouflage creation" loading="eager" fetchpriority="high" onerror="this.style.display='none'">
        <div class="hero-image-badge">
          <strong>Handcrafted Daily</strong>
          <small>Fresh from our Nashik kitchen</small>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     2. FEATURED CATEGORIES
     ════════════════════════════════════════════════════════════ -->
<section class="featured-cats section--tinted" aria-label="Shop by Category">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">Browse by Category</p>
      <h2>What are you craving?</h2>
      <p class="section-heading__sub">From moist celebration cakes to bite-sized cupcakes — we've got every sweet occasion covered.</p>
    </div>

    <div class="featured-cats__grid category-grid" id="categoryGrid">
      <?php if (!empty($featuredCategories)): ?>
        <?php foreach ($featuredCategories as $cat): ?>
          <a href="/shop?cat=<?= rawurlencode((string)$cat['slug']) ?>" class="category-card">
            <?php if (!empty($cat['image'])): ?>
              <img src="<?= htmlspecialchars((string)$cat['image'], ENT_QUOTES, 'UTF-8') ?>"
                   alt="<?= htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?>"
                   class="category-card__image" loading="lazy">
            <?php else: ?>
              <div class="category-card__icon">🎂</div>
            <?php endif; ?>
            <span class="category-card__name"><?= htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php if (!empty($cat['product_count'])): ?>
              <span class="category-card__count"><?= (int)$cat['product_count'] ?> items</span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <?php
        $defaultCats = [
          ['icon' => '🎂', 'name' => 'Celebration Cakes', 'slug' => 'cakes'],
          ['icon' => '🧁', 'name' => 'Cupcakes',          'slug' => 'cupcakes'],
          ['icon' => '🥐', 'name' => 'Pastries & Tarts',  'slug' => 'pastries'],
          ['icon' => '🍪', 'name' => 'Cookies',           'slug' => 'cookies'],
          ['icon' => '🎁', 'name' => 'Gift Boxes',        'slug' => 'gift-boxes'],
          ['icon' => '🌸', 'name' => 'Seasonal Specials', 'slug' => 'seasonal'],
        ];
        foreach ($defaultCats as $cat): ?>
          <a href="/shop?cat=<?= rawurlencode((string)$cat['slug']) ?>" class="category-card">
            <div class="category-card__icon"><?= $cat['icon'] ?></div>
            <span class="category-card__name"><?= htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?></span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     3. BESTSELLERS
     ════════════════════════════════════════════════════════════ -->
<section class="bestsellers" aria-label="Bestsellers">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">Customer Favourites</p>
      <h2>Our Bestsellers</h2>
      <p class="section-heading__sub">The treats our customers keep coming back for — made fresh every single day.</p>
    </div>

    <div class="bestsellers__grid product-grid" id="homeBestsellers">
      <?php if (!empty($bestsellerProducts)): ?>
        <?php foreach ($bestsellerProducts as $p): ?>
          <?php include __DIR__ . '/../partials/product-card.php'; ?>
        <?php endforeach; ?>
      <?php else: ?>
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div class="product-card product-card--skeleton" aria-hidden="true">
            <div class="product-card__image-wrap skeleton"></div>
            <div class="product-card__body">
              <div class="skeleton" style="height:0.8rem;width:60%;border-radius:4px;margin-bottom:0.5rem"></div>
              <div class="skeleton" style="height:1rem;width:90%;border-radius:4px;margin-bottom:0.5rem"></div>
              <div class="skeleton" style="height:0.7rem;width:75%;border-radius:4px;margin-bottom:1rem"></div>
              <div class="skeleton" style="height:2.4rem;border-radius:var(--radius-full)"></div>
            </div>
          </div>
        <?php endfor; ?>
      <?php endif; ?>
    </div>

    <div class="bestsellers__footer">
      <a href="/shop" class="btn btn--secondary btn--lg">View All Products</a>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     4. CUSTOM CAKE CTA
     ════════════════════════════════════════════════════════════ -->
<section class="custom-cta" aria-label="Custom Cake Order">
  <div class="custom-cta__inner container">
    <div class="hero-eyebrow custom-cta__eyebrow" style="display:inline-flex;margin-bottom:var(--space-4)">✦ Personalised Just for You</div>
    <h2>Dream it. We'll Bake it.</h2>
    <p>
      Want a cake that tells your story? Whether it's a character cake for your little one,
      a floral masterpiece for a wedding, or a branded cake for your business — we craft it from scratch.
    </p>
    <a href="/shop?filter=custom" class="btn btn--white btn--xl">Start Your Custom Order</a>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     5. BAKING COURSE PROMO
     ════════════════════════════════════════════════════════════ -->
<section class="course-promo section--pink" aria-label="Baking Course">
  <div class="container course-promo__inner">

    <div class="course-promo__text" data-animate="fade-up">
      <div class="eyebrow">Learn the Craft</div>
      <h2>Become a Baker.<br>Starting from Zero.</h2>
      <p style="color:var(--color-muted);font-size:var(--text-md);line-height:var(--leading-relaxed);margin-bottom:0">
        Join our hands-on professional baking course and learn the exact techniques used in the Cakeouflage kitchen.
        Beginners welcome — no experience needed.
      </p>
      <div class="course-promo__benefits">
        <div class="course-promo__benefit">
          <div class="course-promo__benefit-icon">🎓</div>
          <div class="course-promo__benefit-text">
            <strong>Certification Included</strong>
            <p>Receive a Cakeouflage verified certificate on completion</p>
          </div>
        </div>
        <div class="course-promo__benefit">
          <div class="course-promo__benefit-icon">🧑‍🍳</div>
          <div class="course-promo__benefit-text">
            <strong>Small Batch Learning</strong>
            <p>Max 8 students per batch for personal attention</p>
          </div>
        </div>
        <div class="course-promo__benefit">
          <div class="course-promo__benefit-icon">📦</div>
          <div class="course-promo__benefit-text">
            <strong>Kit Provided</strong>
            <p>All tools and ingredients included in course fee</p>
          </div>
        </div>
      </div>
      <a href="/course" class="btn btn--primary btn--lg">Explore Course Details</a>
    </div>

    <div class="course-promo__visual" data-animate="fade-in">
      <div class="course-promo__card">
        <img src="/uploads/media/course-cover.jpg" alt="Baking course at Cakeouflage" loading="lazy" onerror="this.style.display='none'">
      </div>
      <div class="course-promo__stat" style="bottom:-1rem;left:-1.5rem">
        <div>
          <div class="course-promo__stat-number">200+</div>
          <div class="course-promo__stat-label">Graduates so far</div>
        </div>
        <span style="font-size:2rem">🎂</span>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     6. WHY CHOOSE US
     ════════════════════════════════════════════════════════════ -->
<section class="why-section" aria-label="Why Cakeouflage">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">The Cakeouflage Promise</p>
      <h2>Why Our Customers Love Us</h2>
    </div>

    <div class="why-grid">
      <div class="why-card">
        <div class="why-card__icon">🌿</div>
        <h3>100% Fresh Ingredients</h3>
        <p>We source locally, bake daily, and never freeze our products.</p>
      </div>
      <div class="why-card">
        <div class="why-card__icon">🎨</div>
        <h3>Handcrafted Designs</h3>
        <p>Every decoration is hand-piped by our in-house artists.</p>
      </div>
      <div class="why-card">
        <div class="why-card__icon">🥚</div>
        <h3>Eggless Options</h3>
        <p>Delicious eggless variants available across all categories.</p>
      </div>
      <div class="why-card">
        <div class="why-card__icon">🚚</div>
        <h3>Same-Day Delivery</h3>
        <p>Order by noon for same-day delivery in Nashik city.</p>
      </div>
      <div class="why-card">
        <div class="why-card__icon">💬</div>
        <h3>WhatsApp Support</h3>
        <p>Chat with us directly for custom orders and tracking updates.</p>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     7. TESTIMONIALS
     ════════════════════════════════════════════════════════════ -->
<section class="testimonials-section section--tinted" aria-label="Customer Reviews">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">What Our Customers Say</p>
      <h2>Sweet Words from Happy People</h2>
    </div>

    <div class="testimonials-section__grid testimonials-grid">
      <?php
      $defaultTestimonials = [
        ['name' => 'Priya Mehta',    'role' => 'Birthday Order',      'rating' => 5, 'text' => 'The floral cake was absolutely stunning — looked even better in person than in the photos! Everyone at the party couldn\'t stop complimenting it.', 'initial' => 'P'],
        ['name' => 'Rohan Thakkar', 'role' => 'Wedding Anniversary', 'rating' => 5, 'text' => 'We\'ve ordered for three anniversaries in a row now. The taste is unbeatable and delivery is always on time. Cakeouflage is our go-to!', 'initial' => 'R'],
        ['name' => 'Sneha Patil',   'role' => 'Corporate Gifting',   'rating' => 5, 'text' => 'Ordered 40 cupcakes for our office Diwali party. The packaging was beautiful and the eggless option meant everyone could enjoy them.', 'initial' => 'S'],
      ];
      $items = !empty($testimonials) ? $testimonials : $defaultTestimonials;
      foreach ($items as $t): ?>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">
            <?= str_repeat('★', (int)($t['rating'] ?? 5)) . str_repeat('☆', 5 - (int)($t['rating'] ?? 5)) ?>
          </div>
          <div class="testimonial-card__quote">"</div>
          <p class="testimonial-card__text"><?= htmlspecialchars((string)$t['text'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar"><?= htmlspecialchars(strtoupper(substr((string)($t['initial'] ?? $t['name']), 0, 1)), ENT_QUOTES, 'UTF-8') ?></div>
            <div>
              <div class="testimonial-card__name"><?= htmlspecialchars((string)$t['name'], ENT_QUOTES, 'UTF-8') ?></div>
              <div class="testimonial-card__role"><?= htmlspecialchars((string)($t['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     8. INSTAGRAM / GALLERY GRID
     ════════════════════════════════════════════════════════════ -->
<section class="gallery-section" aria-label="Our Gallery">
  <div class="container">
    <div class="section-heading">
      <p class="eyebrow">From Our Kitchen</p>
      <h2>A Peek at What We Bake</h2>
    </div>

    <div class="gallery-grid">
      <?php for ($i = 1; $i <= 6; $i++): ?>
        <div class="gallery-grid__item">
          <img src="/uploads/media/gallery-<?= $i ?>.jpg" alt="Cakeouflage creation <?= $i ?>" loading="lazy" onerror="this.style.display='none'">
          <div class="gallery-grid__overlay">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </div>
        </div>
      <?php endfor; ?>
    </div>
    <p class="gallery-section__tagline">
      Follow us on <a href="https://instagram.com/cakeouflage" target="_blank" rel="noopener noreferrer">@cakeouflage</a> for daily updates
    </p>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     9. FAQ
     ════════════════════════════════════════════════════════════ -->
<section class="faq-section section--pink" aria-label="Frequently Asked Questions">
  <div class="container faq-section__inner">
    <div class="section-heading">
      <p class="eyebrow">Got Questions?</p>
      <h2>Frequently Asked Questions</h2>
    </div>

    <div class="faq-list" id="faqList">
      <?php
      $defaultFaqs = [
        ['q' => 'Do you offer same-day delivery in Nashik?',
         'a' => 'Yes! Orders placed before 12 PM are eligible for same-day delivery within Nashik city limits. Delivery charges and slot availability are shown at checkout.'],
        ['q' => 'Can I customise a cake design?',
         'a' => 'Absolutely. We specialise in custom cakes. Share your reference image via WhatsApp or our custom order form and our team will get back to you with a quote within a few hours.'],
        ['q' => 'Are eggless options available?',
         'a' => 'Yes, most of our cakes, cupcakes, and pastries have an eggless variant available. Look for the "Eggless" tag on the product page or filter by Eggless in the shop.'],
        ['q' => 'How far in advance should I place my order?',
         'a' => 'For standard products, 24 hours is sufficient. For custom or elaborate designs, we recommend placing your order at least 3–5 days in advance.'],
        ['q' => 'Do you deliver outside Nashik?',
         'a' => 'Currently we deliver within Nashik. For outstation gifting, we offer dry hampers and cookie boxes that can be couriered. Contact us for availability.'],
      ];
      $items = !empty($faqs) ? $faqs : $defaultFaqs;
      foreach ($items as $i => $faq): ?>
        <div class="faq-item" data-faq>
          <button type="button" class="faq-item__trigger" aria-expanded="false" aria-controls="faq-body-<?= $i ?>">
            <?= htmlspecialchars((string)$faq['q'], ENT_QUOTES, 'UTF-8') ?>
            <div class="faq-item__icon" aria-hidden="true">+</div>
          </button>
          <div class="faq-item__body" id="faq-body-<?= $i ?>" role="region">
            <p class="faq-item__answer"><?= htmlspecialchars((string)$faq['a'], ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════════════════════
     HOMEPAGE SCRIPTS
     ════════════════════════════════════════════════════════════ -->
<script>
// FAQ accordion
document.querySelectorAll('[data-faq]').forEach(function(item) {
  var btn = item.querySelector('.faq-item__trigger');
  btn.addEventListener('click', function() {
    var open = item.classList.contains('is-open');
    document.querySelectorAll('[data-faq].is-open').forEach(function(el) {
      el.classList.remove('is-open');
      el.querySelector('.faq-item__trigger').setAttribute('aria-expanded', 'false');
    });
    if (!open) {
      item.classList.add('is-open');
      btn.setAttribute('aria-expanded', 'true');
    }
  });
});

// Scroll-triggered animations
if (window.IntersectionObserver) {
  var io = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
      if (e.isIntersecting) { e.target.style.animationPlayState = 'running'; io.unobserve(e.target); }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('[data-animate]').forEach(function(el) {
    el.style.animationFillMode = 'both';
    el.style.animationPlayState = 'paused';
    el.classList.add('anim-' + el.dataset.animate.replace('-',''));
    io.observe(el);
  });
}
</script>