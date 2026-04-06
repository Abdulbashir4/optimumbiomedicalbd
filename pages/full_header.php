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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
</head>
<body>
    <header class="bg-white border-b top-0 fixed z-10 w-full">
    <div class="flex w-full items-center gap-3 px-3 py-2 lg:px-10">

    <!-- Logo (Left) -->
    <div class="flex-shrink-0">
        <a href="index.php"><img src="uploads/side_image/<?php echo $compan['logo'];?>" class="h-10 lg:h-12 w-auto"></a>
    </div>

    <!-- Search (CENTER) -->
    <div class="flex flex-1 max-w-xl mx-auto min-w-0 relative">

    <input
        type="text"
        id="searchInput"
        placeholder="Search products..."
        class="w-full px-4 py-2 border border-yellow-400 rounded-l-full outline-none"
    >

    <button class="bg-yellow-400 px-4 rounded-r-full">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

    <!-- LIVE RESULT BOX -->
    <div id="searchResults"
         class="absolute left-0 top-full bg-white shadow-lg rounded w-full mt-1 hidden z-50 max-h-80 overflow-y-auto">
    </div>

</div>



    <!-- Icons (Right) -->
    <div class="hidden lg:flex items-center gap-5 flex-shrink-0">
        <i class="fa-regular fa-heart text-xl"></i>
        <a href="cart.php" class="relative">🛒
                <span id="cartCount"
                    class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                    <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>
                </span>
            </a>
    </div>


    <!-- Profile -->
      <!-- ✅ Dropdown Wrapper -->
    <div class="relative hidden lg:block">

        <!-- ✅ group wrapper -->
        <div class="group inline-block">

            <!-- ✅ Profile Image (Hover Trigger) -->
             <a href="user_redirect.php" class="block">
            <img id="headerProfileImg"
                 src="uploads/<?= htmlspecialchars($img) ?>"
                 class="w-10 h-10 rounded-full border object-cover cursor-pointer"
                 alt="profile">
                 </a>
            <!-- ✅ Dropdown Menu -->
            <div
                class="absolute right-0 mt-2 w-44 bg-white shadow-lg rounded-md border z-50
                       opacity-0 invisible group-hover:opacity-100 group-hover:visible
                       transition-all duration-200 z-[1000]">

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- ✅ Logged in: Logout -->
                    <a href="logout.php"
                       class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 rounded-md">
                        Logout
                    </a>
                <?php else: ?>
                    <!-- ❌ Not logged in: Login + Register -->
                    <a href="login.php"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">
                        Login
                    </a>

                    <a href="register.php"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">
                        Register
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>
    </div>

</div>


    <!-- ===== Navigation ===== -->
    <nav class="hidden lg:flex items-center gap-10 px-10 py-3 border-t">
        <button id="toggleBtn" class="bg-yellow-400 px-4 py-2 rounded flex items-center gap-2">
            <i class="fa-solid fa-bars"></i>
            Shop by Categories
        </button>
        <a href="shop.php" class="font-medium">All Products</a>
        <a href="#" class="font-medium">Hospital Bio Medical Service</a>
        <a href="#" class="font-medium">Other Service</a>
        <a href="#" class="font-medium">Profile</a>
        <a href="gallery.php" class="font-medium">Gallery</a>
        <a href="<?php echo $compan['facebook'];?>"><i class="fa-brands fa-square-facebook text-3xl"></i></a>
        <a href="<?php echo $compan['youtube'];?>"><i class="fa-brands fa-youtube text-3xl"></i></a>
        <a href="contact.php" class="font-medium">Contact Us</a>
        
    </nav>
</header>
<script>
const input = document.getElementById("searchInput");
const resultsBox = document.getElementById("searchResults");

let controller; // for aborting previous request

input.addEventListener("keyup", function(e){

    let query = this.value.trim();

    // Enter press করলে প্রথম result এ যাবে
    if(e.key === "Enter"){
        const firstLink = resultsBox.querySelector("a");
        if(firstLink){
            window.location.href = firstLink.href;
        }
        return;
    }

    if(query.length < 2){
        resultsBox.classList.add("hidden");
        resultsBox.innerHTML = "";
        return;
    }

    // Abort previous request
    if(controller) controller.abort();
    controller = new AbortController();

    fetch("search_ajax.php?q=" + encodeURIComponent(query), {
        signal: controller.signal
    })
    .then(res => res.json())
    .then(data => {

        if(!data || data.length === 0){
            resultsBox.innerHTML =
                `<div class="p-3 text-gray-500">No products found</div>`;
            resultsBox.classList.remove("hidden");
            return;
        }

        let html = "";

        data.forEach(item => {

            // Highlight matched text
            let name = item.product_name.replace(
                new RegExp("(" + query + ")", "gi"),
                `<span class="text-yellow-600 font-semibold">$1</span>`
            );

            html += `
                <a href="shop.php?product_id=${item.product_id}"
                   class="block px-4 py-2 hover:bg-gray-100 transition">
                   ${name}
                </a>
            `;
        });

        resultsBox.innerHTML = html;
        resultsBox.classList.remove("hidden");
    })
    .catch(err => {
        if(err.name !== "AbortError"){
            console.error(err);
        }
    });

});

// Click outside করলে dropdown hide
document.addEventListener("click", function(e){
    if(!input.contains(e.target) && !resultsBox.contains(e.target)){
        resultsBox.classList.add("hidden");
    }
});
</script>



</body>
</html>