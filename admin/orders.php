<?php
$pageTitle = "Orders";
include "layout.php";

$conn = new mysqli("localhost","root","","cakeouflage");

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<style>
  .orders-shell {
    background: #fff;
    border: 1px solid rgba(128, 0, 31, 0.12);
    border-radius: 18px;
    box-shadow: 0 14px 28px rgba(68, 16, 34, 0.08);
    overflow: hidden;
  }

  .orders-shell__head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid rgba(128, 0, 31, 0.09);
    background: linear-gradient(180deg, #fff8fa 0%, #fff 100%);
  }

  .orders-shell__head h3 {
    margin: 0;
    font-family: 'DM Serif Display', Georgia, serif;
    font-weight: 400;
    color: #80001F;
    font-size: 1.35rem;
  }

  .orders-shell__meta {
    font-size: 0.8rem;
    color: #8f7681;
  }

  .orders-table-wrap {
    overflow: auto;
  }

  .orders-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
  }

  .orders-table th,
  .orders-table td {
    padding: 12px 14px;
    border-bottom: 1px solid rgba(128, 0, 31, 0.08);
    text-align: left;
    vertical-align: top;
  }

  .orders-table th {
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.09em;
    color: #80001F;
    background: #fff6f8;
    font-weight: 600;
  }

  .orders-table tbody tr:hover {
    background: #fff9fb;
  }

  .order-id {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 999px;
    background: #f8d8de;
    color: #80001F;
    font-weight: 700;
    font-size: 0.78rem;
  }

  .customer-name {
    font-weight: 600;
    color: #2d1f25;
  }

  .customer-phone {
    color: #7f6973;
    font-size: 0.82rem;
    margin-top: 2px;
  }

  .price-highlight {
    font-weight: 700;
    color: #80001F;
    font-size: 0.98rem;
  }

  .status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 0.73rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  
 .status.pending {
  background: #fff2cf;
  color: #9a5b00;
}

.status.confirmed {
  background: #dcfce7;
  color: #166534;
}

.status.in_preparation {
  background: #fff2cf;
  color: #9a5b00;
}

.status.completed {
  background: #e0e7ff;
  color: #3730a3;
}

.status.cancelled {
  background: #fee2e2;
  color: #991b1b;
}


  .status-dropdown {
    margin-top: 7px;
    padding: 8px 10px;
    border-radius: 10px;
    border: 1px solid rgba(128, 0, 31, 0.18);
    background: #fff;
    font: inherit;
    font-size: 0.82rem;
    color: #4b343d;
  }

  .status-dropdown:focus {
    outline: none;
    border-color: #80001F;
    box-shadow: 0 0 0 3px rgba(128, 0, 31, 0.14);
  }

  .order-date {
    color: #7f6973;
    font-size: 0.83rem;
    white-space: nowrap;
  }

  .btn {
    background: #80001F;
    color: #fff;
    padding: 8px 13px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-block;
    transition: background 180ms ease, transform 180ms ease;
  }

  .btn:hover {
    background: #5f0017;
    transform: translateY(-1px);
  }
</style>

<div class="orders-shell">
  <div class="orders-shell__head">
    <h3>Orders</h3>
    <div class="orders-shell__meta">Manage and update order statuses</div>
  </div>

  <div class="orders-table-wrap">
  <table class="orders-table">
  <tr>
    <th>Order</th>
    <th>Customer</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
  </tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>

  <td><span class="order-id">#<?php echo $row['order_number']; ?></span></td>
  <td>
    <div class="customer-name"><?php echo $row['customer_name']; ?></div>
    <div class="customer-phone"><?php echo $row['customer_phone']; ?></div>
  </td>
  <td><span class="price-highlight">₹<?php echo $row['grand_total']; ?></span></td>

  <!-- ✅ STATUS COLUMN -->
<td>

  <!-- STATUS -->
  <span class="status <?php echo $row['order_status']; ?>">
  <?php
$statusMap = [
  'pending' => 'Pending',
  'confirmed' => 'Confirmed',
  'in_preparation' => 'Preparing',
  'completed' => 'Delivered',
  'cancelled' => 'Rejected'
];

echo $statusMap[$row['order_status']] ?? $row['order_status'];
?>
  </span>

  <?php if($row['order_status'] == 'pending'): ?>

  <div style="margin-top:8px; display:flex; gap:6px;">

    <!-- ✔ APPROVE -->
    <form method="POST" action="update_order.php">
      <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
      <input type="hidden" name="status" value="confirmed">
 <button 
  class="btn" 
  style="background:#16a34a;" 
  onclick="return confirm('Approve order?')"
>
✔
</button>
    </form>

    <!-- ❌ REJECT -->
    <form method="POST" action="update_order.php">
      <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
      <input type="hidden" name="status" value="cancelled">
  <button 
  class="btn" 
  style="background:#dc2626;" 
onclick="return confirm('Reject order?')"
>
❌
</button>
    </form>

  
  </div>

  <?php endif; ?>
<?php if($row['order_status'] == 'confirmed'): ?>

<div style="margin-top:8px;">

<form method="POST" action="update_order.php">

    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

    <input type="hidden" name="status" value="completed">

    <button 
        class="btn" 
        style="background:#2563eb;"
        onclick="return confirm('Mark order ready?')"
    >
        🚚 Ready
    </button>

</form>


</div>

<?php endif; ?>

</td>

  <td><span class="order-date"><?php echo $row['created_at']; ?></span></td>
<td>
  <a href="order_details.php?id=<?php echo $row['id']; ?>" class="btn">
    View
  </a>
</td>
</tr>

<?php endwhile; ?>

</table>
  </div>

</div>

</div>
</div>

</body>
</html>