<?php
/**
 * Cakeouflage — Homepage
 * Dependencies: $featuredCategories, $bestsellerProducts, $testimonials
 */
$featuredCategories = $featuredCategories ?? [];
$bestsellerProducts = $bestsellerProducts ?? [];
$testimonials       = $testimonials ?? [];
$homeAssetBase      = $baseUrl . '/client/assets/images/home';
$collectionAssetMap = [
    'cakes' => $homeAssetBase . '/collection-birthday.svg',
    'wedding-cakes' => $homeAssetBase . '/collection-wedding.svg',
    'cupcakes' => $homeAssetBase . '/collection-cupcakes.svg',
    'eggless' => $homeAssetBase . '/collection-eggless.svg',
];

$signatureCollections = [];
foreach (array_slice($featuredCategories, 0, 4) as $cat) {
    if (!is_array($cat)) {
        continue;
    }

    $signatureCollections[] = [
        'name'  => (string)($cat['name'] ?? 'Collection'),
        'slug'  => (string)($cat['slug'] ?? ''),
        'href'  => '/shop?cat=' . rawurlencode((string)($cat['slug'] ?? '')),
        'image' => (string)($cat['image'] ?? ($collectionAssetMap[(string)($cat['slug'] ?? '')] ?? ($homeAssetBase . '/collection-birthday.svg'))),
        'meta'  => !empty($cat['product_count']) ? ((int)$cat['product_count']) . ' creations' : 'Made to order',
        'note'  => 'Elegant finishes, fresh bakes, and detail-led presentation.',
    ];
}

if (empty($signatureCollections)) {
    $signatureCollections = [
        [
            'name' => 'Birthday Cakes',
            'slug' => 'cakes',
            'href' => '/shop?cat=cakes',
            'image' => $homeAssetBase . '/collection-birthday.svg',
            'meta' => 'Most loved',
            'note' => 'Clean designs, playful themes, and celebration-ready delivery.',
        ],
        [
            'name' => 'Wedding Cakes',
            'slug' => 'wedding-cakes',
            'href' => '/custom-cake-inquiry',
            'image' => $homeAssetBase . '/collection-wedding.svg',
            'meta' => 'Statement pieces',
            'note' => 'Tall tiers, floral finishes, and premium dessert-table styling.',
        ],
        [
            'name' => 'Cupcakes',
            'slug' => 'cupcakes',
            'href' => '/shop?cat=cupcakes',
            'image' => $homeAssetBase . '/collection-cupcakes.svg',
            'meta' => 'Party friendly',
            'note' => 'Small-format indulgence for gifting, events, and dessert bars.',
        ],
        [
            'name' => 'Eggless Specials',
            'slug' => 'eggless',
            'href' => '/shop?filter=eggless',
            'image' => $homeAssetBase . '/collection-eggless.svg',
            'meta' => 'Customer favourite',
            'note' => 'Soft textures and full flavour without compromising on finish.',
        ],
    ];
}

$editorialMoments = [
    [
        'eyebrow' => 'Studio',
        'title' => 'Soft-finish celebration cakes',
        'copy' => 'Balanced colour palettes, smooth frosting, and details that photograph beautifully.',
        'image' => $homeAssetBase . '/gallery-studio.svg',
        'class' => 'is-tall',
    ],
    [
        'eyebrow' => 'Detail',
        'title' => 'Textured piping and florals',
        'copy' => 'Built for close-up moments as much as for the full table reveal.',
        'image' => $homeAssetBase . '/gallery-detail.svg',
        'class' => '',
    ],
    [
        'eyebrow' => 'Kitchen',
        'title' => 'Fresh production every day',
        'copy' => 'Batch baking, finishing, and boxing handled in-house.',
        'image' => $homeAssetBase . '/gallery-kitchen.svg',
        'class' => '',
    ],
    [
        'eyebrow' => 'Moments',
        'title' => 'Designed for birthdays, weddings, and gifting',
        'copy' => 'A homepage should feel like a premium cake studio, not a crowded catalogue.',
        'image' => $homeAssetBase . '/gallery-moments.svg',
        'class' => 'is-wide',
    ],
];

$customShowcase = [
    [
        'title' => 'Floral Buttercream',
        'copy' => 'Soft-toned finishes for intimate celebrations and elegant milestone tables.',
        'image' => $homeAssetBase . '/custom-floral.svg',
    ],
    [
        'title' => 'Theme Cakes for Kids',
        'copy' => 'Character-led cakes that still look polished instead of noisy.',
        'image' => $homeAssetBase . '/custom-kids.svg',
    ],
    [
        'title' => 'Luxury Tier Cakes',
        'copy' => 'Clean structure, refined detailing, and statement presentation for high-value events.',
        'image' => $homeAssetBase . '/custom-tier.svg',
    ],
];

if (empty($bestsellerProducts)) {
    $bestsellerProducts = [
        [
            'name' => 'Blush Bloom Cake',
            'slug' => 'blush-bloom-cake',
            'href' => '/shop',
            'thumb' => $homeAssetBase . '/product-blush-bloom.svg',
            'min_price' => 1299,
            'short_description' => 'Soft buttercream finish with a premium celebration look.',
            'dietary_tag' => 'eggless',
        ],
        [
            'name' => 'Midnight Cocoa Luxe',
            'slug' => 'midnight-cocoa-luxe',
            'href' => '/shop',
            'thumb' => $homeAssetBase . '/product-midnight-cocoa.svg',
            'min_price' => 1499,
            'short_description' => 'Dark chocolate layers styled for elegant gifting and events.',
            'dietary_tag' => 'regular',
        ],
        [
            'name' => 'Party Swirl Cupcake Box',
            'slug' => 'party-swirl-cupcake-box',
            'href' => '/shop?cat=cupcakes',
            'thumb' => $homeAssetBase . '/product-party-swirl.svg',
            'min_price' => 799,
            'short_description' => 'Colour-balanced cupcakes finished for birthdays and dessert bars.',
            'dietary_tag' => 'eggless',
        ],
        [
            'name' => 'Pearl Tier Celebration',
            'slug' => 'pearl-tier-celebration',
            'href' => '/custom-cake-inquiry',
            'thumb' => $homeAssetBase . '/product-pearl-tier.svg',
            'min_price' => 2199,
            'short_description' => 'A polished statement cake for milestone celebrations and premium orders.',
            'dietary_tag' => 'regular',
        ],
    ];
}

$homeTestimonials = !empty($testimonials) ? array_slice($testimonials, 0, 2) : [
    [
        'name' => 'Priya Mehta',
        'role' => 'Birthday Order',
        'text' => 'The cake looked premium, travelled perfectly, and tasted even better than it looked.',
        'initial' => 'P',
    ],
    [
        'name' => 'Rohan Thakkar',
        'role' => 'Anniversary Surprise',
        'text' => 'Minimal design, great finish, on-time delivery. Exactly the kind of bakery experience we wanted.',
        'initial' => 'R',
    ],
];
?>

<section class="home-hero" aria-label="Cakeouflage hero">
  <div class="home-hero__media" aria-hidden="true">
    <video
      class="home-hero__video"
      autoplay
      muted
      loop
      playsinline
      preload="metadata"
      poster="<?= htmlspecialchars($homeAssetBase . '/hero-poster.svg', ENT_QUOTES, 'UTF-8') ?>"
    >
      <source src="<?= $baseUrl ?>/client/assets/images/intro.mp4" type="video/mp4">
    </video>
  </div>
  <div class="home-hero__overlay"></div>

  <div class="container home-hero__inner">
    <div class="home-hero__copy" data-animate="fade-up">
      
      <h1 class="home-hero__title">Handcrafted patisserie </h1>
      <p class="home-hero__subtitle">
     We bake sweet wonderful happy memories
      </p>

   <?php /*
     <div class="home-hero__actions">
        <a href="<?= $baseUrl ?>/shop" class="btn btn--primary btn--lg">Order a Cake</a>
        <a href="<?= $baseUrl ?>/custom-cake-inquiry" class="btn btn--secondary btn--lg">Design Custom Cake</a>
      </div>


      <div class="home-hero__chips" aria-label="Highlights">
        <span>Same-day delivery in Nashik</span>
        <span>Eggless options available</span>
        <span>Customised celebration designs</span>
      </div>
      */ ?>
    </div>
   <?php /*
    <div class="home-hero__rail" data-animate="fade-in">
      <article class="hero-photo-card hero-photo-card--top">
        <div class="hero-photo-card__media">
          <img src="<?= htmlspecialchars($homeAssetBase . '/hero-frame-1.svg', ENT_QUOTES, 'UTF-8') ?>" alt="Cakeouflage celebration cake" loading="eager" onerror="this.remove()">
        </div>
        
        <div class="hero-photo-card__body">
          <span class="hero-photo-card__label">Signature Finish</span>
          <strong>Editorial-style cakes for modern celebrations</strong>
        </div>
      </article>

      <article class="hero-photo-card hero-photo-card--bottom">
        <div class="hero-photo-card__media">
          <img src="<?= htmlspecialchars($homeAssetBase . '/hero-frame-2.svg', ENT_QUOTES, 'UTF-8') ?>" alt="Close detail of Cakeouflage piping work" loading="lazy" onerror="this.remove()">
        </div>
        <div class="hero-photo-card__body">
          <span class="hero-photo-card__label">Hand-finished Daily</span>
          <strong>Built for birthdays, weddings, gifting, and intimate events</strong>
        </div>
      </article>
    </div>
     */ ?>
  </div>

  <div class="container">
    <div class="home-hero__metrics" aria-label="Brand metrics">
      <div class="home-metric">
        <strong>500+</strong>
        <span>Celebrations served</span>
      </div>
      <div class="home-metric">
        <strong>4.9/5</strong>
        <span>Customer rating</span>
      </div>
      <div class="home-metric">
        <strong>Eggless</strong>
        <span>Available across popular ranges</span>
      </div>
      <div class="home-metric">
        <strong>Same-day</strong>
        <span>Delivery for eligible Nashik orders</span>
      </div>
    </div>
  </div>
</section>

<section class="home-section home-section--collections" aria-label="Signature collections">
  <div class="container">
    <div class="home-section-heading home-section-heading--split">
      <div>
        <span class="home-kicker">Signature Collections</span>
        <h2>More image-led, less cluttered, and easier to browse on mobile.</h2>
      </div>
      <p>
        The homepage now leads with visuals first. These category cards do the heavy lifting
        without forcing users through too much text before they can shop.
      </p>
    </div>

    <div class="collection-grid">
      <?php foreach ($signatureCollections as $collection): ?>
        <a href="<?= htmlspecialchars((string)($collection['href'] ?? ('/shop?cat=' . rawurlencode((string)$collection['slug']))), ENT_QUOTES, 'UTF-8') ?>" class="collection-card">
          <div class="collection-card__media">
            <img
              src="<?= htmlspecialchars((string)$collection['image'], ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars((string)$collection['name'], ENT_QUOTES, 'UTF-8') ?>"
              loading="lazy"
              onerror="this.remove()"
            >
          </div>
          <div class="collection-card__body">
            <div class="collection-card__meta"><?= htmlspecialchars((string)$collection['meta'], ENT_QUOTES, 'UTF-8') ?></div>
            <h3><?= htmlspecialchars((string)$collection['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars((string)$collection['note'], ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
 <?php /*
<section class="home-section home-section--story" aria-label="Craft story">
  <div class="container home-story">
    <div class="home-story__intro">
      <span class="home-kicker">The Atelier Feel</span>
      <h2>A bakery homepage should feel like stepping into the studio.</h2>
      <p>
        Instead of stacking every feature equally, this layout gives priority to the work itself:
        rich visuals, refined spacing, and a small amount of copy that helps visitors choose fast.
      </p>
      <div class="home-story__points">
        <div>
          <strong>Minimal first impression</strong>
          <span>One hero message, two actions, zero visual noise.</span>
        </div>
        <div>
          <strong>Photo-led storytelling</strong>
          <span>Large frames let the cakes sell the brand before the copy does.</span>
        </div>
        <div>
          <strong>Mobile-first browsing</strong>
          <span>Every section stacks cleanly and keeps buttons within thumb reach.</span>
        </div>
      </div>
    </div>

    <div class="editorial-grid">
      <?php foreach ($editorialMoments as $moment): ?>
        <article class="editorial-card <?= htmlspecialchars((string)$moment['class'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="editorial-card__media">
            <img
              src="<?= htmlspecialchars((string)$moment['image'], ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars((string)$moment['title'], ENT_QUOTES, 'UTF-8') ?>"
              loading="lazy"
              onerror="this.remove()"
            >
          </div>
          <div class="editorial-card__content">
            <span><?= htmlspecialchars((string)$moment['eyebrow'], ENT_QUOTES, 'UTF-8') ?></span>
            <h3><?= htmlspecialchars((string)$moment['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars((string)$moment['copy'], ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
*/ ?>
<section class="home-section home-section--showcase section--tinted" aria-label="Custom cake showcase">
  <div class="container">
    <div class="home-section-heading">
      <span class="home-kicker">Custom Cake Showcase</span>
      <h2>Use the homepage to present signature styles, not just generic promises.</h2>
      <p>
        These cards should eventually use your best real photos. The structure is ready now,
        and the design still holds together until media is uploaded.
      </p>
    </div>

    <div class="showcase-grid">
      <?php foreach ($customShowcase as $item): ?>
        <article class="showcase-card">
          <div class="showcase-card__media">
            <img
              src="<?= htmlspecialchars((string)$item['image'], ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars((string)$item['title'], ENT_QUOTES, 'UTF-8') ?>"
              loading="lazy"
              onerror="this.remove()"
            >
          </div>
          <div class="showcase-card__body">
            <h3><?= htmlspecialchars((string)$item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars((string)$item['copy'], ENT_QUOTES, 'UTF-8') ?></p>
            <a href="/custom-cake-inquiry" class="showcase-card__link">Start an enquiry</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
 <?php /*
<section class="home-section home-section--products" aria-label="Bestsellers">
  <div class="container">
    <div class="home-section-heading home-section-heading--split">
      <div>
        <span class="home-kicker">Customer Favourites</span>
        <h2>Only the strongest products should appear here.</h2>
      </div>
      <p>
        Four cards are enough for the homepage. The goal is to create momentum into the shop,
        not recreate the full catalogue above the fold.
      </p>
    </div>

    <div class="product-grid home-product-grid">
      <?php if (!empty($bestsellerProducts)): ?>
        <?php foreach (array_slice($bestsellerProducts, 0, 4) as $product): ?>
          <?php
          $thumb = product_image_url((string)($product['thumb'] ?? $product['featured_image'] ?? ''), (string)($product['category_slug'] ?? ''));
          $productName = htmlspecialchars((string)($product['name'] ?? 'Cake'), ENT_QUOTES, 'UTF-8');
          $productSlug = htmlspecialchars((string)($product['slug'] ?? ''), ENT_QUOTES, 'UTF-8');
          $productHref = htmlspecialchars((string)($product['href'] ?? ('/product/' . $productSlug)), ENT_QUOTES, 'UTF-8');
          $productPrice = number_format((float)($product['min_price'] ?? $product['starting_price'] ?? 0));
          $dietaryTag = (string)($product['dietary_tag'] ?? '');
          ?>
          <article class="product-card">
            <a class="product-card__image-wrap" href="<?= $productHref ?>">
              <img
                class="product-card__image"
                src="<?= htmlspecialchars($thumb, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= $productName ?>"
                loading="lazy"
                width="400"
                height="300"
                onerror="this.onerror=null;this.src='<?= htmlspecialchars(product_image_placeholder((string)($product['category_slug'] ?? '')), ENT_QUOTES, 'UTF-8') ?>';"
              >
            </a>
            <div class="product-card__body">
              <div class="product-card__meta">
                <span class="badge badge--neutral">Bestseller</span>
                <?php if ($dietaryTag !== '' && $dietaryTag !== 'regular'): ?>
                  <span class="tag"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $dietaryTag)), ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
              </div>
              <h3 class="product-card__name">
                <a href="<?= $productHref ?>"><?= $productName ?></a>
              </h3>
              <p class="product-card__desc"><?= htmlspecialchars((string)($product['short_description'] ?? 'Freshly baked and finished for celebration-ready gifting.'), ENT_QUOTES, 'UTF-8') ?></p>
              <div class="product-card__price-row">
                <span class="product-card__price-label">From</span>
                <span class="price-text price-text--sm">₹<?= $productPrice ?></span>
              </div>
              <div class="product-card__actions">
                <a class="btn btn--primary btn--sm" href="<?= $productHref ?>">View Details</a>
                <a class="btn btn--secondary btn--sm" href="/custom-cake-inquiry">Customise</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <?php for ($i = 1; $i <= 4; $i++): ?>
          <article class="product-card product-card--placeholder" aria-hidden="true">
            <div class="product-card__image-wrap"></div>
            <div class="product-card__body">
              <div class="product-card__meta">
                <span class="badge badge--neutral">Preview</span>
              </div>
              <h3 class="product-card__name">Signature Cake <?= $i ?></h3>
              <p class="product-card__desc">Upload real product photography to make this grid feel premium immediately.</p>
              <div class="product-card__price-row">
                <span class="product-card__price-label">From</span>
                <span class="price-text price-text--sm">₹1,200</span>
              </div>
            </div>
          </article>
        <?php endfor; ?>
      <?php endif; ?>
    </div>

    <div class="home-products__footer">
      <a href="/shop" class="btn btn--secondary btn--lg">Browse Full Collection</a>
    </div>
  </div>
</section>
*/ ?>
 <?php /*
<section class="home-section home-section--proof" aria-label="Social proof">
  <div class="container home-proof">
    <div class="home-proof__stats">
      <span class="home-kicker">Quiet Proof</span>
      <h2>Keep trust visible, but don’t let it overpower the visuals.</h2>
      <div class="home-proof__grid">
        <article>
          <strong>Fresh daily</strong>
          <p>Everyday production instead of freezer-first stock.</p>
        </article>
        <article>
          <strong>Custom-led</strong>
          <p>Birthday, wedding, gifting, and event-focused orders.</p>
        </article>
        <article>
          <strong>Direct support</strong>
          <p>Quick contact through phone and WhatsApp for fast decisions.</p>
        </article>
      </div>
    </div>
    </section>


    <div class="home-proof__quotes">
      <?php foreach ($homeTestimonials as $quote): ?>
        <article class="home-quote">
          <p><?= htmlspecialchars((string)$quote['text'], ENT_QUOTES, 'UTF-8') ?></p>
          <div class="home-quote__author">
            <span><?= htmlspecialchars(strtoupper(substr((string)($quote['initial'] ?? $quote['name'] ?? 'C'), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
            <div>
              <strong><?= htmlspecialchars((string)($quote['name'] ?? 'Cakeouflage customer'), ENT_QUOTES, 'UTF-8') ?></strong>
              <small><?= htmlspecialchars((string)($quote['role'] ?? 'Customer'), ENT_QUOTES, 'UTF-8') ?></small>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
*/ ?>
<section style="padding:80px 20px; background:#F8D8DE;">

  <div style="max-width:1100px; margin:auto; text-align:center;">

    <!-- Heading -->
    <h2 style="
      color:#80001F;
      font-size:32px;
      margin-bottom:10px;
      font-weight:600;
    ">
      Sweet Words from Our Customers
    </h2>

    <p style="color:#80001F; opacity:0.7; margin-bottom:50px;">
      Every cake tells a story — here’s what our clients say 💕
    </p>

    <!-- Grid -->
    <div style="
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
      gap:25px;
    ">

      <?php foreach ($homeTestimonials as $quote): ?>

        <div style="
          background:#F1F1F1;
          border-radius:20px;
          padding:25px;
          text-align:left;
          transition:0.3s;
          box-shadow:0 8px 20px rgba(128,0,31,0.08);
        "
        onmouseover="this.style.transform='translateY(-6px)'"
        onmouseout="this.style.transform='translateY(0)'"
        >

          <!-- Quote -->
          <p style="
            color:#333;
            font-size:15px;
            line-height:1.6;
            margin-bottom:20px;
          ">
            “<?= htmlspecialchars((string)$quote['text'], ENT_QUOTES, 'UTF-8') ?>”
          </p>

          <!-- Author -->
          <div style="display:flex; align-items:center; gap:12px;">

            <div style="
              width:45px;
              height:45px;
              border-radius:50%;
              background:#80001F;
              display:flex;
              align-items:center;
              justify-content:center;
              color:#fff;
              font-weight:bold;
              font-size:16px;
            ">
              <?= htmlspecialchars(strtoupper(substr((string)($quote['initial'] ?? $quote['name'] ?? 'C'), 0, 1)), ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div>
              <strong style="color:#80001F;">
                <?= htmlspecialchars((string)($quote['name'] ?? 'Cakeouflage customer'), ENT_QUOTES, 'UTF-8') ?>
              </strong>
              <br>
              <small style="color:#555;">
                <?= htmlspecialchars((string)($quote['role'] ?? 'Customer'), ENT_QUOTES, 'UTF-8') ?>
              </small>
            </div>

          </div>

        </div>

      <?php endforeach; ?>

    </div>

  </div>

</section>
<section class="home-section home-section--cta" aria-label="Closing call to action">
  <div class="container">
    <div class="home-cta">
      <span class="home-kicker home-kicker--light">Ready to Order</span>
      <h2>Fresh visuals, demo products, and a cleaner buying path are now built in.</h2>
      <p>
        You can keep these dummy assets while the site is under review, then replace them section by
        section with real bakery photography and launch-ready product media.
      </p>
      <div class="home-cta__actions">
        <a href="/shop" class="btn btn--white btn--lg">Shop Now</a>
        <a href="/contact" class="btn btn--outline btn--lg">Talk to Us</a>
      </div>
    </div>
  </div>
</section>
