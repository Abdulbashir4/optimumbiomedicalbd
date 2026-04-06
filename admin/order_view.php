<?php
include "../server_connection.php";

if(!isset($_GET['order_id'])){
    echo "Invalid order!";
    exit;
}

$order_id = (int)$_GET['order_id'];

// ❗ POST এলে status update করব
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $order_status   = $_POST['order_status'];
    $payment_status = $_POST['payment_status'];

    $stmt = $conn->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE order_id = ?");
    $stmt->bind_param("ssi", $order_status, $payment_status, $order_id);
    $stmt->execute();
    $stmt->close();

    $msg = "Order updated successfully!";
}

// Order info
$orderRes = $conn->query("SELECT * FROM orders WHERE order_id = $order_id");
if($orderRes->num_rows == 0){
    echo "Order not found!";
    exit;
}
$od = $orderRes->fetch_assoc();

// Order items
$itemsRes = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Order #<?php echo $od['order_id']; ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-4 md:mx-auto mt-6 md:mt-8 bg-white shadow rounded-lg p-4 md:p-6">

<h2 class="text-2xl md:text-3xl font-bold mb-4 text-indigo-600">
Order #<?php echo $od['order_id']; ?>
</h2>

<?php if(isset($msg)): ?>
<div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
<?php echo $msg; ?>
</div>
<?php endif; ?>

<!-- ================= INFO SECTION ================= -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

<div class="bg-gray-50 p-4 rounded shadow-sm">
<h3 class="text-lg font-semibold mb-3">Customer Info</h3>

<div class="space-y-1 text-sm">
<p><strong>Name:</strong> <?= htmlspecialchars($od['customer_name']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($od['email']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($od['phone']) ?></p>
<p><strong>Address:</strong> <?= htmlspecialchars($od['address']) ?></p>
<p><strong>City:</strong> <?= htmlspecialchars($od['city']) ?></p>
<p><strong>Postal Code:</strong> <?= htmlspecialchars($od['postal_code']) ?></p>
<p><strong>Country:</strong> <?= htmlspecialchars($od['country']) ?></p>
</div>
</div>

<div class="bg-gray-50 p-4 rounded shadow-sm">
<h3 class="text-lg font-semibold mb-3">Order Info</h3>

<div class="space-y-1 text-sm">
<p><strong>Total:</strong> $<?= number_format($od['total_amount'],2) ?></p>
<p><strong>Payment Method:</strong> <?= $od['payment_method'] ?></p>

<p>
<strong>Order Status:</strong>
<span class="px-2 py-1 rounded text-xs font-semibold
<?= $od['order_status']=='Completed'?'bg-green-100 text-green-700':
   ($od['order_status']=='Pending'?'bg-yellow-100 text-yellow-700':
   'bg-gray-200 text-gray-700') ?>">
<?= $od['order_status'] ?>
</span>
</p>

<p>
<strong>Payment Status:</strong>
<span class="px-2 py-1 rounded text-xs font-semibold
<?= $od['payment_status']=='Paid'?'bg-green-100 text-green-700':
   'bg-red-100 text-red-700' ?>">
<?= $od['payment_status'] ?>
</span>
</p>

<p><strong>Date:</strong> <?= date("d M Y", strtotime($od['created_at'])) ?></p>
</div>
</div>

</div>

<!-- ================= ITEMS SECTION ================= -->
<h3 class="text-xl font-semibold mb-3">Order Items</h3>

<?php
$items_total = 0;
?>

<!-- Desktop Table -->
<div class="hidden md:block overflow-x-auto mb-8">
<table class="w-full text-left border rounded-lg overflow-hidden">
<thead class="bg-gray-200 text-gray-700">
<tr>
<th class="p-3">Product</th>
<th class="p-3 text-center">Price</th>
<th class="p-3 text-center">Qty</th>
<th class="p-3 text-center">Total</th>
</tr>
</thead>
<tbody>

<?php while($it = $itemsRes->fetch_assoc()):
$items_total += $it['total'];
?>
<tr class="border-b">
<td class="p-3"><?= htmlspecialchars($it['product_name']) ?></td>
<td class="p-3 text-center">$<?= number_format($it['price'],2) ?></td>
<td class="p-3 text-center"><?= $it['qty'] ?></td>
<td class="p-3 text-center">$<?= number_format($it['total'],2) ?></td>
</tr>
<?php endwhile; ?>

<tr>
<td colspan="3" class="p-3 text-right font-bold">Items Total:</td>
<td class="p-3 text-center font-bold">$<?= number_format($items_total,2) ?></td>
</tr>

</tbody>
</table>
</div>

<?php
$itemsRes->data_seek(0);
?>

<!-- Mobile Cards -->
<div class="md:hidden space-y-4 mb-8">
<?php while($it = $itemsRes->fetch_assoc()): ?>
<div class="bg-gray-50 p-4 rounded shadow-sm text-sm">
<p class="font-semibold"><?= htmlspecialchars($it['product_name']) ?></p>
<p>Price: $<?= number_format($it['price'],2) ?></p>
<p>Qty: <?= $it['qty'] ?></p>
<p class="font-semibold">Total: $<?= number_format($it['total'],2) ?></p>
</div>
<?php endwhile; ?>
</div>

<!-- ================= UPDATE FORM ================= -->
<h3 class="text-xl font-semibold mb-3">Update Status</h3>

<form method="POST"
class="bg-gray-50 p-4 rounded-lg shadow space-y-4 max-w-md w-full">

<div>
<label class="block font-semibold mb-1">Order Status</label>
<select name="order_status" class="w-full border px-3 py-2 rounded">
<?php
$statuses = ['Pending','Processing','Shipped','Completed','Cancelled'];
foreach($statuses as $st){
$sel = ($od['order_status'] == $st) ? 'selected' : '';
echo "<option $sel>$st</option>";
}
?>
</select>
</div>

<div>
<label class="block font-semibold mb-1">Payment Status</label>
<select name="payment_status" class="w-full border px-3 py-2 rounded">
<?php
$pstats = ['Unpaid','Paid','Refunded'];
foreach($pstats as $pst){
$sel = ($od['payment_status'] == $pst) ? 'selected' : '';
echo "<option $sel>$pst</option>";
}
?>
</select>
</div>

<button type="submit"
class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">
Save Changes
</button>

</form>

</div>

<footer class="bg-gray-800 text-white mt-10 py-6 text-center text-sm">
© 2025 ShopPro — Admin Panel.
</footer>

</body>

</html>
