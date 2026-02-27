<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'conn.php';

// Check if user is logged in
if (!isset($_SESSION['htu_martial_arts'])) {
    echo "<script>alert('Please login first'); window.location.href='../sign_log/Login.php';</script>";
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
    echo "<script>alert('User not found. Please login again.'); window.location.href='../sign_log/Login.php';</script>";
    exit();
}

$user = mysqli_fetch_assoc($user_result);

// Get form data safely with default values
$full_name = isset($user['full_name']) ? $user['full_name'] : '';
$email = isset($user['email']) ? $user['email'] : '';
$phone_number = isset($user['phone_number']) ? $user['phone_number'] : (isset($user['phone']) ? $user['phone'] : '');

// If email doesn't exist in database, use the identifier
if (empty($email) && strpos($user_identifier, '@') !== false) {
    $email = $user_identifier;
}

// Get booking info from URL
$form_type = isset($_GET['form']) ? $_GET['form'] : 'courses';
$class_day = isset($_GET['day']) ? $_GET['day'] : '';
$class_time = isset($_GET['time']) ? $_GET['time'] : '';
$class_name = isset($_GET['class']) ? $_GET['class'] : '';
$plan_name = isset($_GET['plan']) ? $_GET['plan'] : '';

// Default price
$calculated_price = 0;
$item_name = '';

// Calculate price based on form type and selections
if ($form_type == 'courses') {
    if (isset($_POST['course_id'])) {
        $course_id = $_POST['course_id'];
        $course_query = "SELECT * FROM courses WHERE course_id = '$course_id'";
        $course_result = mysqli_query($conn, $course_query);
        if ($course = mysqli_fetch_assoc($course_result)) {
            $item_name = $course['name'];
            $calculated_price = $course['price'];
        }
    }
} 
elseif ($form_type == 'classes') {
    if ($class_day && $class_time && $class_name) {
        $item_name = "$class_name on $class_day at $class_time:00";
        $calculated_price = 20; // Standard class price
    }
}
elseif ($form_type == 'memberships') {
    if ($plan_name) {
        $membership_query = "SELECT * FROM memberships WHERE name = '$plan_name'";
        $membership_result = mysqli_query($conn, $membership_query);
        if ($membership = mysqli_fetch_assoc($membership_result)) {
            $item_name = $membership['name'] . " Membership";
            $calculated_price = $membership['price'];
        }
    }
}

// Handle form submission
$success = false;
$error = '';
$booking_id = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmation'])) {
    $form_type = $_POST['form_type'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $payment_method = $_POST['payment_method'];
    $special_requirements = isset($_POST['special_requirements']) ? $_POST['special_requirements'] : '';
    
    // Get final item details
    if ($form_type == 'courses') {
        $course_id = $_POST['course_id'];
        $course_query = "SELECT * FROM courses WHERE course_id = '$course_id'";
        $course_result = mysqli_query($conn, $course_query);
        if ($course = mysqli_fetch_assoc($course_result)) {
            $item_name = $course['name'];
            $calculated_price = $course['price'];
        }
    } 
    elseif ($form_type == 'classes') {
        $class_day = $_POST['class_day'];
        $class_time = $_POST['class_time'];
        $class_name = $_POST['class_name'];
        $item_name = "$class_name on $class_day at $class_time:00";
        $calculated_price = 20;
    }
    elseif ($form_type == 'memberships') {
        $membership_id = $_POST['membership_id'];
        $membership_query = "SELECT * FROM memberships WHERE membership_id = '$membership_id'";
        $membership_result = mysqli_query($conn, $membership_query);
        if ($membership = mysqli_fetch_assoc($membership_result)) {
            $item_name = $membership['name'] . " Membership";
            $calculated_price = $membership['price'];
        }
    }
    
    // Insert booking into database
    $insert_query = "INSERT INTO bookings (user_id, booking_type, item_name, booking_date, booking_time, price, payment_method, special_requirements, status) 
                     VALUES ('{$user['user_id']}', '$form_type', '$item_name', '$booking_date', '$booking_time', '$calculated_price', '$payment_method', '$special_requirements', 'pending')";
    
    if (mysqli_query($conn, $insert_query)) {
        $booking_id = mysqli_insert_id($conn);
        
        // Redirect directly to My Courses instead of showing success message
        header("Location: My_courses.php?booking_success=1&booking_id=" . $booking_id);
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now - HTU Martial Arts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
   
    <!-- CSS -->
    <link rel="stylesheet" href="../CSS/my_book.css">
    <link rel="stylesheet" href="../nav/nav.css">
    <link rel="stylesheet" href="../footer/footer.css">
</head>
<body>
<!-- nav -->
    <?php include '../nav/nav.php'; ?>
    
    <div class="booking-container">
        <div class="booking-header">
            <h1>Book Your Training</h1>
            <p>Welcome, <?php echo htmlspecialchars($full_name); ?>!</p>
        </div>
        
        <?php if ($error): ?>
            <div class="message error">
                <h2><i class="fas fa-exclamation-triangle"></i> Error</h2>
                <p><?php echo htmlspecialchars($error); ?></p>
                <a href="my_book.php" class="btn submit-btn">Try Again</a>
            </div>
        
        <?php else: ?>
<!-- Show forms based on form_type -->

<?php if ($form_type == 'courses'): ?>
<!-- FORM 1: SPECIALTY COURSES -->
                <div class="simple-form">
                    <h2><i class="fas fa-dumbbell"></i> Book a Specialty Course</h2>
                    
                    <?php
                    // Get courses from database
                    $courses_query = "SELECT * FROM courses";
                    $courses_result = mysqli_query($conn, $courses_query);
                    ?>
                    
                    <form method="POST" class="booking-form" id="bookingForm">
                        <input type="hidden" name="form_type" value="courses">
                        
<!-- INFORMATION 1-->
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Your Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required class="short-input">
                                </div>
                                
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required class="short-input">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone_number); ?>" required class="short-input">
                            </div>
                        </div>
                        
<!-- SELECT COURSE 1 -->
                        <div class="form-section">
                            <h3><i class="fas fa-graduation-cap"></i> Select Course</h3>
                            <div class="form-group">
                                <label>Choose Your Course:</label>
                                <select name="course_id" id="courseSelect" required onchange="calculateTotal()">
                                    <option value="">-- Choose your course --</option>
                                    <?php while($course = mysqli_fetch_assoc($courses_result)): ?>
                                        <option value="<?php echo $course['course_id']; ?>" data-price="<?php echo $course['price']; ?>">
                                            <?php echo htmlspecialchars($course['name']); ?> - JOD<?php echo $course['price']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
<!-- BOOKING DETAILS 1 -->
                        <div class="form-section">
                            <h3><i class="fas fa-calendar"></i> Booking Details</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label>Preferred Time</label>
                                    <select name="booking_time" required>
                                        <option value="">-- Select time --</option>
                                        <option value="08:00">08:00 AM</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="12:00">12:00 PM</option>
                                        <option value="14:00">02:00 PM</option>
                                        <option value="16:00">04:00 PM</option>
                                        <option value="18:00">06:00 PM</option>
                                        <option value="20:00">08:00 PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
<!-- SPECIAL REQUIREMENTS 1 -->
                        <div class="form-section">
                            <h3><i class="fas fa-sticky-note"></i> Special Requirements</h3>
                            <div class="form-group">
                                <textarea name="special_requirements" rows="4" placeholder="Any special notes or requirements for your training..."></textarea>
                            </div>
                        </div>
                        
<!-- TOTAL 1 -->
                        <div class="price-summary">
                            <div class="total-price">
                                <span class="label">Total Amount:</span>
                                <span class="amount">JOD<span id="totalAmount">0</span></span>
                            </div>
                            <p class="price-note">*Price includes all taxes and fees</p>
                        </div>
                        
<!--  PAYMENT 1-->
                        <div class="form-section">
                            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                            <div class="payment-options">
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="cash" id="cash" required>
                                    <label for="cash">
                                        <div class="payment-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Cash</span>
                                            <span class="payment-desc">Pay in person</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="card" id="card">
                                    <label for="card">
                                        <div class="payment-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Credit Card</span>
                                            <span class="payment-desc">Visa/Mastercard</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="paypal" id="paypal">
                                    <label for="paypal">
                                        <div class="payment-icon">
                                            <i class="fab fa-paypal"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">PayPal</span>
                                            <span class="payment-desc">Online payment</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!--CONFIRMATION 1-->
                        <div class="confirmation-section">
                            <div class="form-group">
                                <div class="confirmation-check">
                                    <input type="checkbox" id="confirmBooking" name="confirmation" required>
                                    <label for="confirmBooking">
                                        <i class="fas fa-check-circle"></i> I confirm my booking and agree to pay JOD<span id="confirmAmount">0</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!-- SUBMIT BUTTONS 1-->
                        <div class="form-buttons">
                            <button type="submit" class="btn submit-btn">
                                <i class="fas fa-check-circle"></i> Confirm & Pay Now
                            </button>
                            <a href="courses.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            
<?php elseif ($form_type == 'classes'): ?>
<!-- FORM 2: WEEKLY CLASSES -->
                <div class="simple-form">
                    <div class="form-title">
                        <h2><i class="fas fa-calendar-alt"></i> Book Weekly Class</h2>
                        <div class="form-subtitle">Booking for: 
                            <?php if($class_day && $class_time && $class_name): ?>
                                <span class="highlight-class"><?php echo htmlspecialchars($class_name); ?> on <?php echo htmlspecialchars($class_day); ?> at <?php echo htmlspecialchars($class_time); ?>:00</span>
                            <?php else: ?>
                                <span class="highlight-class">Select a class below</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <form method="POST" class="booking-form" id="bookingForm">
                        <input type="hidden" name="form_type" value="classes">
                        
<!-- INFORMATION 2-->
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Your Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required class="short-input">
                                </div>
                                
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required class="short-input">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone_number); ?>" required class="short-input">
                            </div>
                        </div>
                        
<!-- CLASS DETAILS -->
                        <div class="form-section">
                            <h3><i class="fas fa-calendar-check"></i> Class Details</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Class Day</label>
                                    <select name="class_day" required>
                                        <option value="">-- Select day --</option>
                                        <option value="Monday" <?php echo ($class_day == 'Monday') ? 'selected' : ''; ?>>Monday</option>
                                        <option value="Tuesday" <?php echo ($class_day == 'Tuesday') ? 'selected' : ''; ?>>Tuesday</option>
                                        <option value="Wednesday" <?php echo ($class_day == 'Wednesday') ? 'selected' : ''; ?>>Wednesday</option>
                                        <option value="Thursday" <?php echo ($class_day == 'Thursday') ? 'selected' : ''; ?>>Thursday</option>
                                        <option value="Friday" <?php echo ($class_day == 'Friday') ? 'selected' : ''; ?>>Friday</option>
                                        <option value="Saturday" <?php echo ($class_day == 'Saturday') ? 'selected' : ''; ?>>Saturday</option>
                                        <option value="Sunday" <?php echo ($class_day == 'Sunday') ? 'selected' : ''; ?>>Sunday</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Class Time</label>
                                    <select name="class_time" required>
                                        <option value="">-- Select time --</option>
                                        <option value="6" <?php echo ($class_time == '6') ? 'selected' : ''; ?>>06:00 AM</option>
                                        <option value="8" <?php echo ($class_time == '8') ? 'selected' : ''; ?>>08:00 AM</option>
                                        <option value="10" <?php echo ($class_time == '10') ? 'selected' : ''; ?>>10:00 AM</option>
                                        <option value="13" <?php echo ($class_time == '13') ? 'selected' : ''; ?>>01:00 PM</option>
                                        <option value="15" <?php echo ($class_time == '15') ? 'selected' : ''; ?>>03:00 PM</option>
                                        <option value="17" <?php echo ($class_time == '17') ? 'selected' : ''; ?>>05:00 PM</option>
                                        <option value="19" <?php echo ($class_time == '19') ? 'selected' : ''; ?>>07:00 PM</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Class Type</label>
                                <select name="class_name" required>
                                    <option value="">-- Select class --</option>
                                    <option value="Jiu-jitsu" <?php echo ($class_name == 'Jiu-jitsu') ? 'selected' : ''; ?>>Jiu-jitsu</option>
                                    <option value="Karate" <?php echo ($class_name == 'Karate') ? 'selected' : ''; ?>>Karate</option>
                                    <option value="Judo" <?php echo ($class_name == 'Judo') ? 'selected' : ''; ?>>Judo</option>
                                    <option value="Muay Thai" <?php echo ($class_name == 'Muay Thai') ? 'selected' : ''; ?>>Muay Thai</option>
                                    <option value="Private tuition" <?php echo ($class_name == 'Private tuition') ? 'selected' : ''; ?>>Private tuition</option>
                                    <option value="Open mat/personal practice" <?php echo ($class_name == 'Open mat/personal practice') ? 'selected' : ''; ?>>Open mat practice</option>
                                    <option value="Kids jiu-jitsu" <?php echo ($class_name == 'Kids jiu-jitsu') ? 'selected' : ''; ?>>Kids jiu-jitsu</option>
                                    <option value="Kids judo" <?php echo ($class_name == 'Kids judo') ? 'selected' : ''; ?>>Kids judo</option>
                                    <option value="Kids karate" <?php echo ($class_name == 'Kids karate') ? 'selected' : ''; ?>>Kids karate</option>
                                </select>
                            </div>
                        </div>
                        
<!-- BOOKING DATE 2-->
                        <div class="form-section">
                            <h3><i class="fas fa-calendar-day"></i> Booking Date</h3>
                            <div class="form-group">
                                <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
<!-- SPECIAL REQUIREMENTS 2 -->
                        <div class="form-section">
                            <h3><i class="fas fa-sticky-note"></i> Special Requirements</h3>
                            <div class="form-group">
                                <textarea name="special_requirements" rows="5" placeholder="Any special notes, injuries, or requirements for your class..."></textarea>
                            </div>
                        </div>

<!-- TOTAL 2 -->
                        <div class="price-summary">
                            <div class="total-price">
                                <span class="label">Total Amount:</span>
                                <span class="amount">JOD<span id="totalAmount">20</span></span>
                            </div>
                            <p class="price-note">*Standard class fee (1.5 hours)</p>
                        </div>
                        
<!-- PAYMENT 2 -->
                        <div class="form-section">
                            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                            <div class="payment-options">
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="cash" id="cash2" required>
                                    <label for="cash2">
                                        <div class="payment-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Cash</span>
                                            <span class="payment-desc">Pay in person</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="card" id="card2">
                                    <label for="card2">
                                        <div class="payment-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Credit Card</span>
                                            <span class="payment-desc">Visa/Mastercard</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="paypal" id="paypal2">
                                    <label for="paypal2">
                                        <div class="payment-icon">
                                            <i class="fab fa-paypal"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">PayPal</span>
                                            <span class="payment-desc">Online payment</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!-- CONFIRMATION 2-->
                        <div class="confirmation-section">
                            <div class="form-group">
                                <div class="confirmation-check">
                                    <input type="checkbox" id="confirmBooking" name="confirmation" required>
                                    <label for="confirmBooking">
                                        <i class="fas fa-check-circle"></i> I confirm my class booking and agree to pay JOD<span id="confirmAmount">20</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!-- SUBMIT BUTTONS 2-->
                        <div class="form-buttons">
                            <button type="submit" class="btn submit-btn">
                                <i class="fas fa-check-circle"></i> Confirm & Pay Now
                            </button>
                            <a href="courses.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            
<?php elseif ($form_type == 'memberships'): ?>
<!-- FORM 3: MEMBERSHIPS -->
                <div class="simple-form">
                    <div class="form-title">
                        <h2><i class="fas fa-crown"></i> Book Membership</h2>
                        <div class="form-subtitle">Choose your membership plan</div>
                    </div>
                    
                    <?php
                    // Get memberships from database
                    $memberships_query = "SELECT * FROM memberships";
                    $memberships_result = mysqli_query($conn, $memberships_query);
                    ?>
                    
                    <form method="POST" class="booking-form" id="bookingForm">
                        <input type="hidden" name="form_type" value="memberships">
                        
<!-- INFORMATION 3-->
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Your Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required class="short-input">
                                </div>
                                
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required class="short-input">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone_number); ?>" required class="short-input">
                            </div>
                        </div>
                        
 <!-- SELECT MEMBERSHIP 3-->
                        <div class="form-section">
                            <h3><i class="fas fa-id-card"></i> Select Membership Plan</h3>
                            <div class="membership-options">
                                <?php while($membership = mysqli_fetch_assoc($memberships_result)): ?>
                                    <div class="membership-option">
                                        <input type="radio" name="membership_id" 
                                               value="<?php echo $membership['membership_id']; ?>" 
                                               id="membership_<?php echo $membership['membership_id']; ?>" 
                                               required 
                                               data-price="<?php echo $membership['price']; ?>"
                                               onchange="calculateTotal()">
                                        <label for="membership_<?php echo $membership['membership_id']; ?>">
                                            <div class="membership-header">
                                                <h4><?php echo htmlspecialchars($membership['name']); ?></h4>
                                                <div class="membership-price">JOD<?php echo $membership['price']; ?>/month</div>
                                            </div>
                                            <p class="membership-details"><?php echo htmlspecialchars($membership['details']); ?></p>
                                        </label>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        
<!-- MEMBERSHIP DATE -->
                        <div class="form-section">
                            <h3><i class="fas fa-calendar"></i> Membership Start Date</h3>
                            <div class="form-group">
                                <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
<!-- TOTAL AMOUNT 3-->
                        <div class="price-summary">
                            <div class="total-price">
                                <span class="label">Monthly Amount:</span>
                                <span class="amount">JOD<span id="totalAmount">0</span></span>
                            </div>
                            <p class="price-note">*Billed monthly until cancelled</p>
                        </div>
                        
 <!-- PAYMENT 3-->
                        <div class="form-section">
                            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                            <div class="payment-options">
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="cash" id="cash3" required>
                                    <label for="cash3">
                                        <div class="payment-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Cash</span>
                                            <span class="payment-desc">Pay in person</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="card" id="card3">
                                    <label for="card3">
                                        <div class="payment-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">Credit Card</span>
                                            <span class="payment-desc">Visa/Mastercard</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" name="payment_method" value="paypal" id="paypal3">
                                    <label for="paypal3">
                                        <div class="payment-icon">
                                            <i class="fab fa-paypal"></i>
                                        </div>
                                        <div class="payment-label">
                                            <span class="payment-name">PayPal</span>
                                            <span class="payment-desc">Online payment</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!-- CONFIRMATION 3-->
                        <div class="confirmation-section">
                            <div class="form-group">
                                <div class="confirmation-check">
                                    <input type="checkbox" id="confirmBooking" name="confirmation" required>
                                    <label for="confirmBooking">
                                        <i class="fas fa-check-circle"></i> I confirm my membership and agree to pay JOD<span id="confirmAmount">0</span>/month
                                    </label>
                                </div>
                            </div>
                        </div>
                        
<!-- SUBMIT BUTTONS 3-->
                        <div class="form-buttons">
                            <button type="submit" class="btn submit-btn">
                                <i class="fas fa-check-circle"></i> Confirm Membership
                            </button>
                            <a href="../index/index.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
<!-- footer -->
    <?php include '../footer/footer.php'; ?>
    
    <script>
    // Calculate total price function
    function calculateTotal() {
        let total = 0;
        const formType = '<?php echo $form_type; ?>';
        
        if (formType === 'courses') {
            const courseSelect = document.getElementById('courseSelect');
            const selectedOption = courseSelect.options[courseSelect.selectedIndex];
            if (selectedOption.value !== '') {
                total = selectedOption.getAttribute('data-price');
            }
        } 
        else if (formType === 'classes') {
            total = 20;
        }
        else if (formType === 'memberships') {
            const membershipRadios = document.querySelectorAll('input[name="membership_id"]:checked');
            if (membershipRadios.length > 0) {
                total = membershipRadios[0].getAttribute('data-price');
            }
        }
        
        // Update total amount display
        document.getElementById('totalAmount').textContent = total;
        document.getElementById('confirmAmount').textContent = total;
    }
    
    // Initialize total on page load
    document.addEventListener('DOMContentLoaded', function() {
        calculateTotal();
        
        // For classes, always show JOD20
        if ('<?php echo $form_type; ?>' === 'classes') {
            document.getElementById('totalAmount').textContent = '20';
            document.getElementById('confirmAmount').textContent = '20';
        }
    });
    </script>
</body>
</html>