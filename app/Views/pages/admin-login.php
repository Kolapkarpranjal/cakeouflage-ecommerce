<section class="admin-auth__card card" data-page="admin-login">
  <h2>Welcome Back</h2>
  <p class="text-muted">Sign in to manage catalog, imports, and media.</p>

  <form id="adminLoginForm" class="form-grid" novalidate>
    <label class="form-control">
      <span>Email</span>
      <input type="email" name="email" placeholder="admin@cakeouflage.com" required />
    </label>
    <label class="form-control">
      <span>Password</span>
      <input type="password" name="password" placeholder="Enter password" required />
    </label>
    <button class="btn btn--primary btn--block" type="submit">Login</button>
  </form>

  <p id="adminLoginStatus" class="text-muted"></p>
</section>
