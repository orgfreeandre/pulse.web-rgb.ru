function renderPulseProducts(products) {

    const grid = document.getElementById('pulse-product-grid');
    if (!grid) return;

    grid.innerHTML = '';

    products.forEach(product => {

        grid.innerHTML += `
            <div class="pulse-card">
                <h4>${product.name}</h4>
                <div>${product.price}</div>
            </div>
        `;
    });
}
