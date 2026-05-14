<?php
$pageTitle = "CRM Settings";
include "layout.php";

$conn = new mysqli("localhost", "root", "", "cakeouflage");
$result = $conn->query("SELECT * FROM crm_settings");
?>
<style>
.crm-settings-shell {
    max-width: 600px;
    margin: 0 auto 32px auto;
    background: var(--admin-surface, #fffdfd);
    border-radius: 22px;
    box-shadow: 0 14px 30px rgba(96, 18, 45, 0.08);
    border: 1px solid rgba(128, 0, 31, 0.10);
    padding: 0 0 18px 0;
}
.crm-settings-shell__head {
    padding: 24px 28px 10px 28px;
    border-bottom: 1px solid rgba(128, 0, 31, 0.08);
    background: linear-gradient(180deg, #fff8fa 0%, #fff 100%);
    border-radius: 22px 22px 0 0;
}
.crm-settings-shell__head h2 {
    margin: 0 0 6px 0;
    font-family: 'DM Serif Display', Georgia, serif;
    color: var(--admin-burgundy, #80001F);
    font-size: 1.45rem;
    font-weight: 400;
}
.crm-settings-shell__desc {
    color: #8f7681;
    font-size: 0.98rem;
    margin-bottom: 0;
}
.crm-settings-form {
    padding: 22px 28px 0 28px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.crm-settings-form label {
    font-size: 0.97rem;
    color: #6e2a3e;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
}
.crm-settings-form input[type="text"] {
    width: 100%;
    min-height: 44px;
    border-radius: 11px;
    border: 1px solid rgba(128, 0, 31, 0.16);
    background: linear-gradient(180deg, #fffefe, #fff8fa);
    color: #432530;
    padding: 0 12px;
    font: inherit;
    font-size: 1rem;
    box-sizing: border-box;
    margin-bottom: 2px;
    transition: border-color 150ms, box-shadow 150ms, background 150ms;
}
.crm-settings-form input[type="text"]:focus {
    outline: none;
    border-color: var(--admin-burgundy, #80001F);
    box-shadow: 0 0 0 3px rgba(128, 0, 31, 0.10);
}
.crm-settings-form .crm-switch {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
}
.crm-switch input[type="checkbox"] {
    width: 38px;
    height: 22px;
    appearance: none;
    background: #f8d8de;
    border-radius: 999px;
    position: relative;
    outline: none;
    cursor: pointer;
    transition: background 0.2s;
    border: 1.5px solid #e7b1c0;
}
.crm-switch input[type="checkbox"]:checked {
    background: var(--admin-burgundy, #80001F);
    border-color: var(--admin-burgundy, #80001F);
}
.crm-switch input[type="checkbox"]::before {
    content: '';
    position: absolute;
    top: 2.5px;
    left: 3px;
    width: 17px;
    height: 17px;
    background: #fff;
    border-radius: 50%;
    transition: transform 0.2s;
    box-shadow: 0 2px 6px rgba(128,0,31,0.08);
}
.crm-switch input[type="checkbox"]:checked::before {
    transform: translateX(15px);
}
.crm-switch label {
    margin: 0;
    font-size: 1rem;
    color: #6e2a3e;
    font-weight: 500;
}
.crm-settings-form button {
    margin-top: 18px;
    padding: 12px 0;
    background: var(--admin-burgundy, #80001F);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 1.08rem;
    font-weight: 600;
    box-shadow: 0 4px 16px rgba(128,0,31,0.08);
    transition: background 0.18s, transform 0.18s;
    cursor: pointer;
    width: 100%;
    letter-spacing: 0.01em;
}
.crm-settings-form button:hover {
    background: var(--admin-burgundy-dark, #5f0017);
    transform: translateY(-1px);
}
@media (max-width: 700px) {
    .crm-settings-shell, .crm-settings-form {
        padding-left: 10px;
        padding-right: 10px;
    }
}
</style>
<div class="crm-settings-shell">
    <div class="crm-settings-shell__head">
        <h2>CRM Sync Settings</h2>
        <div class="crm-settings-shell__desc">Configure your CRM integration endpoints and tokens. Toggle enable/disable as needed.</div>
    </div>
    <?php while($row = $result->fetch_assoc()) { ?>
        <form class="crm-settings-form" method="POST" action="update_crm_settings.php">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <label for="setting_key_<?= $row['id'] ?>">Setting</label>
            <input type="text" id="setting_key_<?= $row['id'] ?>" value="<?= ucwords(str_replace('_',' ', $row['setting_key'])) ?>" readonly style="background:#f8d8de; color:#80001F; font-weight:600; cursor:not-allowed;">
            <label for="endpoint_<?= $row['id'] ?>">Endpoint URL</label>
            <input type="text" id="endpoint_<?= $row['id'] ?>" name="endpoint" value="<?= htmlspecialchars($row['endpoint']) ?>" required>
            <label for="api_token_<?= $row['id'] ?>">API Token</label>
            <input type="text" id="api_token_<?= $row['id'] ?>" name="api_token" value="<?= htmlspecialchars($row['api_token']) ?>" required>
            <div class="crm-switch">
                <input type="checkbox" id="is_enabled_<?= $row['id'] ?>" name="is_enabled" value="1" <?= $row['is_enabled'] ? 'checked' : '' ?>>
                <label for="is_enabled_<?= $row['id'] ?>">Enabled</label>
            </div>
            <button type="submit">Save Settings</button>
        </form>
    <?php } ?>
</div>
<!-- layout.php renders sidebar and header automatically -->