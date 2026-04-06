<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php include 'pages/full_header.php'; 
    $gallery = $conn->query("SELECT * FROM company_gallery ORDER BY id DESC");
?>

<div class="grid lg:grid-cols-4  grid-cols-2 gap-4 mt-40 lg:p-10 p-4">
<?php while($img = $gallery->fetch_assoc()): ?>
    <img src="uploads/gallery/<?php echo $img['image_name']; ?>"
         class="w-full h-auto object-cover rounded-lg shadow">
<?php endwhile; ?>
</div>

    <?php include 'pages/footer.php';?>
</body>
</html>