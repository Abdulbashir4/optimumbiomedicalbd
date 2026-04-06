<?php
include 'server_connection.php';

$order_id = intval($_GET['order_id'] ?? 0);
if (!$order_id) die("❌ No invoice number provided!");

// Order
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$od = $stmt->get_result()->fetch_assoc();

if (!$od) die("❌ Invoice not found");

// Items
$item_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();

//company information
$com = $conn->query("SELECT * FROM company_info");
$company = $com->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>Invoice</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; min-height: 100vh; }

    /* footer সবসময় নিচে থাকবে */
    footer { display: flex; position: absolute; gap: 82%; bottom: 50px; }

    .invoice-box {
      max-width: 900px;
      height: max-content;
      margin: auto;
      flex: 1;
      padding: 20px;
      border: 1px solid #ddd;
      background: #fff;
      position: relative;
    }
    .invoice-box hr{ margin-top:-20px; margin-bottom: 25px; }

    header { display: flex; margin-bottom: 20px; }
    header .logo img{ height:150px; width: 300px; }

    .company { font-size: 35px; font-weight: bold; }
    .details { text-align: left; padding: 15px 20px; }

    table { width: 100%; border-collapse: collapse; }
    table, th, td { border: 1px solid #444; }
    th, td { padding: 8px; text-align: left; }
    th { background: #f2f2f2; }
    .right { text-align: right; }

    .totals { float: right; width: 350px; }
    .totals table { border: 1px solid #444; }

    .note { width: 50%; font-weight: bold; }
    .cus_info{ margin-bottom: 15px; }
    .cus_info table{ max-width: 70%; min-width: 50%; margin-top: 32px; }

    .print-btn { margin-bottom:20px; text-align: center; }
    .print-btn button {
      padding: 10px 20px;
      font-size: 16px;
      background: #0b6ea6;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .print-btn button:hover { background: #094f77; }

    .col1{ width: 300px; }

    @media print {
      body { margin: 0; background: #fff; }
      .invoice-box {
        border: none; box-shadow: none;
        margin: 0; padding: 20mm;
        width: 210mm; min-height: 297mm;
      }
      .print-btn { display: none; }
    }

    @page { size: A4; margin: 10mm; }
  </style>
</head>
<body>

  <div class="print-btn">
    <button class="print-btn" onclick="window.location.href='admin.php'">Back To Home</button>
    <button class="print-btn" onclick="window.print()">Print</button>
  </div>

  <div class="invoice-box">
    <header>
      <div class="col1">
        <h1 class="font-bold text-2xl"><?php echo $company['company_name'];?></h1>
        <?php echo $company['address'];?>
        <br>
        <p>phone: <?php echo $company['phone'];?></p>
        
      </div>

      <div class="flex items-center justify-center h-24 w-48">
        <img src="uploads/side_image/<?php echo $company['logo'];?>">
      </div>

      <div class="details">
        <div><strong>Order No: #</strong> <?= htmlspecialchars($order_id) ?></div>
        <div><strong>Date:</strong> <?= htmlspecialchars($od['created_at']) ?></div>
      </div>
    </header>

    <hr><hr>

    <section style="margin-bottom:20px;">
      <strong>Bill To:</strong><br>
      <b> Name: </b><?= htmlspecialchars($od['customer_name']) ?><br>
      <b>Address: </b><?= htmlspecialchars($od['address']) ?><br>
      <b>Phone:</b> <?= htmlspecialchars($od['phone']) ?>
    </section>

    <table>
      <tr>
        <th>#</th>
        <th>Description</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>

      <?php
$sl = 1;
$grand_total = 0;

while ($row = $items->fetch_assoc()) {

    $qty   = floatval($row['qty']);
    $price = floatval($row['price']);
    $subTotal = $qty * $price;

    $grand_total += $subTotal;

    echo "<tr>
        <td>{$sl}</td>
        <td>" . htmlspecialchars($row['product_name']) . "</td>
        <td>{$qty}</td>
        <td>" . number_format($price, 2) . "</td>
        <td>" . number_format($subTotal, 2) . "</td>
    </tr>";

    $sl++;
}
?>

    </table>

    <div class="totals">
      <table>

<tr>
  <td><b>Grand Total</b></td>
  <td class="right"><b><?= number_format($grand_total, 2) ?></b></td>
</tr>

<tr>
  <td>Paid Status</td>
  <td class="right"><?= htmlspecialchars($od['payment_method']) ?></td>
</tr>

      </table>
    </div>

    <div class="note mt-4">

      <span>In Words: <?= convert_number_to_words($grand_total) ?> Taka only</span>
    </div>

  </div>
</body>
</html>

<?php
function convert_number_to_words($number) {
    $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
    return ucfirst($formatter->format($number));
}
?>
