<?php
session_start();
include 'dbconnect.php';

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nike - Just Do It</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="shortcut icon" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>

    <nav>
        <div class="logo">
            <h1>Shoe <span>MeRoyalty</span></h1>
        </div>
        <ul>
            <li><a href="#Home">Home</a></li>
            <li><a href="#Products">Products</a></li>
            <li><a href="#About">About</a></li>
            <li><a href="#Review">Review</a></li>
            <li><a href="#Services">Services</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.html">Login</a></li>
            <?php endif; ?>
        </ul>
        <div class="icons">
            <i class="fa-solid fa-cart-shopping" id="cart-icon"></i>
            <span id="cart-count">0</span>
        </div>
    </nav>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cart-sidebar">
        <h2>Shopping Cart</h2>
        <ul id="cart-items"></ul>
        <div class="cart-total">
            <p>Total: <span id="cart-total-price">₱0.00</span></p>
            <button id="checkout-btn">Checkout</button>
        </div>
        <i class="fa-solid fa-xmark" id="close-cart"></i>
    </div>

    <div class="products" id="Products">
        <h1>Products</h1>
        <div class="box">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <div class="image">
                        <img src="image/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    </div>
                    <div class="products_text">
                        <h2><?= htmlspecialchars($row['brand']) ?></h2>
                        <p><?= htmlspecialchars($row['name']) ?></p>
                        <h3>₱<?= number_format($row['price'], 2) ?></h3>
                        <button class="btn add-to-cart"
                                data-id="<?= $row['id'] ?>"
                                data-name="<?= htmlspecialchars($row['name']) ?>"
                                data-price="<?= $row['price'] ?>"
                                data-img="image/<?= $row['image'] ?>">
                            Add To Cart
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let cartSidebar = document.getElementById("cart-sidebar");
            let cartIcon = document.getElementById("cart-icon");
            let closeCart = document.getElementById("close-cart");
            let cartItems = document.getElementById("cart-items");
            let cartTotalPrice = document.getElementById("cart-total-price");
            let cartCount = document.getElementById("cart-count");

            let cart = [];

            // Open Cart Sidebar
            cartIcon.addEventListener("click", function () {
                cartSidebar.classList.add("open");
            });

            // Close Cart Sidebar
            closeCart.addEventListener("click", function () {
                cartSidebar.classList.remove("open");
            });

            // Add to Cart Functionality
            document.querySelectorAll(".add-to-cart").forEach(button => {
                button.addEventListener("click", function () {
                    let id = this.getAttribute("data-id");
                    let name = this.getAttribute("data-name");
                    let price = parseFloat(this.getAttribute("data-price"));
                    let img = this.getAttribute("data-img");

                    let existingItem = cart.find(item => item.id === id);
                    if (existingItem) {
                        existingItem.quantity += 1;
                    } else {
                        cart.push({ id, name, price, img, quantity: 1 });
                    }

                    updateCart();
                });
            });

            function updateCart() {
                cartItems.innerHTML = "";
                let totalPrice = 0;
                let totalCount = 0;

                cart.forEach(item => {
                    let li = document.createElement("li");
                    li.innerHTML = `
                        <img src="${item.img}" width="50">
                        <span>${item.name} (₱${item.price.toFixed(2)}) x ${item.quantity}</span>
                        <button class="remove-item" data-id="${item.id}">Remove</button>
                    `;
                    cartItems.appendChild(li);

                    totalPrice += item.price * item.quantity;
                    totalCount += item.quantity;
                });

                cartTotalPrice.textContent = `₱${totalPrice.toFixed(2)}`;
                cartCount.textContent = totalCount;

                document.querySelectorAll(".remove-item").forEach(button => {
                    button.addEventListener("click", function () {
                        let id = this.getAttribute("data-id");
                        cart = cart.filter(item => item.id !== id);
                        updateCart();
                    });
                });
            }
        });
    </script>

    <style>
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -350px;
            width: 300px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.2);
            padding: 20px;
            transition: right 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }
        .cart-sidebar.open {
            right: 0;
        }
        .cart-sidebar h2 {
            margin-bottom: 10px;
        }
        .cart-sidebar ul {
            list-style: none;
            padding: 0;
            overflow-y: auto;
            flex-grow: 1;
        }
        .cart-sidebar li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .cart-sidebar img {
            border-radius: 5px;
        }
        .cart-total {
            padding: 10px;
            text-align: center;
            background: #f8f8f8;
        }
        .cart-sidebar button {
            background: #ff3f6c;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        #cart-icon {
            font-size: 24px;
            cursor: pointer;
        }
        #cart-count {
            background: red;
            color: white;
            font-size: 12px;
            padding: 3px 6px;
            border-radius: 50%;
            position: absolute;
            top: 10px;
            right: 10px;
        }
        #close-cart {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
        }
    </style>

</body>
</html>
