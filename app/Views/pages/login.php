<main class="section" data-page="login">
  <div class="container card auth-card">
    <h1>Login</h1>
    <form class="form-grid" id="loginForm" method="post" action="#">
      <label class="form-control">
        <span>Email</span>
        <input type="email" name="email" required />
      </label>
      <label class="form-control">
        <span>Password</span>
        <input type="password" name="password" required />
      </label>
      <button class="btn btn--primary" type="submit">Sign In</button>
    </form>
    <p><a href="/forgot-password">Forgot your password?</a></p>
    <p id="loginStatus" class="text-muted"></p>
  </div>
</main>
