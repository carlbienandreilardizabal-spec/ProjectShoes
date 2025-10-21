<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
* { box-sizing: border-box; }
.row { display: flex; flex-wrap: wrap; margin: 0 -16px; }
.col-25 { flex: 25%; padding: 0 16px; }
.col-50 { flex: 50%; padding: 0 16px; }
.col-75 { flex: 75%; padding: 0 16px; }
.container {
    background-color: #f9f9f9;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}
h3 { color: #2c3e50; margin-bottom: 10px; }
label { font-size: 14px; font-weight: bold; color: #555; display: block; margin: 12px 0 5px; }
input[type="text"], select {
    width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px;
    margin-bottom: 15px; font-size: 14px; background-color: #f9f9f9;
    transition: all 0.3s ease;
}
input[type="text"]:focus, select:focus {
    border-color: #7b68ee; outline: none; box-shadow: 0 0 5px rgba(123, 104, 238, 0.4);
}
.icon-container { margin-bottom: 20px; }
.icon-container label { display: flex; align-items: center; font-size: 16px; margin-bottom: 10px; cursor: pointer; }
.icon-container input[type="radio"] { margin-right: 10px; }
.icon-container i, .icon-container img { margin-right: 10px; }
.btn {
    background-color: #04AA6D; color: white; padding: 12px;
    margin: 10px 0; border: none; width: 100%;
    border-radius: 8px; cursor: pointer; font-size: 17px;
    transition: background-color 0.3s ease;
}
.btn:hover { background-color: #45a049; }
a { color: #2196F3; text-decoration: none; text-align: center; display: inline-block; width: 100%; }
hr { border: 1px solid #ddd; margin: 20px 0; }
span.price { font-weight: bold; color: #2c3e50; }
@media (max-width: 800px) {
    .row { flex-direction: column-reverse; }
    .col-25 { margin-bottom: 20px; }
}
</style>
</head>
<body>

<div class="row">
  <div class="col-75">
    <div class="container">
      <form action="place_order.php" method="POST">
        <div class="row">
          <!-- Billing Info -->
          <div class="col-50">
            <h3>Billing Address</h3>
            <label>Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required>
            <label>Email</label>
            <input type="text" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" required>
            <label>Address</label>
            <input type="text" name="address" required>
            <label>Contact No.</label>
            <input type="text" name="contact" required>
          </div>
          <!-- Payment Method -->
          <div class="col-50">
            <h3>Payment</h3>
            <div class="icon-container">
              <label><input type="radio" name="mode_of_purchasing" value="COD" required><img src="image/cod.png" width="40"> Cash on Delivery</label>
              <label><input type="radio" name="mode_of_purchasing" value="Visa"><i class="fa fa-cc-visa" style="color:navy;"></i> Visa</label>
              <label><input type="radio" name="mode_of_purchasing" value="MasterCard"><i class="fa fa-cc-mastercard" style="color:red;"></i> MasterCard</label>
              <label><input type="radio" name="mode_of_purchasing" value="Gcash"><img src="gcash.png" width="40"> Gcash</label>
              <label><input type="radio" name="mode_of_purchasing" value="PayMaya"><img src="paymaya.jpeg" width="40"> PayMaya</label>
            </div>
          </div>
        </div>

        <!-- Hidden Inputs for Cart Data -->
        <input type="hidden" name="cart_data" id="cart-data-hidden">
        <input type="hidden" name="total_price" id="total-price-hidden">

        <!-- Order Summary -->
        <h3>Order Summary</h3>
        <div id="cart-summary"></div>

        <input type="submit" class="btn" value="Continue to checkout">
      </form>
    </div>
  </div>
</div>

<script>
// ✅ Populate checkout page from localStorage
document.addEventListener("DOMContentLoaded", function () {
    const checkoutItems = JSON.parse(localStorage.getItem("checkout_items") || "[]");

    if (checkoutItems.length === 0) {
        alert("No items found for checkout. Please go back to your cart.");
        window.location.href = "addtocart.html";
        return;
    }

    const container = document.getElementById("cart-summary");
    let totalAmount = 0;

    checkoutItems.forEach(item => {
        const quantity = item.quantity || 1;
        const price = parseFloat(String(item.price).replace("₱", "").replace(",", ""));
        const itemTotal = price * quantity;
        totalAmount += itemTotal;

        container.innerHTML += `
            <div style="margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 10px;">
                <img src="${item.img}" width="60" style="vertical-align: middle; margin-right: 10px;">
                <strong>${item.name}</strong> - Size: ${item.size}<br>
                ${item.price} × ${quantity} = ₱${itemTotal.toFixed(2)}
            </div>
        `;
    });

    container.innerHTML += `<h3>Total: ₱${totalAmount.toFixed(2)}</h3>`;

    // Set hidden inputs for form submission
    document.getElementById("cart-data-hidden").value = JSON.stringify(checkoutItems);
    document.getElementById("total-price-hidden").value = totalAmount.toFixed(2);
});
</script>

</body>
</html>
