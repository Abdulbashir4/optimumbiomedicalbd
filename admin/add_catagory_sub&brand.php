<?php
include '../server_connection.php';

/* ---------- Helper ---------- */
function redirect($to=null){
    $url = $to ?? $_SERVER['PHP_SELF'];
    header("Location: $url");
    exit;
}

/* ---------- POST ACTIONS ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $act = $_POST['action'] ?? '';

    /* ===== CATEGORY ===== */

    // Add Category
    if ($act === 'add_category' && ($name = trim($_POST['category_name'] ?? '')) !== '') {

        $imgPath = null;

        if (!empty($_FILES['category_image']['name'])) {

            $uploadDir = '../uploads/categories/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time().'_'.basename($_FILES['category_image']['name']);
            move_uploaded_file($_FILES['category_image']['tmp_name'], $uploadDir.$fileName);

            $imgPath = 'uploads/categories/'.$fileName;
        }

        $stmt = $conn->prepare("INSERT INTO categories (category_name, category_image) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $imgPath);
        $stmt->execute();
        $stmt->close();

        redirect();
    }

    // Update Category
    if ($act === 'update_category'
        && ($id = intval($_POST['category_id'] ?? 0))
        && ($name = trim($_POST['category_name'] ?? '')) !== '') {

        $imgSql = "";
        $params = [$name, $id];
        $types = "si";

        if (!empty($_FILES['category_image']['name'])) {

            $uploadDir = '../uploads/categories/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time().'_'.basename($_FILES['category_image']['name']);
            move_uploaded_file($_FILES['category_image']['tmp_name'], $uploadDir.$fileName);

            $imgPath = 'uploads/categories/'.$fileName;

            $imgSql = ", category_image = ?";
            $params = [$name, $imgPath, $id];
            $types = "ssi";
        }

        $stmt = $conn->prepare("UPDATE categories SET category_name = ? $imgSql WHERE category_id = ?");
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();

        redirect();
    }

    /* ===== SUBCATEGORY ===== */

    if ($act === 'add_subcategory'
        && ($cid = intval($_POST['category_id'] ?? 0))
        && ($name = trim($_POST['subcategory_name'] ?? '')) !== '') {

        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)");
        $stmt->bind_param("is", $cid, $name);
        $stmt->execute();
        $stmt->close();
        redirect();
    }

    if ($act === 'update_subcategory'
        && ($id = intval($_POST['subcategory_id'] ?? 0))
        && ($cid = intval($_POST['category_id'] ?? 0))
        && ($name = trim($_POST['subcategory_name'] ?? '')) !== '') {

        $stmt = $conn->prepare("UPDATE subcategories SET category_id = ?, subcategory_name = ? WHERE subcategory_id = ?");
        $stmt->bind_param("isi", $cid, $name, $id);
        $stmt->execute();
        $stmt->close();
        redirect();
    }

    /* ===== BRAND ===== */

    if ($act === 'add_brand'
        && ($sid = intval($_POST['subcategory_id'] ?? 0))
        && ($name = trim($_POST['brand_name'] ?? '')) !== '') {

        $stmt = $conn->prepare("INSERT INTO brands (subcategory_id, brand_name) VALUES (?, ?)");
        $stmt->bind_param("is", $sid, $name);
        $stmt->execute();
        $stmt->close();
        redirect();
    }

    if ($act === 'update_brand'
        && ($id = intval($_POST['brand_id'] ?? 0))
        && ($sid = intval($_POST['subcategory_id'] ?? 0))
        && ($name = trim($_POST['brand_name'] ?? '')) !== '') {

        $stmt = $conn->prepare("UPDATE brands SET subcategory_id = ?, brand_name = ? WHERE brand_id = ?");
        $stmt->bind_param("isi", $sid, $name, $id);
        $stmt->execute();
        $stmt->close();
        redirect();
    }
}

/* ---------- DELETE ACTIONS ---------- */

if (isset($_GET['delete_category'])) {
    $id = intval($_GET['delete_category']);

    if ($id) {
        $conn->query("DELETE b FROM brands b JOIN subcategories s ON b.subcategory_id=s.subcategory_id WHERE s.category_id=$id");
        $conn->query("DELETE FROM subcategories WHERE category_id=$id");
        $conn->query("DELETE FROM categories WHERE category_id=$id");
    }
    redirect();
}

if (isset($_GET['delete_subcategory'])) {
    $id = intval($_GET['delete_subcategory']);

    if ($id) {
        $conn->query("DELETE FROM brands WHERE subcategory_id=$id");
        $conn->query("DELETE FROM subcategories WHERE subcategory_id=$id");
    }
    redirect();
}

if (isset($_GET['delete_brand'])) {
    $id = intval($_GET['delete_brand']);
    if ($id) {
        $conn->query("DELETE FROM brands WHERE brand_id=$id");
    }
    redirect();
}

/* ---------- EDIT FETCH ---------- */

$editCategory = $editSubcategory = $editBrand = null;

if (isset($_GET['edit_category'])) {
    $id = intval($_GET['edit_category']);
    $editCategory = $conn->query("SELECT * FROM categories WHERE category_id=$id")->fetch_assoc();
}

if (isset($_GET['edit_subcategory'])) {
    $id = intval($_GET['edit_subcategory']);
    $editSubcategory = $conn->query("SELECT * FROM subcategories WHERE subcategory_id=$id")->fetch_assoc();
}

if (isset($_GET['edit_brand'])) {
    $id = intval($_GET['edit_brand']);
    $editBrand = $conn->query("SELECT * FROM brands WHERE brand_id=$id")->fetch_assoc();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name");
$subcategories = $conn->query("SELECT s.*, c.category_name FROM subcategories s LEFT JOIN categories c USING(category_id) ORDER BY s.subcategory_name");
$brands = $conn->query("SELECT b.*, s.subcategory_name, c.category_name FROM brands b LEFT JOIN subcategories s ON b.subcategory_id=s.subcategory_id LEFT JOIN categories c ON s.category_id=c.category_id ORDER BY b.brand_id DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Categories</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800">

<div class="max-w-6xl mx-auto p-6">

<h1 class="text-2xl font-bold mb-6">
Manage Categories · Subcategories · Brands
</h1>

<!-- Forms -->
<div class="grid lg:grid-cols-3 gap-6 mb-8">

<!-- CATEGORY FORM -->
<div class="bg-white p-4 rounded shadow">
<h2 class="font-semibold mb-3">Category</h2>

<form method="post" enctype="multipart/form-data" class="space-y-3">

<?php if($editCategory): ?>
<input type="hidden" name="action" value="update_category">
<input type="hidden" name="category_id" value="<?= $editCategory['category_id'] ?>">

<input name="category_name"
value="<?= htmlspecialchars($editCategory['category_name']) ?>"
class="w-full border rounded px-3 py-2" required>

<input type="file" name="category_image"
class="w-full border rounded px-3 py-2">

<?php if($editCategory['category_image']): ?>
<img src="../<?= $editCategory['category_image'] ?>" class="h-16 mt-2 rounded">
<?php endif; ?>

<div class="flex gap-2">
<button class="bg-green-600 text-white px-3 py-2 rounded">Update</button>
<a href="<?= $_SERVER['PHP_SELF'] ?>" class="border px-3 py-2 rounded">Cancel</a>
</div>

<?php else: ?>

<input type="hidden" name="action" value="add_category">

<input name="category_name"
placeholder="Category name"
class="w-full border rounded px-3 py-2" required>

<input type="file"
name="category_image"
class="w-full border rounded px-3 py-2" required>

<button class="w-full bg-indigo-600 text-white px-3 py-2 rounded">
Add Category
</button>

<?php endif; ?>
</form>
</div>

<!-- SUBCATEGORY FORM -->
<div class="bg-white p-4 rounded shadow">
<h2 class="font-semibold mb-3">Subcategory</h2>

<form method="post" class="space-y-3">

<?php if($editSubcategory): ?>
<input type="hidden" name="action" value="update_subcategory">
<input type="hidden" name="subcategory_id" value="<?= $editSubcategory['subcategory_id'] ?>">

<?php else: ?>
<input type="hidden" name="action" value="add_subcategory">
<?php endif; ?>

<select name="category_id" required class="w-full border rounded px-3 py-2">
<option value="">Select Category</option>
<?php foreach($categories as $c): ?>
<option value="<?= $c['category_id'] ?>"
<?= isset($editSubcategory) && $editSubcategory['category_id']==$c['category_id']?'selected':'' ?>>
<?= htmlspecialchars($c['category_name']) ?>
</option>
<?php endforeach; ?>
</select>

<input name="subcategory_name"
value="<?= $editSubcategory['subcategory_name'] ?? '' ?>"
placeholder="Subcategory name"
class="w-full border rounded px-3 py-2" required>

<button class="w-full bg-indigo-600 text-white px-3 py-2 rounded">
<?= $editSubcategory ? 'Update' : 'Add Subcategory' ?>
</button>

</form>
</div>

<!-- BRAND FORM -->
<div class="bg-white p-4 rounded shadow">
<h2 class="font-semibold mb-3">Brand</h2>

<form method="post" class="space-y-3">

<?php if($editBrand): ?>
<input type="hidden" name="action" value="update_brand">
<input type="hidden" name="brand_id" value="<?= $editBrand['brand_id'] ?>">
<?php else: ?>
<input type="hidden" name="action" value="add_brand">
<?php endif; ?>

<select name="subcategory_id" required class="w-full border rounded px-3 py-2">
<option value="">Select Subcategory</option>
<?php foreach($subcategories as $s): ?>
<option value="<?= $s['subcategory_id'] ?>"
<?= isset($editBrand) && $editBrand['subcategory_id']==$s['subcategory_id']?'selected':'' ?>>
<?= htmlspecialchars($s['subcategory_name']) ?>
</option>
<?php endforeach; ?>
</select>

<input name="brand_name"
value="<?= $editBrand['brand_name'] ?? '' ?>"
placeholder="Brand name"
class="w-full border rounded px-3 py-2" required>

<button class="w-full bg-indigo-600 text-white px-3 py-2 rounded">
<?= $editBrand ? 'Update' : 'Add Brand' ?>
</button>

</form>

</div>
</div>
<!-- ================= TABLE SECTION ================= -->
<div class="space-y-10 mt-10">

<!-- CATEGORY TABLE -->
<div class="bg-white p-4 rounded shadow overflow-x-auto">
<h3 class="font-semibold text-lg mb-4">Categories</h3>

<table class="min-w-full text-sm border border-gray-200">
<thead class="bg-gray-100 text-gray-700">
<tr>
<th class="border px-3 py-2 text-left">#</th>
<th class="border px-3 py-2 text-left">Category</th>
<th class="border px-3 py-2 text-left">Image</th>
<th class="border px-3 py-2 text-left">Actions</th>
</tr>
</thead>
<tbody>
<?php
$catRes = $conn->query("SELECT * FROM categories ORDER BY category_name");
$i=1;
while($c = $catRes->fetch_assoc()):
?>
<tr class="hover:bg-gray-50">
<td class="border px-3 py-2"><?= $i++ ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($c['category_name']) ?></td>
<td class="border px-3 py-2">
<?php if($c['category_image']): ?>
<img src="../<?= $c['category_image'] ?>" class="h-10 rounded">
<?php else: ?>
<span class="text-gray-400">No Image</span>
<?php endif; ?>
</td>
<td class="border px-3 py-2 space-x-2">
<a href="?edit_category=<?= $c['category_id'] ?>"
class="text-indigo-600 hover:underline">Edit</a>
<a href="?delete_category=<?= $c['category_id'] ?>"
onclick="return confirm('Delete this category?')"
class="text-red-600 hover:underline">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>


<!-- SUBCATEGORY TABLE -->
<div class="bg-white p-4 rounded shadow overflow-x-auto">
<h3 class="font-semibold text-lg mb-4">Subcategories</h3>

<table class="min-w-full text-sm border border-gray-200">
<thead class="bg-gray-100 text-gray-700">
<tr>
<th class="border px-3 py-2 text-left">#</th>
<th class="border px-3 py-2 text-left">Subcategory</th>
<th class="border px-3 py-2 text-left">Category</th>
<th class="border px-3 py-2 text-left">Actions</th>
</tr>
</thead>
<tbody>
<?php
$subRes = $conn->query("SELECT s.*, c.category_name 
                        FROM subcategories s
                        LEFT JOIN categories c USING(category_id)
                        ORDER BY s.subcategory_name");
$j=1;
while($s = $subRes->fetch_assoc()):
?>
<tr class="hover:bg-gray-50">
<td class="border px-3 py-2"><?= $j++ ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($s['subcategory_name']) ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($s['category_name']) ?></td>
<td class="border px-3 py-2 space-x-2">
<a href="?edit_subcategory=<?= $s['subcategory_id'] ?>"
class="text-indigo-600 hover:underline">Edit</a>
<a href="?delete_subcategory=<?= $s['subcategory_id'] ?>"
onclick="return confirm('Delete this subcategory?')"
class="text-red-600 hover:underline">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>


<!-- BRAND TABLE -->
<div class="bg-white p-4 rounded shadow overflow-x-auto">
<h3 class="font-semibold text-lg mb-4">Brands</h3>

<table class="min-w-full text-sm border border-gray-200">
<thead class="bg-gray-100 text-gray-700">
<tr>
<th class="border px-3 py-2 text-left">#</th>
<th class="border px-3 py-2 text-left">Brand</th>
<th class="border px-3 py-2 text-left">Subcategory</th>
<th class="border px-3 py-2 text-left">Category</th>
<th class="border px-3 py-2 text-left">Actions</th>
</tr>
</thead>
<tbody>
<?php
$brandRes = $conn->query("SELECT b.*, s.subcategory_name, c.category_name
                          FROM brands b
                          LEFT JOIN subcategories s ON b.subcategory_id=s.subcategory_id
                          LEFT JOIN categories c ON s.category_id=c.category_id
                          ORDER BY b.brand_id DESC");
$k=1;
while($b = $brandRes->fetch_assoc()):
?>
<tr class="hover:bg-gray-50">
<td class="border px-3 py-2"><?= $k++ ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($b['brand_name']) ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($b['subcategory_name']) ?></td>
<td class="border px-3 py-2"><?= htmlspecialchars($b['category_name']) ?></td>
<td class="border px-3 py-2 space-x-2">
<a href="?edit_brand=<?= $b['brand_id'] ?>"
class="text-indigo-600 hover:underline">Edit</a>
<a href="?delete_brand=<?= $b['brand_id'] ?>"
onclick="return confirm('Delete this brand?')"
class="text-red-600 hover:underline">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>
<!-- ================= END TABLE SECTION ================= -->

</div>
</body>
</html>
