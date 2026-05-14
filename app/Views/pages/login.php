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
        <a href="/Cakeouflage-E-commerce/forgot-password" class="link text-sm">Forgot password?</a>
        </div>
        <button class="btn btn--primary btn--lg btn--block" type="submit">Sign In</button>
        <p id="loginStatus" class="form-feedback" aria-live="polite"></p>
      </form>

      <p class="auth-card__footer-link">Don't have an account? <a href="/Cakeouflage-E-commerce/register" class="link">Create one →</a></p>
    </div>
  </div>
</main>

<script>
document.getElementById("loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  const payload = {
    email: formData.get("email"),
    password: formData.get("password")
  };

  try {
    const res = await fetch(window.BASE_URL + "/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(payload),
      credentials: "include"
    });

    const data = await res.json();

    if (data.success) {

      const params = new URLSearchParams(window.location.search);
      let redirect = params.get("redirect");

      if (redirect) {
        // ✅ FIXED logic
        if (redirect.startsWith("http")) {
          window.location.href = redirect;
        } else {
          window.location.href = window.BASE_URL + redirect;
        }
      } else {
        window.location.href = window.BASE_URL + "/account";
      }

    } else {
      document.getElementById("loginStatus").textContent = data.message || "Login failed";
    }

  } catch (err) {
    console.error(err);
    document.getElementById("loginStatus").textContent = "Something went wrong";
  }
});
</script>