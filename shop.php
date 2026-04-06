<?php
include "global_php.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop - All Products</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body class="bg-gray-100">
<header>
    <?php include 'pages/full_header.php';?>
</header>

<div class="max-w-7xl mx-auto mb-10 mt-18 md:mt-40 flex gap-6 px-4">

  <!-- LEFT SIDEBAR -->
  <div class="flex flex-col hidden md:block">

    <!-- SUBCATEGORY -->
    <aside class="w-48 mt-2 bg-white shadow rounded p-4 h-max">
      <h2 class="font-bold text-xl mb-4">Sub Category</h2>

      <?php
        if (!empty($_GET['category_id'])) {
            $cid = (int)$_GET['category_id'];
            $subcategories = $conn->query("SELECT * FROM subcategories WHERE category_id=$cid");
        } else {
            $subcategories = $conn->query("SELECT * FROM subcategories");
        }

        echo '<select class="w-full border rounded px-2 py-1 mt-1"
                onchange="redirectWithParam(\'subcategory_id\', this.value)">';

        echo '<option value="">Select subcategory</option>';

        while ($sub = $subcategories->fetch_assoc()) {
            echo '<option value="'.$sub['subcategory_id'].'">'.$sub['subcategory_name'].'</option>';
        }

        echo '</select>';
      ?>
    </aside>

    <!-- BRAND FILTER -->
    <aside class="w-48 mt-2 bg-white shadow rounded p-4 h-max lg:block md:hidden">
      <h2 class="font-bold text-xl mb-4">Brand</h2>

      <?php
        if (!empty($_GET['subcategory_id'])) {
            $sid = (int)$_GET['subcategory_id'];
            $brands = $conn->query("
                SELECT DISTINCT brands.brand_id, brands.brand_name
                FROM brands
                INNER JOIN products ON products.brand_id = brands.brand_id
                WHERE products.subcategory_id = $sid
            ");
        } else {
            $brands = $conn->query("SELECT * FROM brands");
        }

        echo '<select class="w-full border rounded px-2 py-1 mt-1"
                onchange="redirectWithParam(\'brand_id\', this.value)">';

        echo '<option value="">Select brand</option>';

        while ($brand = $brands->fetch_assoc()) {
            echo '<option value="'.$brand['brand_id'].'">'.$brand['brand_name'].'</option>';
        }

        echo '</select>';
      ?>
    </aside>

  </div>

  <!-- MAIN CONTENT -->
  <main class="flex-1">
    <h2   class="text-3xl font-bold mb-6 text-indigo-600 text-center">All Products</h2>



<section
  id="mySection"
  class="fixed left-0 top-0 z-40
         h-screen w-[300px]
         bg-white
         border-r border-gray-200
         overflow-y-auto
         transform -translate-x-full
         transition-transform duration-300 ease-out">

  <!-- Header -->
  <div class="flex items-center justify-between
              px-4 py-3
              bg-yellow-400 font-semibold text-black">
    <span>SHOP BY CATEGORIES</span>
    <button id="closeSidebar" class="text-xl">✕</button>
  </div>

  <!-- Menu -->
  <ul class="list-none m-0 p-0 text-sm">

    <?php 
    $cat = $conn->query("SELECT * FROM categories");
    while($category = $cat->fetch_assoc()){
    ?>

    <!-- CATEGORY -->
    <li class="border-b">

      <div class="flex items-center justify-between
                  px-4 py-3 hover:bg-gray-100">

        <!-- text click -->
        <a href="shop.php?category_id=<?= $category['category_id']; ?>"
           class="flex-1 font-medium">
          <?= $category['category_name']; ?>
        </a>

        <!-- arrow click -->
        <button class="category-toggle text-gray-500 text-lg">
          ›
        </button>
      </div>

      <?php
      $sub = $conn->query("SELECT * FROM subcategories WHERE category_id=".$category['category_id']);
      if($sub->num_rows > 0){
      ?>

      <!-- SUBCATEGORY -->
      <ul class="subcategory-list hidden">

        <?php while($s = $sub->fetch_assoc()){ ?>

        <li>

          <div class="flex items-center justify-between
                      pl-8 pr-4 py-2 hover:bg-gray-100">

            <a href="shop.php?subcategory_id=<?= $s['subcategory_id']; ?>"
               class="flex-1">
              <?= $s['subcategory_name']; ?>
            </a>

            <button class="subcategory-toggle text-gray-400">
              ›
            </button>
          </div>

          <?php
          $brand = $conn->query("SELECT * FROM brands WHERE subcategory_id=".$s['subcategory_id']);
          if($brand->num_rows > 0){
          ?>

          <!-- BRAND -->
          <ul class="brand-list hidden">

            <?php while($b = $brand->fetch_assoc()){ ?>
              <li>
                <a href="shop.php?brand_id=<?= $b['brand_id']; ?>"
                   class="block pl-12 pr-4 py-2 hover:bg-yellow-100">
                  <?= $b['brand_name']; ?>
                </a>
              </li>
            <?php } ?>

          </ul>

          <?php } ?>

        </li>

        <?php } ?>

      </ul>

      <?php } ?>

    </li>

    <?php } ?>

  </ul>
</section>





    <section class="mt-8">
      <h2 class="text-2xl font-bold mb-4">Featured Products</h2>

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">

        <?php

        // BUILD FILTER CONDITIONS
        $conditions = [];

        if (!empty($_GET['product_id'])) {
            $conditions[] = "product_id = " . (int)$_GET['product_id'];
        }
        if (!empty($_GET['brand_id'])) {
            $conditions[] = "brand_id = " . (int)$_GET['brand_id'];
        }
        if (!empty($_GET['category_id'])) {
            $conditions[] = "category_id = " . (int)$_GET['category_id'];
        }
        if (!empty($_GET['subcategory_id'])) {
            $conditions[] = "subcategory_id = " . (int)$_GET['subcategory_id'];
        }
        if (!empty($_GET['price'])) {
            $conditions[] = "price <= " . (int)$_GET['price'];
        }

        if ($conditions) {
            $sql = "SELECT * FROM products WHERE " . implode(" AND ", $conditions);
        } else {
            $sql = "SELECT * FROM products";
        }
        
        $product = $conn->query($sql);

        if($product->num_rows == 0){
            echo '<p class="col-span-2 sm:col-span-3 md:col-span-4 text-gray-500">
                    কোনো প্রডাক্ট পাওয়া যায়নি।
                 </p>';
        }
while($p = $product->fetch_assoc()) {

     $name = htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8');
    $price = $p['price'];
    $dis_price = $p['discount_price'];
    $oldPrice = $price + $dis_price;
    $discount_price =number_format( ($dis_price/$oldPrice)*100,1);
     // 15% বেশি ধরে পুরনো দাম
    $priceForm = number_format($price, 2);
    $oldPriceForm = number_format($oldPrice, 2);

echo '
<div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group w-full">

    <!-- IMAGE -->
    <a href="product.php?product_id='.$p['product_id'].'">
        <div class="relative h-40 sm:h-48 bg-gray-100 overflow-hidden">
            <img 
                src="uploads/products/'.$p['thumbnail'].'"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                alt="'.$name.'"
            />

            <!-- DISCOUNT BADGE -->
            <span class="absolute top-3 left-3 bg-red-600 text-white text-xs px-2 py-1 rounded-md shadow">
                '.$discount_price.'% OFF
            </span>
        </div>
    </a>

    <!-- CONTENT -->
    <div class="p-4">

        <!-- PRODUCT NAME -->
        <h3 class="text-base font-semibold text-gray-800 leading-snug line-clamp-2 min-h-[48px]">
            '.$name.'
        </h3>

        <!-- PRICE -->
        <div class="mt-3">
            <span class="text-lg font-bold text-indigo-600">BDT '.$priceForm.'</span>
            <span class="text-gray-400 line-through ml-2">BDT '.$oldPriceForm.'</span>
        </div>

        <!-- BUTTONS -->
        <div class="mt-4 flex gap-2">

            <!-- VIEW DETAILS -->
            <a href="product.php?product_id='.$p['product_id'].'"
                class=" hidden px-4 lg:flex border border-indigo-600 text-indigo-600 text-center py-2 mx-auto rounded-lg font-medium hover:bg-indigo-50 transition">
                View
            </a>

            <!-- ADD TO CART -->
            <button 
                class="addToCart flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-medium transition"
                data-id="'.$p['product_id'].'"
                data-name="'.$name.'"
                data-price="'.$price.'"
            >
                Add to Cart
            </button>

        </div>

    </div>

</div>
';
}

        ?>

      </div>
    </section>

  </main>
</div>

<footer>
  <?php include 'pages/footer.php';?>
</footer>
<script src="script.js"></script>
</body>
</html>
