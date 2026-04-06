<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body>
    <footer>
    <?php include 'bottom_navigation_bar.php';?>
    <section class="bg-gray-200 border-t border-yellow-600 grid grid-cols-1 lg:grid-cols-12 px-10 py-4">
        <div class="col-span-4 lg:mb-0 mb-3">
            <h1 class="font-bold text-xl lg:text-2xl border border-gray-500 px-2 py-1 lg:w-[250px] w-full rounded">Address</h1>
            <p><?php echo $compan['address'];?></p>
            <p><?php echo $compan['email'];?></p>
            <p><?php echo $compan['phone'];?></p>
        </div>

        <div class="col-span-4 lg:mb-0 mb-3">
            <h1 class="font-bold text-xl lg:text-2xl border border-gray-500 px-2 py-1 lg:w-[250px] w-full rounded">Company Info</h1>
            <div class="flex flex-col items-start">
                <button>About Us</button>
                <button>Help Center</button>
                <button>Term And Condition</button>
                <button>Privecy Policy</button>
            </div>
        </div>

        <div class="col-span-4 lg:mb-0 mb-3">
            <h1 class="font-bold text-xl lg:text-2xl border border-gray-500 px-2 py-1 lg:w-[250px] w-full rounded">Our Scocial NetWork</h1>
            <p>Facebook</p>
            <p>You Tube</p>
            <p>Instragram</p>
            <p>Whatsapp</p>
            <p>Mesenger</p>
        </div>
    </section>
    <section class="flex flex-row justify-center h-10 bg-gray-800 w-full items-center mx-auto">
        <p class="text-center text-white"><?php echo $compan['company_name'];?> Copy Right 2026. Developer Abdul Basir</p>
    </section>
</footer>
</body>
</html>