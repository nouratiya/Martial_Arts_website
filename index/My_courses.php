<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['htu_martial_arts'])) {
    header("Location: ../sign_log/Login.php");
    exit();
}

// Get user info
$user_identifier = $_SESSION['htu_martial_arts'];
if (strpos($user_identifier, '@') !== false) {
    $user_query = "SELECT * FROM users WHERE email = '$user_identifier' LIMIT 1";
} else {
    $user_query = "SELECT * FROM users WHERE full_name = '$user_identifier' LIMIT 1";
}

$user_result = mysqli_query($conn, $user_query);
if (!$user_result || mysqli_num_rows($user_result) == 0) {
    header("Location: ../sign_log/Login.php");
    exit();
}

$user = mysqli_fetch_assoc($user_result);
$user_id = $user['user_id'];

// Handle booking deletion
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // Verify booking belongs to user before deleting
    $verify_query = "SELECT * FROM bookings WHERE booking_id = '$delete_id' AND user_id = '$user_id'";
    $verify_result = mysqli_query($conn, $verify_query);
    
    if (mysqli_num_rows($verify_result) > 0) {
        $delete_query = "DELETE FROM bookings WHERE booking_id = '$delete_id' AND user_id = '$user_id'";
        if (mysqli_query($conn, $delete_query)) {
            $message = "Booking cancelled successfully!";
        } else {
            $error = "Error cancelling booking: " . mysqli_error($conn);
        }
    } else {
        $error = "Booking not found or access denied!";
    }
}

// Get all bookings for the user
$bookings_query = "SELECT * FROM bookings WHERE user_id = '$user_id' ORDER BY booking_date DESC";
$bookings_result = mysqli_query($conn, $bookings_query);

// Separate bookings by type
$memberships = [];
$special_courses = [];
$weekly_classes = [];

if ($bookings_result && mysqli_num_rows($bookings_result) > 0) {
    while ($booking = mysqli_fetch_assoc($bookings_result)) {
        $type = $booking['booking_type'];
        
        if ($type === 'memberships' || $type === 'membership') {
            $memberships[] = $booking;
        } elseif ($type === 'courses' || $type === 'course') {
            $special_courses[] = $booking;
        } elseif ($type === 'classes' || $type === 'class') {
            $weekly_classes[] = $booking;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - HTU Martial Arts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="../CSS/my-courses.css">
    <link rel="stylesheet" href="../nav/nav.css">
    <link rel="stylesheet" href="../footer/footer.css">
</head>
<body>
    <!-- nav -->
    <?php include '../nav/nav.php'; ?>

    <!-- Header -->
    <header class="page-header">
        <div class="container">
            <h1>My Courses & Bookings</h1>
            <p>Manage all your martial arts training and memberships in one place</p>
        </div>
    </header>
    
    <main class="container">
        <!-- Messages -->
        <?php if (isset($message)): ?>
            <div class="message-box success-message">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="message-box error-message">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Section 1: Memberships -->
        <section class="section" id="memberships">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-crown"></i> My Memberships
                </h2>
            </div>
            
            <?php if (count($memberships) > 0): ?>
                <div class="bookings-grid">
                    <?php foreach ($memberships as $membership): ?>
                        <div class="booking-card">
                            <div class="booking-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="booking-info">
                                <h3 class="booking-name"><?php echo htmlspecialchars($membership['item_name']); ?></h3>
                                <p class="booking-date">
                                    <i class="fas fa-calendar"></i>
                                    Started: <?php echo date('M d, Y', strtotime($membership['booking_date'])); ?>
                                </p>
                                <p class="booking-price">
                                    JOD<?php echo $membership['price']; ?>/month
                                </p>
                            </div>
                            <div class="booking-actions">
                                <a href="?delete_id=<?php echo $membership['booking_id']; ?>" 
                                   class="cancel-btn" 
                                   onclick="return confirm('Are you sure you want to cancel this membership?')">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No Active Memberships</h3>
                    <a href="courses.php" class="action-link">
                        View Membership Plans
                    </a>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Section 2: Special Courses -->
        <section class="section" id="courses">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-dumbbell"></i> Special Courses
                </h2>
            </div>
            
            <?php if (count($special_courses) > 0): ?>
                <div class="bookings-grid">
                    <?php foreach ($special_courses as $course): ?>
                        <div class="booking-card">
                            <div class="booking-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="booking-info">
                                <h3 class="booking-name"><?php echo htmlspecialchars($course['item_name']); ?></h3>
                                <p class="booking-date">
                                    <i class="fas fa-calendar"></i>
                                    Start: <?php echo date('M d, Y', strtotime($course['booking_date'])); ?>
                                    at <?php echo $course['booking_time']; ?>
                                </p>
                                <p class="booking-price">
                                    JOD<?php echo $course['price']; ?>
                                </p>
                            </div>
                            <div class="booking-actions">
                                <a href="my_book.php?form=courses" class="update-btn">
                                    <i class="fas fa-edit"></i> Reschedule
                                </a>
                                <a href="?delete_id=<?php echo $course['booking_id']; ?>" 
                                   class="cancel-btn" 
                                   onclick="return confirm('Are you sure you want to cancel this course?')">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No Course Bookings</h3>
                    <a href="courses.php" class="action-link">
                        Browse Special Courses
                    </a>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Section 3: Weekly Classes -->
        <section class="section" id="classes">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-calendar-alt"></i> Weekly Classes
                </h2>
            </div>
            
            <?php if (count($weekly_classes) > 0): ?>
                <div class="bookings-grid">
                    <?php foreach ($weekly_classes as $class): ?>
                        <div class="booking-card">
                            <div class="booking-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="booking-info">
                                <h3 class="booking-name"><?php echo htmlspecialchars($class['item_name']); ?></h3>
                                <p class="booking-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M d, Y', strtotime($class['booking_date'])); ?>
                                </p>
                                <p class="booking-price">
                                    JOD<?php echo $class['price']; ?>
                                </p>
                            </div>
                            <div class="booking-actions">
                                <a href="my_book.php?form=classes" class="update-btn">
                                    <i class="fas fa-edit"></i> Reschedule
                                </a>
                                <a href="?delete_id=<?php echo $class['booking_id']; ?>" 
                                   class="cancel-btn" 
                                   onclick="return confirm('Are you sure you want to cancel this class?')">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>   
                <div class="empty-state">
                    <h3>No Class Bookings</h3>
                    <a href="courses.php" class="action-link">
                        View Class Timetable
                    </a>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <!--  Footer -->
    <?php include '../footer/footer.php'; ?>
</body>
</html>