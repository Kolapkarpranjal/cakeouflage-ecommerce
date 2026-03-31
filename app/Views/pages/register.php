<main class="section" data-page="register">
  <div class="container card auth-card">
    <h1>Create Account</h1>
    <form class="form-grid" id="registerForm" method="post" action="#">
      <label class="form-control">
        <span>Full Name</span>
        <input type="text" name="full_name" required />
      </label>
      <label class="form-control">
        <span>Email</span>
        <input type="email" name="email" required />
      </label>
      <label class="form-control">
        <span>Phone</span>
        <input type="text" name="phone" required />
      </label>
      <label class="form-control">
        <span>Password</span>
        <input type="password" name="password" required />
      </label>
      <button class="btn btn--primary" type="submit">Register</button>
    </form>
    <p id="registerStatus" class="text-muted"></p>
  </div>
</main>
