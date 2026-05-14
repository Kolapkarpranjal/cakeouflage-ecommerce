<?php

$conn = new mysqli("localhost", "root", "", "cakeouflage");

$id = (int)$_POST['id'];

$endpoint = $_POST['endpoint'];

$apiToken = $_POST['api_token'];

$isEnabled = isset($_POST['is_enabled']) ? 1 : 0;

$stmt = $conn->prepare("
    UPDATE crm_settings
    SET endpoint=?, api_token=?, is_enabled=?
    WHERE id=?
");

$stmt->bind_param(
    "ssii",
    $endpoint,
    $apiToken,
    $isEnabled,
    $id
);

$stmt->execute();

header("Location: crm_settings.php");

exit;