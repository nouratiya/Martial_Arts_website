<?php
include '../index/conn.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $password = $_POST['password'];

// check if username exists
    $check_sql = "SELECT * FROM users 
                  WHERE 
                  full_name = '$name'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
 // Username exists
        echo "<script>
                alert('Username \\'$name\\' already exists! Please choose another.');
                window.location.href = 'register.php';
              </script>";
    } else {

    $sql = "INSERT INTO users 
         (full_name, email, phone_number, date_of_birth, password, role)
         VALUES
         ('$name', '$email', '$phone', '$dob', '$password', 'user')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
       echo header("Location: login.php");
        exit();
    } else {
      echo "Error: " . mysqli_error($conn);    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - HTU Martial Arts</title>
    <link rel="stylesheet" href="sign.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<section class="signup-container">
    <div class="form-header">
        <div class="logo-circle">
            <i class="fas fa-fist-raised"></i>
        </div>
        <h2>Create your Account</h2>
    </div>

    <form id="signupForm" method="POST" action="">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Full Name</label>
            <input type="text" id="name" name="name" required placeholder="Enter your full name">
        </div>

        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
        </div>

        <div class="form-group">
            <label><i class="fas fa-phone"></i> Phone Number</label>
            <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
        </div>

        <div class="form-group">
            <label><i class="fas fa-calendar-alt"></i> Date of Birth</label>
            <input type="date" id="dob" name="dob" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" id="password" name="password" required placeholder="Create a password">
        </div>
        

        <div class="checkbox-group">
            <input type="checkbox" id="terms" required>
            <label for="terms">
                I agree to the <a href="#" class="terms-link">Terms & Conditions</a>
            </label>
        </div>

        <button type="submit" name="submit">
            <i class="fas fa-user-plus"></i> Sign Up
        </button>
    </form>

    <p id="signupMsg"></p>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

    <div class="form-footer">
        <p>By signing up, you agree to our <a href="#">Privacy Policy</a></p>
    </div>
</section>

<script src="Sign.js"></script>
</body>
</html>