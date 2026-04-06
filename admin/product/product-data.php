<?php
include "../../server_connection.php";

$perPage = 10;
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$search = $_GET['q'] ?? '';

$where = [];
$params = [];
$types = '';

if($search!=''){
    $where[] = "(p.product_name LIKE CONCAT('%',?,'%') 
                OR p.short_description LIKE CONCAT('%',?,'%'))";
    $params[] = $search;
    $params[] = $search;
    $types .= 'ss';
}

$whereSQL = count($where) ? 'WHERE '.implode(' AND ',$where) : '';

$countSql="SELECT COUNT(*) as total FROM products p $whereSQL";
$stmt=$conn->prepare($countSql);
if($types) $stmt->bind_param($types,...$params);
$stmt->execute();
$total=$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$pages = max(1, ceil($total/$perPage));
$offset=($page-1)*$perPage;

$sql="SELECT p.*, c.category_name, sc.subcategory_name, b.brand_name
      FROM products p
      LEFT JOIN categories c ON p.category_id=c.category_id
      LEFT JOIN subcategories sc ON p.subcategory_id=sc.subcategory_id
      LEFT JOIN brands b ON p.brand_id=b.brand_id
      $whereSQL
      ORDER BY p.product_id DESC
      LIMIT ? OFFSET ?";

$stmt=$conn->prepare($sql);

if($types){
    $bindTypes = $types.'ii';
    $bindParams = array_merge($params,[$perPage,$offset]);
    $stmt->bind_param($bindTypes,...$bindParams);
}else{
    $stmt->bind_param('ii',$perPage,$offset);
}

$stmt->execute();
$res=$stmt->get_result();
?>

<!-- HEADER (Desktop Only) -->
<div class="hidden md:grid grid-cols-12 bg-gray-100 text-sm font-semibold p-3 border-b">
    <div class="col-span-1">#</div>
    <div class="col-span-3">Product</div>
    <div class="col-span-2">Category</div>
    <div class="col-span-2">Sub Category</div>
    <div class="col-span-1">Brand</div>
    <div class="col-span-1 text-right">Price</div>
    <div class="col-span-1 text-center">Stock</div>
    <div class="col-span-1 text-center">Actions</div>
</div>

<?php while($p=$res->fetch_assoc()): ?>
<?php
$pid=$p['product_id'];
$thumb = !empty($p['thumbnail'])
    ? '../../uploads/products/'.$p['thumbnail']
    : 'https://via.placeholder.com/80';
?>

<div class="grid grid-cols-1 md:grid-cols-12 gap-4 p-4 border-b bg-white mb-4 md:mb-0">

    <!-- ID (Desktop Only) -->
    <div class="hidden md:block md:col-span-1 text-sm">
        <?php echo $pid; ?>
    </div>

    <!-- Product Info -->
    <div class="md:col-span-3 flex gap-3">
        <img src="<?php echo $thumb; ?>"
             class="w-20 h-20 object-cover rounded border">
        <div>
            <div class="font-semibold text-gray-800">
                <?php echo htmlspecialchars($p['product_name']); ?>
            </div>

            <!-- Mobile Structured Info -->
            <div class="md:hidden text-sm text-gray-600 mt-2 space-y-1">
                <div><span class="font-medium">Category:</span> <?php echo htmlspecialchars($p['category_name']); ?></div>
                <div><span class="font-medium">Sub Category:</span> <?php echo htmlspecialchars($p['subcategory_name']); ?></div>
                <div><span class="font-medium">Brand:</span> <?php echo htmlspecialchars($p['brand_name']); ?></div>
                <div><span class="font-medium">Price:</span> $<?php echo number_format($p['price'],2); ?></div>
                <div><span class="font-medium">Stock:</span> <?php echo $p['stock_qty']; ?></div>
            </div>
        </div>
    </div>

    <!-- Desktop Columns -->
    <div class="hidden md:block md:col-span-2 text-sm">
        <?php echo htmlspecialchars($p['category_name']); ?>
    </div>

    <div class="hidden md:block md:col-span-2 text-sm">
        <?php echo htmlspecialchars($p['subcategory_name']); ?>
    </div>

    <div class="hidden md:block md:col-span-1 text-sm">
        <?php echo htmlspecialchars($p['brand_name']); ?>
    </div>

    <div class="hidden md:block md:col-span-1 text-right text-sm font-semibold">
        $<?php echo number_format($p['price'],2); ?>
    </div>

    <div class="hidden md:block md:col-span-1 text-center text-sm">
        <?php echo $p['stock_qty']; ?>
    </div>

    <!-- Buttons -->
    <div class="md:col-span-1 flex gap-2 mt-3 md:mt-0">
        <a href="../../edit.php?product_id=<?php echo $pid; ?>"
           class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">
           Edit
        </a>

        <button data-id="<?php echo $pid; ?>"
                class="deleteBtn px-3 py-1 bg-red-100 text-red-800 rounded text-sm">
           Delete
        </button>
    </div>

</div>


<?php endwhile; ?>

<!-- Pagination -->
<div class="flex justify-center gap-2 mt-4">
<?php for($i=1;$i<=$pages;$i++): ?>
<button data-page="<?php echo $i; ?>"
        class="pageBtn px-3 py-1 border rounded <?php echo $i==$page?'bg-indigo-600 text-white':''; ?>">
<?php echo $i; ?>
</button>
<?php endfor; ?>
</div>