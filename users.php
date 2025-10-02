<?php include 'dbconnect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin - Users</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<style>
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
    width: 100%;
    justify-content: space-between;
}

.logo-icon {
    font-size: 24px;
    color: #ffc107;
    margin-right: 10px;
}

.brand-name {
    font-size: 18px;
    font-weight: bold;
}

.navbar-links {
    display: flex;
    align-items: center;
}

.navbar-links a {
    display: flex;
    align-items: center;
    color: #ddd;
    margin-left: 20px;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.3s ease;
}

.navbar-links a i {
    margin-right: 8px;
    min-width: 18px;
    text-align: center;
}

.navbar-links a:hover,
.navbar-links a.active {
    color: #ffc107;
}

/* Hamburger */
.hamburger {
    display: none;
    font-size: 26px;
    cursor: pointer;
    margin-left: 20px;
    color: white;
}

/* Main content */
.main-content {
    margin-top: 80px;
    padding: 40px;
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

/* Responsive */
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

    .logo-icon {
        font-size: 24px;
        color: #ffc107;
        margin-right: 10px;
    }

    .navbar-links.show {
        display: flex;
    }

    .navbar-links a {
        padding: 12px;
        text-align: left;
        border-top: 1px solid #444;
        margin-left: 0;
    }

    .main-content {
        padding: 20px;
    }

    table th, table td {
        font-size: 12px;
        padding: 8px;
    }
}
</style>
<script>
function toggleMenu() {
    const navLinks = document.querySelector('.navbar-links');
    navLinks.classList.toggle('show');
}
</script>
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div style="display:flex; align-items:center;">
            <i class="fas fa-crown logo-icon"></i>
            <div class="brand-name">ShoeMeRoyalty Admin</div>
        </div>
        <i class="fas fa-bars hamburger" onclick="toggleMenu()"></i>
    </div>
    <nav class="navbar-links">
        <a href="admin.php"><i class="fas fa-box-open"></i> Products</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Users</a>
        <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="login.html"><i class="fas fa-users"></i> Logout</a>
    </nav>
</header>

<main class="main-content">
    <h2>User Management</h2>
<?php
$result = mysqli_query($conn, "SELECT id, full_name, email FROM users ORDER BY id DESC");
if(mysqli_num_rows($result) > 0) {
    echo '<table>
           <thead>
            <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            </tr>
           </thead>
        <tbody>';
    while ($user = mysqli_fetch_assoc($result)) {
    echo '<tr>
            <td>'.htmlspecialchars($user['id']).'</td>
            <td>'.htmlspecialchars($user['full_name']).'</td>
            <td>'.htmlspecialchars($user['email']).'</td>
            <!--
            <td>
                <a href="edit_user.php?id='.$user['id'].'" style="margin-right:10px; color:#007bff; text-decoration:none;"><i class="fas fa-edit"></i> Edit</a>
                <a href="delete_user.php?id='.$user['id'].'" onclick="return confirm(\'Are you sure you want to delete this user?\');" style="color:#dc3545; text-decoration:none;"><i class="fas fa-trash-alt"></i> Delete</a>
            </td>
            -->
          </tr>';
}

    echo '</tbody></table>';
} else {
    echo '<p>No users found.</p>';
}
?>

</main>

</body>
</html>
