<?php
include '../index/conn.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_POST['login'])) {
    $name = $_POST['username']; 
    $password = $_POST['password'];

    // check if the user  
    $sql = "SELECT * FROM users WHERE full_name='$name' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $role = $user['role'];
        $_SESSION['htu_martial_arts'] = $user['full_name']; 
        $_SESSION['password'] = $user['password'];
        $_SESSION['role'] = $role;

    if ($role === 'admin') {
            header("Location: ../index/admin.php");
        } else {
            header("Location: ../index/index.php");
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HTU Martial Arts</title>
    <link rel="stylesheet" href="./sign.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<section class="login-container">
    <div class="form-header">
        <div class="logo-circle">
            <i class="fas fa-fist-raised"></i>
        </div>
        <h2>Welcome Back</h2>
    </div>

    <form id="loginForm" method="POST" action="">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Username (Full Name)</label>
            <input type="text" id="loginname" name="username" required placeholder="Enter your full name">
        </div>

        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" id="loginPassword" name="password" required placeholder="Enter your password">
        </div>

        <button type="submit" name="login">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>

    <p id="errorMsg">
        <?php if (isset($error)) echo $error; ?>
    </p>

    <p>
        Don't have an account?
        <a href="sign_up.php">Sign up here</a>
    </p>
</section>

<script src="Sign.js"></script>
</body>
</html>