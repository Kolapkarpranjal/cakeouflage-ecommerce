<?php
require_once "../app/services/MailService.php";

use App\Services\MailService;
$conn = new mysqli("localhost","root","","cakeouflage");

// 🔒 SAFETY
$id = (int)$_POST['order_id'];
$status = $_POST['status'];

// ✅ ALLOWED STATUS ONLY
$allowed = ['pending','confirmed','in_preparation','completed','cancelled'];

if (!in_array($status, $allowed)) {
    die("Invalid status");
}

// 🔥 UPDATE
$conn->query("UPDATE orders SET order_status='$status' WHERE id=$id");

if ($status == 'confirmed') {

$order = $conn->query("
    SELECT * FROM orders 
    WHERE id = $id
")->fetch_assoc();

$itemsResult = $conn->query("
    SELECT * FROM order_items 
    WHERE order_id = $id
");

$itemNames = [];

while ($item = $itemsResult->fetch_assoc()) {
    $itemNames[] = $item['product_name_snapshot'];
}

$itemNames = implode(', ', $itemNames);

try {

    MailService::sendPaymentConfirmedEmail(
        $order['customer_email'],
        $order['customer_name'],
        $order['order_number'],
        $itemNames,
        $order['grand_total'],
        $order['customer_phone']
    );
MailService::sendAdminPaymentConfirmedEmail(
        $order['order_number'],
        $order['customer_name'],
        $order['customer_phone'],
        $itemNames,
        $order['grand_total']
    );
} catch (\Throwable $e) {

    error_log("Confirm Mail Failed: " . $e->getMessage());

}

}
// 🔥 GET ORDER DATA
$orderRes = $conn->query("SELECT * FROM orders WHERE id=$id");
$order = $orderRes->fetch_assoc();

$itemsResult = $conn->query("
    SELECT * FROM order_items 
    WHERE order_id = $id
");

$itemNames = [];

while ($item = $itemsResult->fetch_assoc()) {
    $itemNames[] = $item['product_name_snapshot'];
}

$itemNames = implode(', ', $itemNames);






$customerName = $order['customer_name'];
$customerEmail = $order['customer_email'];
$customerPhone = preg_replace('/\D/', '', $order['customer_phone']);

if (strpos($customerPhone, '91') !== 0) {
    $customerPhone = '91' . $customerPhone;
}

$customerPhone = '+' . $customerPhone;
$upiLink = "upi://pay?pa=test@upi&pn=Cakeouflage&am=".$order['grand_total'];
// 🔥 COMMON PARAMS

// ✅ FETCH CRM SETTINGS

$settingKey = '';

if ($status == 'confirmed') {
    $settingKey = 'payment_confirmed';
}

if ($status == 'cancelled') {
    $settingKey = 'reject_order';
}

if ($status == 'completed') {
    $settingKey = 'ready_order';
}

$crmResult = $conn->query("
    SELECT * FROM crm_settings
    WHERE setting_key = '$settingKey'
    LIMIT 1
");

$crm = $crmResult->fetch_assoc();

if (!$crm || !$crm['is_enabled']) {

    die("CRM disabled");
}
  $params = [

    "api_token" => $crm['api_token'],

    "contact_name" => $customerName,
    "contact_phone" => $customerPhone,
    "contact_email" => $customerEmail,

    "contact.first_name" => $customerName,
    "contact.phone" => $customerPhone,
    "contact.email" => $customerEmail,

"contact.orderid" => $order['order_number'],
"contact.amount" => $order['grand_total'],
"contact.item" => $itemNames,
"contact.upi_link" => $upiLink,
];


// ✅ PAYMENT VERIFIED
if ($status == 'confirmed') {

   $url = $crm['endpoint'];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

$response = curl_exec($ch);
//echo $response;
//exit;
error_log("VERIFY PAYMENT RESPONSE: " . $response);

curl_close($ch);
}

if ($status == 'cancelled') {

$order = $conn->query("
    SELECT * FROM orders 
    WHERE id = $id
")->fetch_assoc();

$itemsResult = $conn->query("
    SELECT * FROM order_items 
    WHERE order_id = $id
");

$itemNames = [];

while ($item = $itemsResult->fetch_assoc()) {
    $itemNames[] = $item['product_name_snapshot'];
}

$itemNames = implode(', ', $itemNames);

try {

    MailService::sendOrderRejectedEmail(
        $order['customer_email'],
        $order['customer_name'],
        $order['order_number'],
        $itemNames,
        $order['grand_total'],
        $order['customer_phone']
    );
MailService::sendAdminOrderRejectedEmail(
    $order['order_number'],
    $order['customer_name'],
    $order['customer_phone'],
    $itemNames,
    $order['grand_total']
);
} catch (\Throwable $e) {

    error_log("Rejected Mail Failed: " . $e->getMessage());

}

}
if ($status == 'completed') {

$order = $conn->query("
    SELECT * FROM orders 
    WHERE id = $id
")->fetch_assoc();

$itemsResult = $conn->query("
    SELECT * FROM order_items 
    WHERE order_id = $id
");

$itemNames = [];

while ($item = $itemsResult->fetch_assoc()) {
    $itemNames[] = $item['product_name_snapshot'];
}

$itemNames = implode(', ', $itemNames);

try {

    MailService::sendOrderReadyEmail(
        $order['customer_email'],
        $order['customer_name'],
        $order['order_number'],
        $itemNames,
        $order['grand_total'],
        $order['customer_phone']
    );
MailService::sendAdminOrderReadyEmail(
    $order['order_number'],
    $order['customer_name'],
    $order['customer_phone'],
    $itemNames,
    $order['grand_total']
);
} catch (\Throwable $e) {

    error_log("Ready Mail Failed: " . $e->getMessage());

}

$url = $crm['endpoint'];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

$response = curl_exec($ch);

error_log("READY ORDER RESPONSE: " . $response);

curl_close($ch);


}

// ❌ REJECT ORDER WHATSAPP
if ($status == 'cancelled') {

    $url = "https://admin.aibunty.com/api/automations/69fd79be56d0e/execute";

    $ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

$response = curl_exec($ch);

error_log("REPAYMENT RESPONSE: " . $response);

curl_close($ch);
}

// 🔥 OPTIONAL (NEXT STEP - message trigger placeholder)
// if($status == 'confirmed') { send message }
// if($status == 'cancelled') { send message }

header("Location: orders.php");
exit;
?>