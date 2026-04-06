document.addEventListener('click', function(e){
    const btn = e.target.closest('.deleteBtn');
    if(!btn) return;

    if(!confirm('Delete this product?')) return;

    fetch('/ecommerce/delete.php', {   // <-- FIXED
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'product_id='+btn.dataset.id
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            loadProducts(currentPage,currentSearch);
        } else {
            alert('Delete failed');
        }
    })
    .catch(err=>{
        console.error(err);
        alert('Server error');
    });
});
