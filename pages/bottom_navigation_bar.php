<?php 
include 'global_php.php';

$img = "default.png";

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];

    $q = $conn->prepare("SELECT profile_image FROM users WHERE id=?");
    $q->bind_param("i", $uid);
    $q->execute();

    $r = $q->get_result()->fetch_assoc();
    if (!empty($r['profile_image'])) {
        $img = $r['profile_image'];
    }
}

?>
    <!-- Bottom Navigation - paste near end of <body> -->
<nav class="fixed inset-x-0 bottom-0 z-50 bg-white border-t shadow-md sm:hidden" aria-label="Primary">
  <ul class="flex justify-between items-center max-w-xl mx-auto">
    <!-- Home -->
    <li class="flex-1 text-center">
      <a href="index.php" class="block py-2.5 px-1 text-gray-600 hover:text-indigo-600 active:text-indigo-700" id="nav-home" aria-label="Home">
        <!-- Icon -->
        <svg class="mx-auto w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-7 9 7v7a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-4H9v4a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-7z"></path>
        </svg>
        <span class="text-xs block mt-0.5">Home</span>
      </a>
    </li>

    <!-- Categories -->
    <li class="flex-1 text-center">
      <a href="#category" id="toggleBtn" class="block py-2.5 px-1 text-gray-600 hover:text-indigo-600" id="nav-cats" aria-label="Categories">
        <svg class="mx-auto w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <span class="text-xs block mt-0.5">Categories</span>
      </a>
    </li>
        
        <!-- Shop -->
    <li class="flex-1 text-center">
      <a href="shop.php" id="toggleBtn" class="block py-2.5 px-1 text-gray-600 hover:text-indigo-600" id="nav-cats" aria-label="Categories">
      <i class="fa-solid fa-shop"></i>
        <span class="text-xs block mt-0.5">Shop</span>
      </a>
    </li>
        
        
    <!-- Cart (badge) -->
    <li class="flex-1 text-center relative">
      <a href="cart.php" class="relative">
        🛒
        <span id="footerCartCount" 
              class="cart-badge absolute -top-2 right-6 bg-red-600 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
          <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>
        </span>
        <span class="text-xs block mt-0.5">Cart</span>
      </a>
    </li>

    <!-- Profile -->
      <!-- Profile -->
<li class="flex-1 text-center relative">
  <div class="relative group inline-block">

    <a href="user_redirect.php" class="block">
      <img src="uploads/<?= htmlspecialchars($img) ?>"
           class="mx-auto w-9 h-9 rounded-full border object-cover cursor-pointer"
           alt="profile">
      <span class="text-xs block mt-0.5">Profile</span>
    </a>

    <!-- Dropdown -->
    <div class="absolute right-0 bottom-12 w-40 bg-white shadow-lg rounded-md border
                opacity-0 invisible group-hover:opacity-100 group-hover:visible
                transition-all duration-200 z-50">

      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php"
           class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
           Logout
        </a>
      <?php else: ?>
        <a href="login.php"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
           Login
        </a>
        <a href="register.php"
           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
           Register
        </a>
      <?php endif; ?>

    </div>

  </div>
</li>

  </ul>
</nav>

<!-- Optional script to set active state + update cart badge dynamically -->
<script>
  // Set active nav item based on current URL (simple)
  // (function(){
  //   const path = location.pathname.split('/').pop().toLowerCase();
  //   if(path.includes('index') || path === '') document.getElementById('nav-home')?.classList.add('text-indigo-600');
  //   if(path.includes('cart')) document.getElementById('nav-cart')?.classList.add('text-indigo-600');
  //   if(path.includes('profile')) document.getElementById('nav-profile')?.classList.add('text-indigo-600');
  // })();

  // Update cart badge from a global element (e.g., header cartCount) OR fetch from server
  // function updateBottomCartBadge(count) {
  //   const badge = document.getElementById('footerCartCount');
  //   if(!badge) return;
  //   badge.innerText = count ?? 0;
  //   badge.style.display = (count && count > 0) ? 'inline-flex' : 'none';
  // }

  // If you already have an element with id="cartCount" (header), copy its value
  // document.addEventListener('DOMContentLoaded', () => {
  //   const headerCount = document.getElementById('cartCount');
  //   if(headerCount) {
  //     const n = Number(headerCount.innerText || headerCount.textContent) || 0;
  //     updateBottomCartBadge(n);
  //   } else {
  //     // Optional: fetch from server (example)
  //     // fetch('cart_count.php').then(r=>r.json()).then(j=> updateBottomCartBadge(j.count));
  //     updateBottomCartBadge(0);
  //   }
  // });
</script>
<script>

/* ===== GLOBAL CART SYNC FUNCTION ===== */
function syncCartCount(count) {

    const headerBadge = document.getElementById("cartCount");
    const footerBadge = document.getElementById("footerCartCount");

    if(headerBadge){
        headerBadge.innerText = count;
    }

    if(footerBadge){
        footerBadge.innerText = count;

        // Hide badge if zero
        footerBadge.style.display = count > 0 ? "flex" : "none";
    }
}


/* ===== AUTO SYNC ON PAGE LOAD ===== */
document.addEventListener("DOMContentLoaded", () => {

    const footerBadge = document.getElementById("footerCartCount");

    if(footerBadge){
        const currentCount = Number(footerBadge.innerText) || 0;
        syncCartCount(currentCount);
    }

});


/* ===== OPTIONAL: GLOBAL EVENT SUPPORT ===== */
/* যদি অন্য পেজ থেকে custom event দিয়ে update করতে চাও */

window.addEventListener("cartUpdated", function(e){
    if(e.detail && typeof e.detail.count !== "undefined"){
        syncCartCount(e.detail.count);
    }
});

</script>
