document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('product-form');
    const productsList = document.getElementById('products-list');
    const resetBtn = document.getElementById('reset-btn');

    function fetchProducts() {
        fetch('products_action.php?action=list')
        .then(res=>res.text())
        .then(html => { productsList.innerHTML = html; });
    }

    form.addEventListener('submit', function(e){
        e.preventDefault();
        const data = new FormData(form);
        fetch('products_action.php?action=save', {
            method: 'POST',
            body: data
        })
        .then(res=>res.json())
        .then(resp => {
            alert(resp.message);
            if(resp.success) { form.reset(); fetchProducts(); }
        });
    });

    resetBtn.addEventListener('click', ()=> form.reset());

    window.editProduct = function(p){
        document.getElementById('product-id').value = p.id;
        document.getElementById('product-name').value = p.name;
        document.getElementById('product-description').value = p.description;
        document.getElementById('product-price').value = p.price;
        document.getElementById('product-stock').value = p.stock;
        document.getElementById('product-category').value = p.category_id;
    }

    window.deleteProduct = function(id){
        if(confirm('Delete product?')){
            fetch('products_action.php?action=delete&id='+id)
            .then(res=>res.json())
            .then(resp=>{ alert(resp.message); if(resp.success) fetchProducts(); });
        }
    }

    fetchProducts();
});
