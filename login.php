<?php
include 'dbconnect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role']; // Store role in session
            $_SESSION['email'] = $user['email'];


            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: Admin.php");
            } else {
                header("Location: products.php");
            }
            exit();
        } else {
            // Redirect back to login.html with an error message for invalid password
            header("Location: login.html?error=invalid_password");
            exit();
        }
    } else {
        // Redirect back to login.html with an error message for no user found
        header("Location: login.html?error=no_user");
        exit();
    }
}
?>