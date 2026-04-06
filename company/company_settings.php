<?php
include "../server_connection.php";

$result = $conn->query("SELECT * FROM company_info WHERE id=1");

if(!$result){
    die($conn->error);
}

$data = $result->fetch_assoc();

if(!$data){
    $conn->query("INSERT INTO company_info (id) VALUES (1)");
    $result = $conn->query("SELECT * FROM company_info WHERE id=1");
    $data = $result->fetch_assoc();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-4 md:mx-auto mt-10 md:mt-16 bg-white p-4 md:p-8 rounded-2xl shadow-lg">

<h2 class="text-2xl md:text-3xl font-bold mb-6 text-center text-gray-800">
    Company Information
</h2>

<form action="save_company.php" method="POST" enctype="multipart/form-data" class="space-y-6">

<!-- Name + Phone -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <div>
        <label class="block mb-1 font-medium text-gray-700">Name</label>
        <input name="company_name"
               value="<?php echo $data['company_name']; ?>"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">Phone Number</label>
        <input name="phone"
               value="<?php echo $data['phone']; ?>"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>

</div>

<!-- Social -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <div>
        <label class="block mb-1 font-medium text-gray-700">Facebook</label>
        <input name="facebook"
               value="<?php echo $data['facebook']; ?>"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">YouTube</label>
        <input name="youtube"
               value="<?php echo $data['youtube']; ?>"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">Map Location</label>
        <input name="map_location"
               value="<?php echo $data['map_location']; ?>"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>

</div>

<!-- Email -->
<div>
    <label class="block mb-1 font-medium text-gray-700">Email</label>
    <input name="email"
           value="<?php echo $data['email']; ?>"
           class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
</div>

<!-- Address -->
<div>
    <label class="block mb-1 font-medium text-gray-700">Address</label>
    <textarea name="address"
              rows="3"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500"><?php echo $data['address']; ?></textarea>
</div>

<!-- About -->
<div>
    <label class="block mb-1 font-medium text-gray-700">About Company</label>
    <textarea name="about_us"
              rows="3"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500"><?php echo $data['about_us']; ?></textarea>
</div>

<!-- Logo -->
<div>
    <label class="block mb-2 font-medium text-gray-700">Company Logo</label>

    <?php if($data['logo']): ?>
        <img src="../uploads/side_image/<?php echo $data['logo']; ?>"
             class="w-28 h-28 object-contain border rounded-lg mb-3 p-2 bg-gray-50">
    <?php endif; ?>

    <input type="file" name="logo"
           class="w-full border rounded-lg p-2 bg-white">
</div>

<!-- Banner -->
<div>
    <label class="block mb-2 font-medium text-gray-700">Banner Image</label>

    <?php if($data['banner']): ?>
        <img src="../image/<?php echo $data['banner']; ?>"
             class="w-full h-40 md:h-56 object-cover border rounded-lg mb-3">
    <?php endif; ?>

    <input type="file" name="banner"
           class="w-full border rounded-lg p-2 bg-white">
</div>

<!-- Multiple Upload Sections -->
<div class="space-y-5">

    <div>
        <label class="block mb-2 font-medium text-gray-700">
            Slider Images (Multiple)
        </label>
        <input type="file" name="slider_image[]" multiple
               class="w-full border rounded-lg p-2 bg-white">
    </div>

    <div>
        <label class="block mb-2 font-medium text-gray-700">
            Right Slider Images (Multiple)
        </label>
        <input type="file" name="right_slider[]" multiple
               class="w-full border rounded-lg p-2 bg-white">
    </div>

    <div>
        <label class="block mb-2 font-medium text-gray-700">
            Gallery Images
        </label>
        <input type="file" name="gallery[]" multiple
               class="w-full border rounded-lg p-2 bg-white">
    </div>

</div>

<!-- Save Button -->
<button class="w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold transition">
    Save Information
</button>

</form>
</div>
</body>

</html>