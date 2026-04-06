<?php
include "global_php.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body class="overflow-x-hidden">
<!-- ===== Main Header ===== -->
<header>
    <?php include 'pages/full_header.php';?>
</header>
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











<section class="mt-20 lg:mt-40 px-2 lg:px-8">
  <div class="max-w-7xl mx-auto px-2 grid grid-cols-1 md:grid-cols-10 gap-2 lg:gap-6">

    <!-- CENTER SLIDER -->
    <div class="md:col-span-7 relative overflow-hidden w-full lg:h-[390px] sm:h-[250px] rounded-2xl shadow-lg bg-black">
      <div id="sliderTrack"
        class="flex w-[200%] h-full transition-transform duration-700 ease-in-out">

        <img id="imgCurrent" class="w-1/2 h-full object-cover" src="">
        <img id="imgNext" class="w-1/2 h-full object-cover" src="">
      </div>

      <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-black/10"></div>
    </div>

    <!-- RIGHT PROMOS -->
    <div class="md:col-span-3 grid grid-cols-2 md:grid-cols-1 md:grid-rows-2 gap-2 lg:gap-4 lg:h-[390px] sm:h-[220px]">
      <img id="box1" class="w-full h-full object-cover rounded shadow">
      <img id="box2" class="w-full h-full object-cover rounded shadow">
    </div>

  </div>
</section>


        <!-- CATEGORY GRID -->
<section id="category"  class="my-10 py-12 px-6 lg:px-10 bg-gray-100">
      <h2 class="text-2xl font-bold text-center mb-6">Shop by Category</h2>

      <?php
      // 🔴 IMPORTANT FIX: এখানে নতুন করে query
      $cate = $conn->query("SELECT * FROM categories");
      ?>

      <!-- <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6"> -->
        <div class="flex overflow-x-auto gap-6 pb-2">

        <?php while ($c = $cate->fetch_assoc()) { ?>
          <a href="shop.php?category_id=<?php echo (int)$c['category_id']; ?>" class="block">

            <div class="group bg-white rounded shadow overflow-hidden">

              <div class="h-28 w-48 bg-gray-100 overflow-hidden">
                <img
                  src="<?php echo !empty($c['category_image']) ? $c['category_image'] : 'images/no-image.png'; ?>"
                  alt="<?php echo htmlspecialchars($c['category_name']); ?>"
                  class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                >
              </div>

              <div class="p-3 text-center">
                <h3 class="text-sm font-semibold">
                  <?php echo htmlspecialchars($c['category_name']); ?>
                </h3>
              </div>

            </div>
          </a>
        <?php } ?>

      </div>
    </section>
    </div>
</section>

<!-- Best Seller PRODUCTS -->
 <section id="feature_products" class="mt-8 px-3 lg:px-8 py-6 lg:py-12 bg-gray-50">
        <h2 class="text-2xl font-bold mb-4">Best Seller Products</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 lg:gap-6">
        <?php 
          // -------- FILTER CONDITIONS BUILD --------
          $conditions = [];

          if (isset($_GET['brand_id']) && $_GET['brand_id'] > 0) {
              $conditions[] = "brand_id = " . (int)$_GET['brand_id'];
          }

          if (isset($_GET['category_id']) && $_GET['category_id'] > 0) {
              $conditions[] = "category_id = " . (int)$_GET['category_id'];
          }

          if (isset($_GET['subcategory_id']) && $_GET['subcategory_id'] > 0) {
              $conditions[] = "subcategory_id = " . (int)$_GET['subcategory_id'];
          }

          if (isset($_GET['price']) && $_GET['price'] > 0) {
              $conditions[] = "price <= " . (int)$_GET['price'];
          }

          // -------- FINAL QUERY --------
          if (!empty($conditions)) {
              $where = "WHERE " . implode(" AND ", $conditions);
              $sql = "SELECT * FROM products $where";
          } else {
              $sql = "SELECT * FROM products";
          }
          
          $product = $conn->query($sql);

          // যদি কোনো প্রডাক্ট না থাকে
          if($product->num_rows == 0){
              echo '<p class="col-span-2 sm:col-span-3 md:col-span-4 text-gray-500">
                      কোনো প্রডাক্ট পাওয়া যায়নি।
                    </p>';
          }

          // প্রডাক্ট লুপ – এখানে Tailwind standard product card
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
        </div> <!-- end grid -->
</section>

<footer>
    <?php include 'pages/footer.php';?>
</footer>

<script>

const mainImages = <?php echo json_encode($mainImages); ?>;

const promoSets = {
  box1: <?php echo json_encode(array_slice($rightImages,0,ceil(count($rightImages)/2))); ?>,
  box2: <?php echo json_encode(array_slice($rightImages,ceil(count($rightImages)/2))); ?>
};

/* ---------- MAIN SLIDER ---------- */
let index = 0;

const track = document.getElementById("sliderTrack");
const imgCurrent = document.getElementById("imgCurrent");
const imgNext = document.getElementById("imgNext");

if (mainImages.length > 0) {
  imgCurrent.src = "uploads/side_image/" + mainImages[0];
  imgNext.src = "uploads/side_image/" + mainImages[1 % mainImages.length];
}

setInterval(() => {
  if (mainImages.length < 2) return;

  // slide left (both images move together)
  track.style.transform = "translateX(-50%)";

  setTimeout(() => {
    // update index
    index = (index + 1) % mainImages.length;

    // reset without animation
    track.style.transition = "none";
    track.style.transform = "translateX(0)";

    // swap images
    imgCurrent.src = "uploads/side_image/" + mainImages[index];
    imgNext.src = "uploads/side_image/" + mainImages[(index + 1) % mainImages.length];

    // re-enable animation
    track.offsetHeight;
    track.style.transition = "transform 0.7s ease-in-out";

  }, 700);

}, 4000);


/* ---------- PROMO BOXES ---------- */
function startPromo(boxId, images){
  if(images.length === 0) return;

  let i = 0;
  const el = document.getElementById(boxId);
  el.src = "uploads/side_image/" + images[0];

  setInterval(() => {
    i = (i + 1) % images.length;
    el.src = "uploads/side_image/" + images[i];
  }, 4000);
}

startPromo("box1", promoSets.box1);
startPromo("box2", promoSets.box2);





document.addEventListener("DOMContentLoaded", () => {

    // সব Add to Cart বাটন সিলেক্ট
    document.querySelectorAll(".addToCart").forEach(button => {
        button.addEventListener("click", function(){

            let id = this.dataset.id;
            let name = this.dataset.name;
            let price = this.dataset.price;

            fetch("add_to_cart.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `id=${id}&name=${encodeURIComponent(name)}&price=${price}`
            })
            .then(res => res.json())
            .then(data => {

                if (data.status === "success") {
                    // Header cart count update
                    const headerCount = document.getElementById("cartCount");
                    if (headerCount) {
                        headerCount.innerText = data.cartCount;
                    }

                    // Footer / bottom nav cart count update
                    const footerCount = document.getElementById("footerCartCount");
                    if (footerCount) {
                        footerCount.innerText = data.cartCount;
                    }
                }

            });

        });
    });

});


// URL এ যেকোনো filter param সেট করার জন্য common function
function redirectWithParam(key, value){
    let url = new URL(window.location.href);

    if(value === "" || value === null){
        url.searchParams.delete(key);
    } else {
        url.searchParams.set(key, value);
    }

    window.location = url.toString();
}
</script>
<script src="script.js"></script>
</body>

</html>