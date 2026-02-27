<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../index/conn.php';



// Check if user is admin 
$is_admin = false;
if (isset($_SESSION['htu_martial_arts'])) {
    $user_identifier = $_SESSION['htu_martial_arts'];
    $user_query = "SELECT is_admin, role FROM users WHERE email = ? OR full_name = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $user_query);
    mysqli_stmt_bind_param($stmt, "ss", $user_identifier, $user_identifier);
    mysqli_stmt_execute($stmt);
    $user_result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($user_result)) {
        $is_admin = (isset($user['is_admin']) && $user['is_admin'] == 1) || 
                    (isset($user['role']) && $user['role'] === 'admin');
    }
}
?>
<!-- nav -->
<nav class="navbar">
    <div class="container">
        <a href="../index/index.php" class="logo">
            <i class="fas fa-fist-raised"></i>
            <span>HTU</span>Martial Arts
        </a>
        
        <button class="mobile-menu-btn" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
        
        <ul class="nav-menu">
            <li><a href="../index/index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="../index/courses.php"><i class="fas fa-dumbbell"></i> Courses</a></li>
            <li><a href="../index/my_book.php"><i class="fas fa-bookmark"></i> My Book</a></li>
            <li><a href="../index/My_courses.php"><i class="fas fa-calendar-alt"></i> MyCourses</a></li>
            
            <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                <!-- Show Admin if user is admin -->
                <?php if($is_admin): ?>
                <li><a href="../index/admin.php"><i class="fas fa-user-shield"></i> Admin </a></li>
                <?php endif; ?>
                
                <li class="user-menu">
                    <a href="#"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['htu_martial_arts']); ?></a>
                    <ul class="dropdown">
                        <li><a href="../sign_log/sign_out.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="../sign_log/Login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>