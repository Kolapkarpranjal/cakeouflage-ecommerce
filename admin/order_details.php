<?php



$pageTitle = "Order Details";
include "layout.php";

$conn = new mysqli("localhost","root","","cakeouflage");

$order_id = intval($_GET['id'] ?? 0);

// 🔥 ORDER FETCH
$order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();

// 🔥 ITEMS FETCH (IMPORTANT: table name check kar)
$items = $conn->query("SELECT * FROM order_items WHERE order_id=$order_id");
?>
<?php
function getStatus($s){
  if($s=="pending") return "confirmed";
  return $s;
}
?>
<style>
.container-box {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.06);
  margin-bottom: 20px;
}

.title {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 10px;
}

.status {
  display: inline-block;
  padding: 5px 14px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

/* status colors */
.status.confirmed { background: #dcfce7; color: #166534; }
.status.preparing { background: #fef3c7; color: #92400e; }
.status.delivered { background: #e0e7ff; color: #3730a3; }

.item-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  padding-bottom: 6px;
  border-bottom: 1px dashed #eee;
}

.timeline {
  list-style: none;
  padding-left: 0;
}

.timeline li {
  position: relative;
  padding-left: 18px;
  margin-bottom: 6px;
}

.timeline li::before {
  content: "●";
  position: absolute;
  left: 0;
  color: #e11d48;
}
.btn-back {
  background: #111;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
}

.btn-back:hover {
  background: #333;
}

.container-box {
  transition: 0.2s;
}

.container-box:hover {
  transform: translateY(-3px);
}

.title {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.price-highlight {
  font-size: 18px;
  color: #e11d48;
  font-weight: bold;
}
</style>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
  <h2>Order Details</h2>

  <a href="orders.php" class="btn-back">← Back</a>
</div>

<!-- 🔥 ORDER INFO -->
<div class="container-box">
  <div class="title">#<?php echo $order['order_number']; ?></div>

  <p><strong><?php echo $order['customer_name']; ?></strong></p>
  <p>📞 <?php echo $order['customer_phone']; ?></p>

 <span class="status <?php echo getStatus($order['order_status']); ?>">
  <?php echo strtoupper(getStatus($order['order_status'])); ?>
  </span>
</div>

<!-- 💰 PRICE -->
<div class="container-box">
  <div class="title">💰 Price Details</div>

  <p>Subtotal: ₹<?php echo $order['subtotal']; ?></p>
  <p>Delivery: ₹<?php echo $order['delivery_fee']; ?></p>
<p class="price-highlight">Total: ₹<?php echo $order['grand_total']; ?></p>
</div>

<!-- 🧁 ITEMS -->
<div class="container-box">
  <div class="title">🧁 Items</div>

  <?php while($item = $items->fetch_assoc()): ?>
    <div class="item-row">
      <span><?php echo $item['product_name_snapshot']; ?></span>
      <span>x<?php echo $item['quantity']; ?></span>
    </div>
  <?php endwhile; ?>
</div>

<!-- 📍 TIMELINE -->
<!-- 📍 TIMELINE -->
<div class="container-box">
  <div class="title">📍 Order Timeline</div>

  <ul class="timeline">

    <li>Order Created</li>

    <?php if($order['order_status'] == 'pending'): ?>

      <li>Waiting For Payment Verification</li>

    <?php elseif($order['order_status'] == 'confirmed'): ?>

      <li>Payment Verified</li>
      <li>Preparing</li>

    <?php elseif($order['order_status'] == 'in_preparation'): ?>

      <li>Payment Verified</li>
      <li>Preparing</li>
      <li>Out for Delivery</li>

    <?php elseif($order['order_status'] == 'completed'): ?>

      <li>Payment Verified</li>
      <li>Preparing</li>
      <li>Out for Delivery</li>
      <li>Delivered</li>

    <?php elseif($order['order_status'] == 'cancelled'): ?>

      <li style="color:red;">Payment Not Received</li>
      <li style="color:red;">Order Rejected</li>

    <?php endif; ?>

  </ul>
</div>