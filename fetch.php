<?php
include 'dbconnect.php';

echo password_hash("Admin321", PASSWORD_DEFAULT);


$sql = "SELECT * FROM products ORDER BY id DESC"; // Show latest products first
$result = mysqli_query($conn, $sql);

/*// function updateCartDisplay() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

    // Update cart icon or badge
    const cartCount = document.querySelector("#cart-count");
    if (cartCount) {
        cartCount.textContent = totalItems;
    }
    updateCartDisplay(); 
}
*/

while ($row = $result->fetch_assoc()): ?>
    <div class="box">
    <?php while ($row = $result->fetch_assoc()): ?>
        <link rel="stylesheet" type="text/css" href="style.css">
        <div class="card">
            <div class="small_card">
                <i class="fa-solid fa-heart"></i>
                <i class="fa-solid fa-share"></i>
            </div>

            <div class="image">
                <img src="image/<?= htmlspecialchars($row['image']) ?>?v=<?= time(); ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            </div>

            <div class="products_text">
                <h2><?= htmlspecialchars($row['brand']) ?></h2>
                <p><?= htmlspecialchars($row['name']) ?></p>
                <h3>₱<?= number_format($row['price'], 2) ?></h3>
                <div class="products_star">
                    <?php
                    for ($i = 0; $i < 5; $i++) {
                        echo $i < $row['review_stars'] ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                    }
                    ?>
                </div>
                <button class="btn add-to-cart" 
                    data-id="<?= $row['id'] ?>" 
                    data-name="<?= htmlspecialchars($row['name']) ?>" 
                    data-price="₱<?= number_format($row['price'], 2) ?>" 
                    data-img="image/<?= $row['image'] ?>">
                    Add To Cart
                </button>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php endwhile; ?>


