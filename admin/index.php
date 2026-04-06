<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/../server_connection.php";

$img = "default.png";

$uid = (int)$_SESSION['user_id'];
$q = $conn->prepare("SELECT profile_image FROM users WHERE id=?");
$q->bind_param("i", $uid);
$q->execute();
$r = $q->get_result()->fetch_assoc();

if (!empty($r['profile_image'])) {
    $img = $r['profile_image'];
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel</title>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
:root { --header-h:64px; }
</style>

</head>
<body class="bg-gray-100 font-sans">

<!-- ================= HEADER ================= -->
<header class="sticky top-0 z-50 bg-white border-b shadow-sm h-[64px]">
  <div class="px-4 h-full flex items-center justify-between">
    <!-- Mobile Menu Button -->
      <button id="menuToggle"
              class="text-2xl p-2 rounded hover:bg-gray-100 md:hidden">
        ☰
      </button>
    <h1 class="text-xl font-semibold text-gray-800">
      Admin Panel
    </h1>

    <div class="flex items-center gap-4">

      <div class="hidden sm:flex items-center gap-2">
        <img src="../<?= htmlspecialchars($img) ?>"
             class="w-9 h-9 rounded-full border">
        <div class="text-sm">
          <div class="font-medium">Admin</div>
          <div class="text-xs text-gray-500">Super Admin</div>
        </div>
      </div>

      

    </div>
  </div>
</header>

<div class="flex">

<!-- ================= UNIVERSAL SIDEBAR ================= -->
<aside id="sidebar"
       class="fixed md:static top-[64px] left-0
              h-[calc(100vh-64px)] w-64
              bg-gray-900 text-gray-200 p-4 space-y-1
              transform -translate-x-full md:translate-x-0
              transition-transform duration-200 z-50 shadow-lg">

  <nav class="space-y-1 text-sm">

    <!-- Dashboard -->
    <a href="admin_dashbord.php"
       target="content_frame"
       class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
      <i class="fa-solid fa-gauge mr-2"></i> Dashboard
    </a>

    <!-- Products -->
    <div>
      <button data-sub="prod"
        class="w-full flex items-center justify-between px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
        <span class="flex items-center gap-2">
          <i class="fa-solid fa-box"></i> Products
        </span>
        <i class="fa-solid fa-chevron-down text-sm"></i>
      </button>

      <div id="prod" class="pl-4 hidden space-y-1">
        <a href="add_product.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Add Product
        </a>
        <a href="product-sale-invoice.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Product sale
        </a>

        <a href="product/product-list.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Product List
        </a>

        <a href="add_catagory_sub&brand.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Add Category / Brand
        </a>

        <a href="../product/" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Product Export & Import
        </a>
      </div>
    </div>

    <!-- Orders -->
    <div>
      <button data-sub="order"
        class="w-full flex items-center justify-between px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
        <span class="flex items-center gap-2">
          <i class="fa-solid fa-cart-shopping"></i> Orders
        </span>
        <i class="fa-solid fa-chevron-down text-sm"></i>
      </button>

      <div id="order" class="pl-4 hidden space-y-1">
        <a href="admin_orders.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Order Running
        </a>

        <a href="complete_order.php" target="content_frame"
           class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 hover:bg-gray-700 text-xl">
           Order Complete
        </a>
      </div>
    </div>

    <!-- Other Links -->
    <a href="order_tracking.php"
       target="content_frame"
       class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
      <i class="fa-solid fa-location-dot mr-2"></i> Order Tracking
    </a>

    <a href="../company/company_settings.php"
       target="content_frame"
       class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
      <i class="fa-solid fa-building mr-2"></i> Company Info
    </a>

    <a href="../index.php"
       class="block px-2 py-1 rounded bg-gray-800 border border-gray-200 mb-2 hover:bg-gray-700 text-xl">
      <i class="fa-solid fa-store mr-2"></i> Visit Shop
    </a>

  </nav>
</aside>

<!-- ================= MAIN CONTENT ================= -->
<main class="flex-1 md:ml-0">
  <iframe name="content_frame"
          src="admin_dashbord.php"
          class="w-full h-[calc(100vh-64px)] border-0">
  </iframe>
</main>

</div>

<!-- BACKDROP -->
<div id="backdrop"
     class="fixed inset-0 bg-black opacity-0 pointer-events-none transition-opacity z-40 md:hidden">
</div>

<script>
(function(){

  const toggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('backdrop');

  // Toggle Mobile
  toggle.addEventListener('click', ()=>{
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('opacity-30');
    backdrop.classList.toggle('pointer-events-auto');
  });

  // Backdrop Close
  backdrop.addEventListener('click', ()=>{
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.remove('opacity-30');
    backdrop.classList.remove('pointer-events-auto');
  });

  // Submenu Toggle
  document.querySelectorAll('[data-sub]').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const id = btn.dataset.sub;
      document.getElementById(id)?.classList.toggle('hidden');
    });
  });

  // Auto close on link click (Mobile)
  document.querySelectorAll('#sidebar a').forEach(link=>{
    link.addEventListener('click', ()=>{
      if(window.innerWidth < 768){
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.remove('opacity-30');
        backdrop.classList.remove('pointer-events-auto');
      }
    });
  });

})();
</script>

</body>
</html>