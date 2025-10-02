<?php
include 'dbconnect.php';

session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: admin.php");
    exit;
}

// Handle stock update
if (isset($_POST['update_stock'])) {
    $edit_id = intval($_POST['edit_id']);
    $new_stock = intval($_POST['new_stock']);
    $update_sql = "UPDATE products SET stock = $new_stock WHERE id = $edit_id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Error updating stock: " . mysqli_error($conn);
    }
}

// Handle product addition/update
if (isset($_POST['save_product'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $review_stars = intval($_POST['review_stars']);
    $stock = intval($_POST['stock']);
    $image = $_FILES['image']['name'];
    $sizes = mysqli_real_escape_string($conn, $_POST['sizes']);


    if (!empty($image)) {
        $target_dir = "image/";
        $target_file = $target_dir . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    if ($id > 0) {
        if (!empty($image)) {
           $sql = "UPDATE products SET 
            brand='$brand', name='$name', price='$price', 
            review_stars='$review_stars', stock='$stock', sizes='$sizes', image='$image' 
        WHERE id=$id";

        } else {
            $sql = "UPDATE products SET 
            brand='$brand', name='$name', price='$price', 
            review_stars='$review_stars', stock='$stock', sizes='$sizes'
            WHERE id=$id";
        }
    } else {
      $sql = "INSERT INTO products (brand, name, price, review_stars, stock, sizes, image)
    VALUES ('$brand', '$name', '$price', '$review_stars', '$stock', '$sizes', '$image')";



    }

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM products WHERE id = $edit_id");
    $edit_product = mysqli_fetch_assoc($edit_result);
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleA.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    /* Reset layout */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f4f5f9;
}

/* Navbar */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: linear-gradient(to right, #343a40, #212529);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
    z-index: 1000;
    color: pink;
}

.navbar-left {
    display: flex;
    align-items: center;
}

.logo-icon {
    font-size: 24px;
    color: #ffc107;
    margin-right: 10px;
}

.brand-name {
    font-size: 18px;
}

.navbar-links a {
    color: #ddd;
    margin-left: 20px;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.3s ease;
}

.navbar-links a:hover {
    color: #ffc107;
}

/* Main content */
.main-content {
    margin-top: 80px;
    padding: 40px;
}

/* Forms */
form {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}

label {
    font-weight: 600;
    display: block;
    margin-top: 20px;
    margin-bottom: 8px;
}

input[type="text"],
input[type="number"],
input[type="file"] {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 14px;
    background-color: #007bff;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

th {
    background-color: #343a40;
    color: white;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

img {
    width: 60px;
    border-radius: 5px;
}

.btn-edit,
.btn-delete {
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 5px;
    font-size: 14px;
    margin: 0 2px;
}

.btn-edit {
    background-color: #28a745;
    color: white;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
}

.btn-edit:hover {
    background-color: #218838;
}

.btn-delete:hover {
    background-color: #c82333;
}

/* Responsive Navbar */
.hamburger {
    display: none;
    font-size: 26px;
    cursor: pointer;
    margin-left: 20px;
    color: white;
}

/* Default navbar layout */
.navbar-links {
    display: flex;
    align-items: center;
}

/* Responsive Rules */
@media (max-width: 768px) {
    .navbar {
        flex-wrap: wrap;
        padding: 15px;
    }

    .navbar-left {
        width: 100%;
        justify-content: space-between;
    }

    .hamburger {
        display: block;
    }

    .navbar-links {
        display: none;
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
    }

    .navbar-links.show {
        display: flex;
    }

    .navbar-links a {
        padding: 12px;
        text-align: left;
        border-top: 1px solid #444;
    }

    .main-content {
        padding: 20px;
    }

    form {
        padding: 20px;
    }

    table th, table td {
        font-size: 12px;
        padding: 8px;
    }

    img {
        width: 40px;
    }
}

</style>
<body>

<!-- Navbar Header -->
<header class="navbar">
    <div class="navbar-left">
        <i class="fas fa-crown logo-icon"></i>
        <span class="brand-name">ShoeMeRoyalty Admin</span>
        <div class="hamburger" onclick="toggleMenu()">☰</div>
    </div>
    <nav class="navbar-links">
        <a href="admin.php"><i class="fas fa-box-open"></i> Products</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="login.html"><i class="fas fa-users"></i> Logout</a>
    </nav>
</header>
<script>
    function toggleMenu() {
        const nav = document.getElementById('navbarLinks');
        nav.classList.toggle('show');
    }
</script>

<!-- Main Content -->
<div class="main-content">
    <?php if (isset($edit_product)) { ?>
        <h2>Edit Stock for "<?php echo htmlspecialchars($edit_product['name']); ?>"</h2>
        <form action="admin.php" method="POST">
            <input type="hidden" name="edit_id" value="<?php echo $edit_product['id']; ?>">
            <label>New Stock Quantity:</label>
            <input type="number" name="new_stock" min="0" value="<?php echo $edit_product['stock']; ?>" required><br><br>
            <button type="submit" name="update_stock">Update Stock</button>
        </form>
        <hr>
    <?php } ?>

    <h2><?php echo isset($edit_product['id']) ? 'Update Product' : 'Add a Product'; ?></h2>
    <form action="admin.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo isset($edit_product['id']) ? $edit_product['id'] : ''; ?>">

        <label>Brand:</label>
        <input type="text" name="brand" value="<?php echo isset($edit_product['brand']) ? $edit_product['brand'] : ''; ?>" required>

        <label>Product Name:</label>
        <input type="text" name="name" value="<?php echo isset($edit_product['name']) ? $edit_product['name'] : ''; ?>" required>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" value="<?php echo isset($edit_product['price']) ? $edit_product['price'] : ''; ?>" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" min="0" value="<?php echo isset($edit_product['stock']) ? $edit_product['stock'] : ''; ?>" required>
        <label>Available Sizes (comma-separated):</label>
        <input type="text" name="sizes" value="<?php echo isset($edit_product['sizes']) ? htmlspecialchars($edit_product['sizes']) : ''; ?>" placeholder="e.g., 6,7,8,9,10">


        <label>Product Image:</label>
        <input type="file" name="image" accept="image/*" <?php echo isset($edit_product['id']) ? '' : 'required'; ?>>

        <button type="submit" name="save_product"><?php echo isset($edit_product['id']) ? 'Update Product' : 'Add Product'; ?></button>
    </form>

    <h2>Product List</h2>
    <table>
        <tr>
            <th>Image</th>
            <th>Brand</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Sizes</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><img src="image/<?php echo $row['image']; ?>" width="50"></td>
            <td><?php echo $row['brand']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td>₱<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo $row['sizes']; ?></td>
            <td>
              <a class="btn-edit" href="admin.php?edit=<?php echo $row['id']; ?>">Edit</a>
              <a class="btn-delete" href="admin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
