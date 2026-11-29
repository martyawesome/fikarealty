const grid = document.getElementById('gallery-grid');
const orderInput = document.getElementById('gallery-order-input');

if (grid && orderInput) {
    new Sortable(grid, {
        animation: 150,
        onEnd: function () {
            const items = Array.from(grid.querySelectorAll('.gallery-item'));
            const order = items.map(el => el.dataset.id);

            // Update the hidden input value (e.g. "4,1,3,2")
            orderInput.value = order.join(',');
        }
    });
}