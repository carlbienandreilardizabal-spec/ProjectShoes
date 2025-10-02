document.addEventListener("DOMContentLoaded", function () {
    const cartItemsContainer = document.getElementById("cart-items");
    const clearCartButton = document.getElementById("clear-cart");
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function displayCart() {
        cartItemsContainer.innerHTML = "";
        if (cart.length === 0) {
            cartItemsContainer.innerHTML = "<p>Cart is empty.</p>";
        } else {
            cart.forEach((item, index) => {
                const cartItem = document.createElement("div");
                cartItem.classList.add("cart-item");
                cartItem.innerHTML = `
                    <div class="cart-item-image">
                        <img src="${item.img}" alt="${item.name}">
                    </div>
                    <div class="cart-item-details">
                        <p><strong>${item.name}</strong></p>
                        <p>${item.price}</p>
                    </div>
                    <button class="remove-btn" data-index="${index}">Remove</button>
                `;

                cartItemsContainer.appendChild(cartItem);
            });

            // Add event listeners for all remove buttons
            document.querySelectorAll(".remove-btn").forEach(button => {
                button.addEventListener("click", function () {
                    const index = this.getAttribute("data-index");
                    removeItem(index);
                });
            });
        }
    }

    function removeItem(index) {
        cart.splice(index, 1); // Remove item from array
        localStorage.setItem("cart", JSON.stringify(cart)); // Update local storage
        displayCart(); // Refresh display
    }

    // Display cart items on page load
    displayCart();

    // Clear Cart Functionality
    clearCartButton.addEventListener("click", function () {
        localStorage.removeItem("cart");  // Remove cart data
        cart = [];  // Clear the array
        displayCart();  // Refresh display
        alert("Cart has been cleared!");
    });
});


