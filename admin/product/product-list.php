<?php include "../../server_connection.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product List</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 min-h-screen text-gray-800">

<div class="max-w-7xl mx-auto px-4 py-8">

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-semibold">Product List</h1>
    <div class="flex gap-3">
        <button id="bulkDeleteBtn"
                class="bg-red-600 text-white px-4 py-2 rounded hidden">
            Delete Selected
        </button>
        <a href="add_product.php"
           class="bg-indigo-600 text-white px-4 py-2 rounded">
           Add Product
        </a>
    </div>
</div>

<input type="text"
       id="liveSearch"
       placeholder="Live search..."
       class="w-full mb-4 border px-3 py-2 rounded" />

<div id="productContainer"></div>

</div>

<script>
let currentPage = 1;
let currentSearch = '';

function loadProducts(page = 1, search = '') {
    currentPage = page;
    currentSearch = search;

    fetch(`product-data.php?page=${page}&q=${encodeURIComponent(search)}`)
    .then(res => res.text())
    .then(html => {
        document.getElementById('productContainer').innerHTML = html;
    });
}

// Initial Load
loadProducts();

// Live Search
document.getElementById('liveSearch').addEventListener('input', function(){
    loadProducts(1, this.value);
});

// Pagination Click (Event Delegation)
document.addEventListener('click', function(e){
    if(e.target.classList.contains('pageBtn')){
        loadProducts(e.target.dataset.page, currentSearch);
    }
});

// Single Delete
document.addEventListener('click', function(e){
    const btn = e.target.closest('.deleteBtn');
    if(!btn) return;

    if(!confirm('Delete this product?')) return;

    fetch('/ecommerce/delete.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'product_id='+btn.dataset.id
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            loadProducts(currentPage,currentSearch);
        }
    });
});

// Bulk Checkbox Toggle
document.addEventListener('change', function(e){
    if(e.target.classList.contains('selectProduct')){
        const checked = document.querySelectorAll('.selectProduct:checked');
        document.getElementById('bulkDeleteBtn').classList.toggle('hidden', checked.length===0);
    }
});

// Bulk Delete
document.getElementById('bulkDeleteBtn').addEventListener('click', function(){
    const checked = document.querySelectorAll('.selectProduct:checked');
    if(!checked.length) return;

    if(!confirm('Delete selected products?')) return;

    const ids = Array.from(checked).map(cb=>cb.value);

    fetch('bulk-delete.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({ids:ids})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            loadProducts(currentPage,currentSearch);
            this.classList.add('hidden');
        }
    });
});
</script>

</body>
</html>
