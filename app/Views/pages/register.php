<?php /* Cakeouflage — Register */ ?>
<main class="section section--auth" data-page="register">
  <div class="auth-card-wrap auth-card-wrap--wide">
    <div class="auth-card">
      <div class="auth-card__brand">
        <span class="auth-card__logomark">🎂</span>
        <span class="auth-card__brandname">Cakeouflage</span>
        <p class="auth-card__tagline">We bake sweet wonderful happy memories</p>
      </div>

      <h1 class="auth-card__title">Create Account</h1>
      <p class="auth-card__desc">Join us and enjoy faster checkout, order tracking, and birthday surprises!</p>

      <form class="form-grid" id="registerForm" novalidate>
        <div class="form-row-2">
          <label class="form-control">
            <span class="form-label">Full Name <span class="form-required">*</span></span>
            <input type="text" name="full_name" required autocomplete="name" placeholder="Priya Sharma">
          </label>
          <label class="form-control">
            <span class="form-label">Phone <span class="form-required">*</span></span>
            <input type="tel" name="phone" required autocomplete="tel" placeholder="+91 98765 43210">
          </label>
        </div>
        <label class="form-control">
          <span class="form-label">Email Address <span class="form-required">*</span></span>
          <input type="email" name="email" required autocomplete="email" placeholder="you@email.com">
        </label>
        <div class="form-row-2">
          <label class="form-control">
            <span class="form-label">Password <span class="form-required">*</span></span>
            <div class="input-with-action">
              <input type="password" name="password" id="regPassword" required autocomplete="new-password" minlength="8" placeholder="Min. 8 characters">
              <button type="button" class="input-toggle-pw" aria-label="Toggle password visibility" data-target="regPassword">👁</button>
            </div>
          </label>
          <label class="form-control">
            <span class="form-label">Date of Birthday <span class="form-label-hint">(optional — for birthday treats!)</span></span>
            <input type="date" name="dob">
          </label>
        </div>
        <label class="form-control-check">
          <input type="checkbox" name="agree_terms" required>
          <span>I agree to the <a href="/terms" class="link" target="_blank">Terms &amp; Conditions</a> and <a href="/privacy" class="link" target="_blank">Privacy Policy</a></span>
        </label>
        <button class="btn btn--primary btn--lg btn--block" type="submit">Create Account</button>
        <p id="registerStatus" class="form-feedback" aria-live="polite"></p>
      </form>

      <p class="auth-card__footer-link">Already have an account?    <a href="/Cakeouflage-E-commerce/login" class="link">Sign In →</a></p>
    </div>
  </div>
</main>
