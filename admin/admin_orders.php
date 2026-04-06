<?php
include "../server_connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Orders - Admin</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-4 md:mx-auto mt-6 md:mt-8 bg-white shadow rounded-lg p-4 md:p-6">

<h2 class="text-2xl md:text-3xl font-bold mb-6 text-indigo-600">
    All Orders
</h2>

<?php
$res = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<?php if($res->num_rows == 0): ?>

<div class="text-center text-gray-500 py-10">
    No orders found.
</div>

<?php else: ?>

<!-- ================= DESKTOP TABLE ================= -->
<div class="hidden md:block overflow-x-auto">
<table class="w-full text-left border rounded-lg overflow-hidden">
<thead class="bg-gray-200 text-gray-700">
<tr>
<th class="p-3">Order ID</th>
<th class="p-3">Customer</th>
<th class="p-3">Total</th>
<th class="p-3">Order Status</th>
<th class="p-3">Payment</th>
<th class="p-3">Date</th>
<th class="p-3 text-center">Action</th>
</tr>
</thead>

<tbody>
<?php while($row = $res->fetch_assoc()): ?>
<tr class="border-b hover:bg-gray-50">
<td class="p-3 font-semibold">#<?= $row['order_id'] ?></td>
<td class="p-3"><?= htmlspecialchars($row['customer_name']) ?></td>
<td class="p-3 font-medium">$<?= number_format($row['total_amount'],2) ?></td>

<td class="p-3">
<span class="px-2 py-1 rounded text-xs font-semibold
<?= $row['order_status']=='Completed'?'bg-green-100 text-green-700':
   ($row['order_status']=='Pending'?'bg-yellow-100 text-yellow-700':
   'bg-gray-200 text-gray-700') ?>">
<?= $row['order_status'] ?>
</span>
</td>

<td class="p-3">
<span class="px-2 py-1 rounded text-xs font-semibold
<?= $row['payment_status']=='Paid'?'bg-green-100 text-green-700':
   'bg-red-100 text-red-700' ?>">
<?= $row['payment_status'] ?>
</span>
</td>

<td class="p-3 text-sm text-gray-600">
<?= date("d M Y", strtotime($row['created_at'])) ?>
</td>

<td class="p-3 text-center">
<a href="order_view.php?order_id=<?= $row['order_id'] ?>"
class="text-indigo-600 font-semibold hover:underline">
View
</a>
</td>

</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php
$res->data_seek(0); // reset result pointer
?>

<!-- ================= MOBILE CARD VIEW ================= -->
<div class="md:hidden space-y-4">

<?php while($row = $res->fetch_assoc()): ?>

<div class="bg-white border rounded-lg shadow-sm p-4">

<div class="flex justify-between items-center mb-2">
<h3 class="font-semibold text-indigo-600">
Order #<?= $row['order_id'] ?>
</h3>
<span class="text-sm text-gray-500">
<?= date("d M Y", strtotime($row['created_at'])) ?>
</span>
</div>

<div class="text-sm text-gray-700 mb-2">
Customer: <?= htmlspecialchars($row['customer_name']) ?>
</div>

<div class="text-sm font-medium mb-2">
Total: $<?= number_format($row['total_amount'],2) ?>
</div>

<div class="flex justify-between text-xs mb-3">

<span class="px-2 py-1 rounded font-semibold
<?= $row['order_status']=='Completed'?'bg-green-100 text-green-700':
   ($row['order_status']=='Pending'?'bg-yellow-100 text-yellow-700':
   'bg-gray-200 text-gray-700') ?>">
<?= $row['order_status'] ?>
</span>

<span class="px-2 py-1 rounded font-semibold
<?= $row['payment_status']=='Paid'?'bg-green-100 text-green-700':
   'bg-red-100 text-red-700' ?>">
<?= $row['payment_status'] ?>
</span>

</div>

<a href="order_view.php?order_id=<?= $row['order_id'] ?>"
class="block text-center bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">
View Details
</a>

</div>

<?php endwhile; ?>

</div>

<?php endif; ?>

</div>
</body>

</html>
