<?php
session_start();
include 'dbconnect.php';
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
    background-image: url("image/bg1.png");
    font-family: Arial, sans-serif;
    font-size: 17px;
    padding: 8px;
    margin: 0;
    color: #333;
}

* {
    box-sizing: border-box;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -16px;
}

.col-25 {
    flex: 25%;
    padding: 0 16px;
}

.col-50 {
    flex: 50%;
    padding: 0 16px;
}

.col-75 {
    flex: 75%;
    padding: 0 16px;
}

.container {
    background-color: #f9f9f9;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

h3 {
    color: #2c3e50;
    margin-bottom: 10px;
}

label {
    font-size: 14px;
    font-weight: bold;
    color: #555;
    display: block;
    margin: 12px 0 5px;
}

input[type="text"], select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
    background-color: #f9f9f9;
    transition: all 0.3s ease;
}

input[type="text"]:focus, select:focus {
    border-color: #7b68ee;
    outline: none;
    box-shadow: 0 0 5px rgba(123, 104, 238, 0.4);
}

.icon-container {
    margin-bottom: 20px;
}

.icon-container label {
    display: flex;
    align-items: center;
    font-size: 16px;
    margin-bottom: 10px;
    cursor: pointer;
}

.icon-container input[type="radio"] {
    margin-right: 10px;
}

.icon-container i, .icon-container img {
    margin-right: 10px;
}

/* New style for hiding payment details */
.payment-details-hidden {
    display: none;
}

.btn {
    background-color: #04AA6D;
    color: white;
    padding: 12px;
    margin: 10px 0;
    border: none;
    width: 100%;
    border-radius: 8px;
    cursor: pointer;
    font-size: 17px;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #45a049;
}

a {
    color: #2196F3;
    text-decoration: none;
    text-align: center;
    display: inline-block;
    width: 100%;
}

hr {
    border: 1px solid #ddd;
    margin: 20px 0;
}

span.price {
    font-weight: bold;
    color: #2c3e50;
}

select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
    font-size: 16px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    appearance: none;
}

select:focus {
    border-color: #7b68ee;
    outline: none;
    box-shadow: 0 0 5px rgba(123, 104, 238, 0.4);
    background-color: #fff;
}

@media (max-width: 800px) {
    .row {
        flex-direction: column-reverse;
    }

    .col-25 {
        margin-bottom: 20px;
    }
}
</style>
</head>
<body>

<div class="row">
    <div class="col-75">
        <div class="container">
            <form action="index.html">
                
                <div class="row">
                    <div class="col-50">
                        <h3>Billing Address</h3>
                        <label for="fname"><i class="fa fa-user"></i> Full Name</label>
                        <input type="text" id="fname" name="firstname" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required>
                        <label for="email"><i class="fa fa-envelope"></i> Email</label>
                        <input type="text" id="email" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
                        <label for="adr"><i class="fa fa-address-card-o"></i> Address</label>
                        <input type="text" id="adr" name="address" placeholder="" required>
                        <label for="city"><i class="fa fa-phone"></i> Contact No.</label>
                        <input type="text" id="city" name="city" placeholder="" required>
                    </div>

                    <div class="col-50">
                        <h3>Payment</h3>

                        <div id="onlinePaymentDetails">
                            <label for="payment-method">Select Payment Methods</label>
                            <div class="icon-container">
                                <label>
                                    <input type="radio" name="payment-method" value="COD" class="payment-radio">
                                    <img src="image/cod.png" alt="COD" style="width: 40px; height: auto;"> Cash on Delivery
                                </label>
                                <label>
                                    <input type="radio" name="payment-method" value="visa" class="payment-radio" >
                                    <i class="fa fa-cc-visa" style="color:navy;"></i> Visa
                                </label>
                                <label>
                                    <input type="radio" name="payment-method" value="mastercard" class="payment-radio" >
                                    <i class="fa fa-cc-mastercard" style="color:red;"></i> MasterCard
                                </label>
                                <label>
                                    <input type="radio" name="payment-method" value="gcash" class="payment-radio">
                                    <img src="gcash.png" alt="Gcash" style="width: 40px; height: auto;"> Gcash
                                </label>
                                <label>
                                    <input type="radio" name="payment-method" value="paymaya" class="payment-radio">
                                    <img src="paymaya.jpeg" alt="PayMaya" style="width: 40px; height: auto;"> PayMaya
                                </label>
                            </div>
                            
                            <label for="cname">Name on Card</label>
                            <input type="text" id="cname" name="cardname" placeholder="">
                            <label for="ccnum">Credit card number</label>
                            <input type="text" id="ccnum" name="cardnumber" placeholder="" >
                        </div>
                    </div>
                </div>

                <label>
                    <input type="checkbox" checked="checked" name="sameadr"> Shipping address same as billing
                </label>
                <input type="submit" value="Continue to checkout" class="btn">
                <a href="products.php" class="btn" style="display:inline-block;">Continue Shopping</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    updateCartDisplay(); 
    const paymentTypeSelect = document.getElementById("payment");
    const onlinePaymentDetails = document.getElementById("onlinePaymentDetails");
    const onlinePaymentRadios = document.querySelectorAll('.payment-radio');
    const cardNameInput = document.getElementById('cname');
    const cardNumberInput = document.getElementById('ccnum');

    function toggleOnlinePaymentFields() {
        if (paymentTypeSelect.value === "online") {
            onlinePaymentDetails.classList.remove("payment-details-hidden");

            onlinePaymentRadios.forEach(radio => radio.setAttribute('required', 'required'));
            cardNameInput.setAttribute('required', 'required');
            cardNumberInput.setAttribute('required', 'required');
            onlinePaymentRadios.forEach(radio => radio.disabled = false);
            cardNameInput.disabled = false;
            cardNumberInput.disabled = false;

        } else {
            onlinePaymentDetails.classList.add("payment-details-hidden");

            onlinePaymentRadios.forEach(radio => radio.removeAttribute('required'));
            cardNameInput.removeAttribute('required');
            cardNumberInput.removeAttribute('required');
            onlinePaymentRadios.forEach(radio => radio.disabled = true);
            cardNameInput.disabled = true;
            cardNumberInput.disabled = true;

            // Reset values
            onlinePaymentRadios.forEach(radio => {
                radio.checked = false; 
            });
            cardNameInput.value = ''; 
            cardNumberInput.value = '';
        }
    }

    toggleOnlinePaymentFields();

    paymentTypeSelect.addEventListener("change", toggleOnlinePaymentFields);
});

// Update cart display on checkout page
function updateCartDisplay() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // the cart summary to be visible on the checkout page.
    let cartItemsContainer = document.getElementById("cart-items");
    let totalElement = document.getElementById("total-price");

    cartItemsContainer.innerHTML = "";
    let totalAmount = 0;

    cart.forEach((item, index) => {
        let quantity = item.quantity || 1;
        let cleanPrice = parseFloat(item.price.replace(/[₱,]/g, ""));
        let itemTotal = cleanPrice * quantity;
        totalAmount += itemTotal;

        cartItemsContainer.innerHTML += `
            <div class="cart-item">
                <div class="cart-item-image">
                     <img src="${item.img}">
                </div>
                <div class="cart-item-details">
                    <p><strong>${item.name}</strong></p>
                    <p>Size: ${item.size}</p>
                    <p>${item.price} × ${quantity}</p>
                    <p>Total: ₱${itemTotal.toFixed(2)}</p>
                    <button class="remove-item" data-index="${index}">Remove</button>
                </div>
            </div>
        `;
    });

    totalElement.innerText = totalAmount.toFixed(2);

    document.querySelectorAll(".remove-item").forEach((button) => {
        button.addEventListener("click", function () {
            removeFromCart(this.getAttribute("data-index"));
        });
    });
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartDisplay();
}
</script>

</body>
</html>