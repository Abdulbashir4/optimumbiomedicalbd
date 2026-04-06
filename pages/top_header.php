<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body>
    <header>
  <div class="flex w-full items-center gap-3 px-3 lg:px-10 py-3  border-b border-yellow-600 shadow-xl fixed top-0 z-10 bg-gray-50">

    <!-- Logo (Left) -->
    <div class="flex-shrink-0">
        <a href="index.php"><img src="uploads/side_image/<?php echo $compan['logo'];?>" class="h-10 lg:h-14 w-auto"></a>
        
    </div>

    <!-- Search (CENTER) -->
    <div class="flex flex-1 max-w-xl mx-auto min-w-0">
        <input
            type="text"
            placeholder="Search products..."
            class="w-full min-w-0 px-4 py-2 border border-yellow-400 rounded-l-full outline-none"
        >
        <button class="bg-yellow-400 px-4 rounded-r-full flex-shrink-0">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>

    <!-- Profile -->
      <!-- ✅ Dropdown Wrapper -->
    <div class="relative">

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

</header>
</body>
</html>