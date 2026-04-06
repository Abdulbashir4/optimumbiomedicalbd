<?php
include "../server_connection.php";
include "includes/header.php";

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");

$subcategories = $conn->query("
    SELECT s.*, c.category_name
    FROM subcategories s
    LEFT JOIN categories c ON s.category_id = c.category_id
    ORDER BY s.subcategory_name
");

$brands = $conn->query("
    SELECT b.*, s.subcategory_name, c.category_name
    FROM brands b
    LEFT JOIN subcategories s ON b.subcategory_id = s.subcategory_id
    LEFT JOIN categories c ON s.category_id = c.category_id
    ORDER BY b.brand_name
");

$products = $conn->query("
    SELECT p.*, 
           c.category_name, 
           s.subcategory_name,
           b.brand_name
    FROM products p
    LEFT JOIN subcategories s ON p.subcategory_id = s.subcategory_id
    LEFT JOIN categories c ON s.category_id = c.category_id
    LEFT JOIN brands b ON p.brand_id = b.brand_id
    ORDER BY p.product_id DESC
");
?>

<form method="post" action="modules/export.php">

<div class="max-w-7xl mx-auto py-4 px-0 space-y-8">

<!-- 🔝 TOP BUTTONS -->
<div class="flex justify-between items-center bg-white p-4 rounded shadow">
    <h1 class="text-xl font-bold">Multi Select Export Panel</h1>
    <div class="flex gap-4">
        <button type="submit"
            class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
            Export Selected
        </button>

       <button type="button"
    onclick="openImportModal()"
    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
    Import
</button>

    </div>
</div>

<!-- ================= CATEGORY ================= -->
<div class="bg-white rounded shadow">
    <div class="p-4 border-b font-semibold text-lg">Category</div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Select</th>
                    <th class="p-3">#SL</th>
                    <th class="p-3">Image</th>
                    <th class="p-3">Category Name</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($c=$categories->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                        <input type="checkbox" name="categories[]" value="<?= $c['category_id'] ?>">
                    </td>
                    <td class="p-3"><?= $i++ ?></td>
                    <td class="p-3">
                        <?php if($c['category_image']): ?>
                            <img src="../<?= $c['category_image'] ?>"
                                 class="w-12 h-12 object-cover rounded">
                        <?php endif; ?>
                    </td>
                    <td class="p-3"><?= htmlspecialchars($c['category_name']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= SUB CATEGORY ================= -->
<div class="bg-white rounded shadow">
    <div class="p-4 border-b font-semibold text-lg">Sub Category</div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Select</th>
                    <th class="p-3">#SL</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Sub Category</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($s=$subcategories->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                        <input type="checkbox" name="subcategories[]" value="<?= $s['subcategory_id'] ?>">
                    </td>
                    <td class="p-3"><?= $i++ ?></td>
                    <td class="p-3"><?= htmlspecialchars($s['category_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($s['subcategory_name']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= BRAND ================= -->
<div class="bg-white rounded shadow">
    <div class="p-4 border-b font-semibold text-lg">Brand</div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Select</th>
                    <th class="p-3">#SL</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Sub Category</th>
                    <th class="p-3">Brand</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($b=$brands->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                        <input type="checkbox" name="brands[]" value="<?= $b['brand_id'] ?>">
                    </td>
                    <td class="p-3"><?= $i++ ?></td>
                    <td class="p-3"><?= htmlspecialchars($b['category_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($b['subcategory_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($b['brand_name']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================= PRODUCT ================= -->
<div class="bg-white rounded shadow">
    <div class="p-4 border-b font-semibold text-lg">Product</div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Select</th>
                    <th class="p-3">#SL</th>
                    <th class="p-3">Image</th>
                    <th class="p-3">Product</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Sub Category</th>
                    <th class="p-3">Brand</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($p=$products->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                        <input type="checkbox" name="products[]" value="<?= $p['product_id'] ?>">
                    </td>
                    <td class="p-3"><?= $i++ ?></td>
                    <td class="p-3">
                        <?php if($p['thumbnail']): ?>
                            <img src="../uploads/products/<?= $p['thumbnail'] ?>"
                                 class="w-12 h-12 object-cover rounded">
                        <?php endif; ?>
                    </td>
                    <td class="p-3"><?= htmlspecialchars($p['product_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($p['category_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($p['subcategory_name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($p['brand_name']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

</form>

<!-- IMPORT MODAL -->
<div id="importModal"
     class="fixed inset-0 bg-gray-200 bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white rounded shadow-lg w-full max-w-md p-6 relative">

        <h2 class="text-lg font-bold mb-4">Import ZIP File</h2>

        <form method="post"
              action="modules/import.php"
              enctype="multipart/form-data">

            <input type="file"
                   name="zip_file"
                   required
                   class="w-full border p-2 rounded mb-4">

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeImportModal()"
                        class="px-4 py-2 border rounded">
                    Cancel
                </button>

                <button type="submit"
                        name="import_zip"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                    Import Now
                </button>
            </div>

        </form>

    </div>
</div>



<?php include "includes/footer.php"; ?>
