<?php /* Cakeouflage — Login */ ?>
<main class="section section--auth" data-page="login">
  <div class="auth-card-wrap">
    <div class="auth-card">
      <div class="auth-card__brand">
        <span class="auth-card__logomark">🎂</span>
        <span class="auth-card__brandname">Cakeouflage</span>
        <p class="auth-card__tagline">We bake sweet wonderful happy memories</p>
      </div>

      <h1 class="auth-card__title">Sign In</h1>
      <p class="auth-card__desc">Welcome back! Access your orders, wishlist, and profile.</p>

      <form class="form-grid" id="loginForm" novalidate>
        <label class="form-control">
          <span class="form-label">Email Address <span class="form-required">*</span></span>
          <input type="email" name="email" required autocomplete="email" placeholder="you@email.com">
        </label>
        <label class="form-control">
          <span class="form-label">Password <span class="form-required">*</span></span>
          <div class="input-with-action">
            <input type="password" name="password" id="loginPassword" required autocomplete="current-password" placeholder="Your password">
            <button type="button" class="input-toggle-pw" aria-label="Toggle password visibility" data-target="loginPassword">👁</button>
          </div>
        </label>
        <div class="auth-card__links-row">
          <a href="/forgot-password" class="link text-sm">Forgot password?</a>
        </div>
        <button class="btn btn--primary btn--lg btn--block" type="submit">Sign In</button>
        <p id="loginStatus" class="form-feedback" aria-live="polite"></p>
      </form>

      <p class="auth-card__footer-link">Don't have an account? <a href="/Cakeouflage-E-commerce/register" class="link">Create one →</a></p>
    </div>
  </div>
</main>
