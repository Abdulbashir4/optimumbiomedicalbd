document.addEventListener("DOMContentLoaded", function(){

    const products = document.querySelectorAll(".productCheck");

    products.forEach(cb => {
        cb.addEventListener("change", function(){
            if(this.checked){
                console.log("Auto include category & subcategory");
            }
        });
    });

});



function openImportModal(){
    document.getElementById('importModal').classList.remove('hidden');
    document.getElementById('importModal').classList.add('flex');
}

function closeImportModal(){
    document.getElementById('importModal').classList.add('hidden');
    document.getElementById('importModal').classList.remove('flex');
}
