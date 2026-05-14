<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="Cakeouflage premium bakery in Nashik. Shop cakes, gifting hampers, and cake-making workshops." />
  <meta name="csrf-token" content="<?= htmlspecialchars((string)$csrfToken, ENT_QUOTES, 'UTF-8') ?>" />
  <script>
  window.__csrf = "<?= htmlspecialchars((string)$csrfToken, ENT_QUOTES, 'UTF-8') ?>";
</script>
<script>
  window.BASE_URL = "/Cakeouflage-E-commerce";
</script>
  <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" />
  <meta property="og:description" content="We bake sweet wonderful happy memories" />
  <meta property="og:type" content="website" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Cormorant+Garamond:ital@0;1&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
 <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/tokens.css" />
<link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/base.css" />
<link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/layout.css" />
<link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/components.css" />
<link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/pages.css" />
<link rel="stylesheet" href="/Cakeouflage-E-commerce/client/assets/css/responsive.css" />
</head>
<body>
