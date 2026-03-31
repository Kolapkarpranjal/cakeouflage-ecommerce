<section class="section section--compact" data-page="admin-communications">
  <article class="card" style="margin-bottom: var(--space-4);">
    <h2>Communication Control Center</h2>
    <p class="text-muted">SMTP settings below now drive real queued email delivery. WhatsApp template drafting, Meta approval sync, event mappings, test sends, and usage logs are managed from the dedicated WhatsApp admin pages.</p>
    <div class="toolbar-actions">
      <a class="btn btn--secondary" href="/admin/whatsapp/meta-integration">Meta Integration</a>
      <a class="btn btn--secondary" href="/admin/whatsapp/templates">WhatsApp Templates</a>
      <a class="btn btn--secondary" href="/admin/whatsapp/mappings">Event Mappings</a>
      <a class="btn btn--secondary" href="/admin/whatsapp/logs">WhatsApp Logs</a>
    </div>
  </article>

  <div class="admin-panel-grid admin-panel-grid--two">
    <article class="card">
      <h2>SMTP Settings</h2>
      <form id="smtpSettingsForm" class="form-grid" novalidate>
        <div class="form-row-two">
          <label class="form-control"><span>Host</span><input type="text" name="host" /></label>
          <label class="form-control"><span>Port</span><input type="number" name="port" min="1" /></label>
        </div>
        <div class="form-row-two">
          <label class="form-control"><span>Username</span><input type="text" name="username" /></label>
          <label class="form-control"><span>Password</span><input type="password" name="password" /></label>
        </div>
        <div class="form-row-two">
          <label class="form-control"><span>From Name</span><input type="text" name="from_name" /></label>
          <label class="form-control"><span>From Email</span><input type="email" name="from_email" /></label>
        </div>
        <div class="form-row-two">
          <label class="form-control"><span>Encryption</span>
            <select name="encryption">
              <option value="none">None</option>
              <option value="ssl">SSL</option>
              <option value="tls">TLS</option>
            </select>
          </label>
          <label class="checkbox-row"><input type="checkbox" name="is_active" /> Active</label>
        </div>
        <button class="btn btn--primary" type="submit">Save SMTP</button>
      </form>
      <form id="smtpTestForm" class="form-grid" style="margin-top: var(--space-4);" novalidate>
        <label class="form-control"><span>Test Email Recipient</span><input type="email" name="to" required /></label>
        <button class="btn btn--secondary" type="submit">Queue Test Email</button>
      </form>
      <p id="smtpStatus" class="text-muted">Queued SMTP test emails are delivered by the queue worker using the saved host, port, auth, and encryption settings.</p>
    </article>

    <article class="card">
      <h2>WhatsApp Settings</h2>
      <form id="whatsappSettingsForm" class="form-grid" novalidate>
        <label class="form-control"><span>Provider</span><input type="text" name="provider_name" /></label>
        <label class="form-control"><span>API Base URL</span><input type="text" name="api_base_url" /></label>
        <label class="form-control"><span>API Key</span><input type="password" name="api_key" /></label>
        <div class="form-row-two">
          <label class="form-control"><span>Phone Number ID</span><input type="text" name="phone_number_id" /></label>
          <label class="form-control"><span>Business Account ID</span><input type="text" name="business_account_id" /></label>
        </div>
        <label class="form-control"><span>Webhook Verify Token</span><input type="text" name="webhook_verify_token" /></label>
        <label class="checkbox-row"><input type="checkbox" name="is_active" /> Active</label>
        <button class="btn btn--primary" type="submit">Save WhatsApp</button>
      </form>
      <p id="whatsappStatus" class="text-muted">These base settings remain available for compatibility, but Meta-connected template management should be completed from the dedicated WhatsApp screens.</p>
    </article>
  </div>

  <article class="card" style="margin-top: var(--space-4);">
    <h2>Communication Templates</h2>
    <div class="admin-table-wrap">
      <table class="admin-table" id="commTemplatesTable">
        <thead>
          <tr>
            <th>Channel</th>
            <th>Event</th>
            <th>Subject</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <p id="commTemplateStatus" class="text-muted"></p>
  </article>

  <article class="card" style="margin-top: var(--space-4);">
    <h2>Communication Logs</h2>
    <div class="admin-table-wrap">
      <table class="admin-table" id="commLogsTable">
        <thead>
          <tr>
            <th>Time</th>
            <th>Channel</th>
            <th>Event</th>
            <th>Recipient</th>
            <th>Status</th>
            <th>Retry</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <p id="commLogsStatus" class="text-muted"></p>
  </article>
</section>
