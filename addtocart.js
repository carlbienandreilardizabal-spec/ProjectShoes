document.addEventListener("DOMContentLoaded", function () {
    const addToCartButtons = document.querySelectorAll(".add-to-cart");

    addToCartButtons.forEach(button => {
        button.addEventListener("click", function () {
            const productId = this.getAttribute("data-id");
            const sizeDropdown = document.getElementById(`size-${productId}`);
            const selectedSize = sizeDropdown ? sizeDropdown.value : null;

            const item = {
                id: productId,
                name: this.getAttribute("data-name"),
                price: this.getAttribute("data-price").replace('₱', '').replace(',', ''),
                img: this.getAttribute("data-img"),
                size: selectedSize
            };

            addToCart(item);
            alert(`${item.name} (Size ${item.size}) added to cart!`);
        });
    });

    updateCartDisplay();
});

function addToCart(item) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    const existingItem = cart.find(product => product.id === item.id);

    if (existingItem) {
        existingItem.quantity = (existingItem.quantity || 1) + 1;
    } else {
        item.quantity = 1;
        cart.push(item);
    }

    localStorage.setItem('cart', JSON.stringify(cart));

    updateCartDisplay(); 
}

