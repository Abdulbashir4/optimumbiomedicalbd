<?php
include '../server_connection.php';

//company information
$com = $conn->query("SELECT * FROM company_info");
$company = $com->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>Product Sale & Invoice</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.invoice-box {
  max-width: 900px;
  margin: auto;
  padding: 30px;
  background: #ffffff;
  display: flex;
  flex-direction: column;
  min-height: 100vh; /* full height */
}

header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 25px;
}

.company-title {
  font-size: 28px;
  font-weight: bold;
}

table {
  width: 100%;
  border-collapse: collapse;
}

table, th, td {
  border: 1px solid #444;
}

th, td {
  padding: 8px;
  text-align: left;
}

th { background: #f2f2f2; }

.right { text-align: right; }

.totals {
  width: 350px;
  margin-left: auto;
  margin-top: 20px;
}

footer {
  display: flex;
  justify-content: space-between;
  margin-top: auto; /* THIS IS THE MAGIC */
}

@media print {

  body * {
    visibility: hidden;
  }

  .invoice-box,
  .invoice-box * {
    visibility: visible;
  }

  .invoice-box {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  } 

}

</style>

</head>
<body class="bg-gray-100 p-6">

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-7xl mx-auto">

  <!-- ================= SALE FORM ================= -->
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Create Sale</h2>

    <input type="text" id="customerName" placeholder="Customer Name"
      class="border p-2 rounded w-full mb-2">

    <input type="text" id="customerAddress" placeholder="Address"
      class="border p-2 rounded w-full mb-2">

    <input type="text" id="customerPhone" placeholder="Phone"
      class="border p-2 rounded w-full mb-4">

    <table class="w-full border mb-4" id="productTable">
      <thead class="bg-gray-200">
        <tr>
          <th class="border p-2">Product</th>
          <th class="border p-2">Price</th>
          <th class="border p-2">Qty</th>
          <th class="border p-2">Discount</th>
          <th class="border p-2">remove</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <button onclick="addRow()"
      class="bg-blue-600 text-white px-4 py-2 rounded mb-4">
      + Add Product
    </button>

    <div class="space-y-2">
      <div class="flex justify-between">
        <span>Discount</span>
        <input type="number" id="discount"
          class="border w-24 p-1 rounded text-right"
          value="0" oninput="calculate()">
      </div>

      <div class="flex justify-between">
        <span>Paid</span>
        <input type="number" id="paid"
          class="border w-24 p-1 rounded text-right"
          value="0" oninput="calculate()">
      </div>
    </div>

    <button onclick="window.print()"
      class="bg-green-600 text-white px-4 py-2 rounded mt-4">
      Print Invoice
    </button>

  </div>

  <!-- ================= INVOICE PREVIEW ================= -->
  <div class="invoice-box">

    <header>
      <div class="w-64 h-auto">
        <h1 class="font-bold text-2xl"><?php echo $company['company_name'];?></h1>
        <?php echo $company['address'];?>
        <br>
        <p>phone: <?php echo $company['phone'];?></p>
      </div>

      <div class="flex items-center justify-center h-auto w-1/3">
        <img src="../uploads/side_image/<?php echo $company['logo'];?>">
      </div>

      <div>
        <div><strong>Invoice No:</strong> #<span id="invNo">1001</span></div>
        <div><strong>Date:</strong> <span id="invDate"></span></div>
      </div>
    </header>

    <hr class="mb-6">

    <section class="mb-6">
      <strong>Bill To:</strong><br>
      Name: <span id="pName">---</span><br>
      Address: <span id="pAddress">---</span><br>
      Phone: <span id="pPhone">---</span>
    </section>

    <div class="overflow-x-auto">
  <table class="min-w-full border border-gray-300 text-sm text-left">

    <thead class="bg-gray-100">
      <tr>
        <th class="px-3 py-2 border">#</th>
        <th class="px-3 py-2 border">Description</th>
        <th class="px-3 py-2 border text-center">Qty</th>
        <th class="px-3 py-2 border text-right">Unit Price</th>
        <th class="px-3 py-2 border text-right">Discount</th>
        <th class="px-3 py-2 border text-right">Total</th>
      </tr>
    </thead>

    <tbody id="previewItems">
      <!-- Dynamic rows here -->
    </tbody>

    <tfoot class="bg-gray-50 font-semibold">
      <tr>
        <td colspan="4" class="px-3 py-2 text-right border"></td>
        <td class="px-3 py-2 text-left border" id="grandDiscount">Sub Total</td>
        <td class="px-3 py-2 text-center border" id="subTotal">0</td>
      </tr>
      <tr>
        <td colspan="4" class="px-3 py-2 text-right border"></td>
        <td class="px-3 py-2 text-left border" id="grandDiscount">Total Discount</td>
        <td class="px-3 py-2 text-center border" id="pDiscount">0</td>
      </tr>
      <tr>
        <td colspan="4" class="px-3 py-2 text-right border"></td>
        <td class="px-3 py-2 text-left border" id="grandDiscount">Grand Total</td>
        <td class="px-3 py-2 text-center border" id="grandTotal">0</td>
      </tr>
      <tr>
        <td colspan="4" class="px-3 py-2 text-right border"></td>
        <td class="px-3 py-2 text-left border" id="grandDiscount">Paid</td>
        <td class="px-3 py-2 text-center border" id="pPaid">0</td>
      </tr>
      <tr>
        <td colspan="4" class="px-3 py-2 text-right border"></td>
        <td class="px-3 py-2 text-left border" id="grandDiscount">Due</td>
        <td class="px-3 py-2 text-center border" id="due">0</td>
      </tr>
    </tfoot>

  </table>
</div>

    <div class="mt-8 font-semibold">
      In Words: <span id="inWords">Zero</span> Taka Only
    </div>

    <footer>
      <div>For Customer<br><br>_____________</div>
      <div>Prepared By<br><br>_____________</div>
      <div>For Authority<br><br>_____________</div>
    </footer>

  </div>

</div>

<script>

document.getElementById("invDate").innerText =
  new Date().toLocaleDateString();

function addRow(){
  const tbody = document.querySelector("#productTable tbody");
  const row = document.createElement("tr");

  row.innerHTML = `
    <td class="border p-2">
      <input type="text" class="product w-full border p-1">
    </td>
    <td class="border p-2">
      <input type="number" class="price w-full border p-1" value="0">
    </td>
    <td class="border p-2">
      <input type="number" class="qty w-full border p-1" value="1">
    </td>
    <td class="border p-2">
      <input type="number" class="itemDiscount w-full border p-1" value="0">
    </td>
    <td class="border p-2 text-center">
      <button onclick="this.closest('tr').remove(); calculate();">X</button>
    </td>
  `;

  tbody.appendChild(row);

  row.querySelectorAll("input").forEach(input=>{
    input.addEventListener("input", calculate);
  });
}

function calculate(){

  let subTotal = 0;
  let totalItemDiscount = 0;
  let count = 1;
  const preview = document.getElementById("previewItems");
  preview.innerHTML = "";

  document.querySelectorAll("#productTable tbody tr").forEach(row=>{

    const name = row.querySelector(".product").value;
    const price = parseFloat(row.querySelector(".price").value) || 0;
    const qty = parseFloat(row.querySelector(".qty").value) || 0;
    const itemDiscount = parseFloat(row.querySelector(".itemDiscount").value) || 0;

    const total = price * qty;
    const finalTotal = total - itemDiscount;

    subTotal += total;
    totalItemDiscount += itemDiscount;

    preview.innerHTML += `
      <tr>
        <td>${count++}</td>
        <td>${name}</td>
        <td>${qty}</td>
        <td>${price.toFixed(2)}</td>
        <td>${itemDiscount.toFixed(2)}</td>
        <td>${finalTotal.toFixed(2)}</td>
      </tr>
    `;
  });

  const invoiceDiscount = parseFloat(document.getElementById("discount").value) || 0;

  const grand = subTotal - totalItemDiscount - invoiceDiscount;
  const paid = parseFloat(document.getElementById("paid").value) || 0;
  const due = grand - paid;

  document.getElementById("subTotal").innerText = subTotal.toFixed(2);
  document.getElementById("pDiscount").innerText =
      (totalItemDiscount + invoiceDiscount).toFixed(2);
  document.getElementById("grandTotal").innerText = grand.toFixed(2);
  document.getElementById("pPaid").innerText = paid.toFixed(2);
  document.getElementById("due").innerText = due.toFixed(2);

  document.getElementById("pName").innerText =
    document.getElementById("customerName").value;

  document.getElementById("pAddress").innerText =
    document.getElementById("customerAddress").value;

  document.getElementById("pPhone").innerText =
    document.getElementById("customerPhone").value;

  document.getElementById("inWords").innerText =
    numberToWords(Math.floor(paid));
}




function numberToWords(num) {

  if (num === 0) return "Zero";

  const ones = [
    "", "One", "Two", "Three", "Four", "Five", "Six",
    "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve",
    "Thirteen", "Fourteen", "Fifteen", "Sixteen",
    "Seventeen", "Eighteen", "Nineteen"
  ];

  const tens = [
    "", "", "Twenty", "Thirty", "Forty", "Fifty",
    "Sixty", "Seventy", "Eighty", "Ninety"
  ];

  function convertHundreds(n) {
    let str = "";

    if (n > 99) {
      str += ones[Math.floor(n / 100)] + " Hundred ";
      n = n % 100;
    }

    if (n > 19) {
      str += tens[Math.floor(n / 10)] + " ";
      n = n % 10;
    }

    if (n > 0) {
      str += ones[n] + " ";
    }

    return str.trim();
  }

  let result = "";

  if (num >= 10000000) {
    result += convertHundreds(Math.floor(num / 10000000)) + " Crore ";
    num %= 10000000;
  }

  if (num >= 100000) {
    result += convertHundreds(Math.floor(num / 100000)) + " Lakh ";
    num %= 100000;
  }

  if (num >= 1000) {
    result += convertHundreds(Math.floor(num / 1000)) + " Thousand ";
    num %= 1000;
  }

  if (num > 0) {
    result += convertHundreds(num);
  }

  return result.trim();
}
</script>

</body>
</html>