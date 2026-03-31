<section class="section section--compact auth-shell" data-page="reset-password">
  <article class="card auth-card">
    <h1>Choose a new password</h1>
    <form id="resetPasswordForm" class="form-grid" novalidate>
      <label class="form-control"><span>Email</span><input type="email" name="email" value="<?= htmlspecialchars((string)($_GET['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required /></label>
      <label class="form-control"><span>Reset Token</span><input type="text" name="token" value="<?= htmlspecialchars((string)($_GET['token'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required /></label>
      <label class="form-control"><span>New Password</span><input type="password" name="password" minlength="8" required /></label>
      <button class="btn btn--primary" type="submit">Reset Password</button>
    </form>
    <p id="resetPasswordStatus" class="text-muted"></p>
  </article>
</section>