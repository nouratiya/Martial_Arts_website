<?php
include 'conn.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only check if user is logged in
if (!isset($_SESSION['htu_martial_arts'])) {
    header("Location: ../sign_log/Login.php");
    exit();
}

// data from database
$instructors_query = "SELECT * FROM instructors";
$instructors_result = mysqli_query($conn, $instructors_query);

$memberships_query = "SELECT * FROM memberships";
$memberships_result = mysqli_query($conn, $memberships_query);

$courses_query = "SELECT * FROM courses";
$courses_result = mysqli_query($conn, $courses_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTU Martial Arts - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
<!-- CSS -->
    <link rel="stylesheet" href="../CSS/index.css">
    <link rel="stylesheet" href="../nav/nav.css">
    <link rel="stylesheet" href="../footer/footer.css">
</head>
<body>
<!-- Include Navigation -->
    <?php include '../nav/nav.php'; ?>

<!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('../Asset/gym.png'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="hero-content">
                <h1>Transform Your Body & Mind</h1>
                <p class="tagline">Professional martial arts training for all levels in a state-of-the-art facility</p>
                
                <div class="hero-stats">
                    <div class="stat">
                        <span class="number">6+</span>
                        <span class="label">Martial Arts Styles</span>
                    </div>
                    <div class="stat">
                        <span class="number">50+</span>
                        <span class="label">Weekly Classes</span>
                    </div>
                    <div class="stat">
                        <span class="number">1000+</span>
                        <span class="label">Trained Students</span>
                    </div>
                </div>
                
                <div class="hero-buttons">
                    <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                        <a href="My_courses.php" class="btn-primary">View My Courses <i class="fas fa-arrow-right"></i></a>
                    <?php else: ?>
                        <a href="../sign_log/sign_up.php" class="btn-primary">Join Now <i class="fas fa-arrow-right"></i></a>
                        <a href="../sign_log/Login.php" class="btn-secondary">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<!-- Welcome Message -->
    <?php if(isset($_SESSION['htu_martial_arts'])): ?>
        <div class="welcome-message">
            <div class="container">
                <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['htu_martial_arts']); ?></strong>! Ready for today's training? 
                </p>
            </div>
        </div>
    <?php endif; ?>

    <main class="container">
<!-- About Section -->
        <section class="about-section">
            <h2><i class="fas fa-info-circle"></i> About Our Gym</h2>
            <div class="about-grid">
                <div class="about-card">
                    <i class="fas fa-mattress-pillow"></i>
                    <h3>Matted Area</h3>
                    <p>Large, professional-grade matted martial arts training area</p>
                </div>
                <div class="about-card">
                    <i class="fas fa-dumbbell"></i>
                    <h3>Fully Equipped Gym</h3>
                    <p>Modern fitness equipment for strength and conditioning</p>
                </div>
                <div class="about-card">
                    <i class="fas fa-hot-tub"></i>
                    <h3>Recovery Facilities</h3>
                    <p>Sauna, steam room, and shower facilities</p>
                </div>
                <div class="about-card">
                    <i class="fas fa-users"></i>
                    <h3>Expert Coaches</h3>
                    <p>Certified instructors with competition experience</p>
                </div>
            </div>
        </section>

<!-- Featured Martial Arts -->
        <section class="martial-arts-section">
            <h2><i class="fas fa-star"></i> Our Martial Arts</h2>
            <div class="martial-arts-grid">
                <div class="art-card jiu-jitsu;">
                    <h3>Brazilian Jiu-Jitsu</h3>
                    <p>Ground fighting and submission techniques</p>
                </div>
                <div class="art-card judo">
                    <h3>Judo</h3>
                    <p>Throws, takedowns, and grappling</p>
                </div>
                <div class="art-card karate">
                    <h3>Karate</h3>
                    <p>Striking techniques and forms (Kata)</p>
                </div>
                <div class="art-card muay-thai">
                    <h3>Muay Thai</h3>
                    <p>The art of eight limbs</p>
                </div>
            </div>
        </section>

<!-- Featured Instructors -->
        <section class="instructors-section">
            <h2><i class="fas fa-users"></i> Meet Our Coaches</h2>
            <div class="instructors-grid">
                <?php 
                // Reset the result pointer 
                mysqli_data_seek($instructors_result, 0);
                
                // Array to map instructor names to image files
                $instructor_images = [
                    'Ali Mohammed' => 'Ali.png',
                    'Sarah Saleh' => 'sarah.png', 
                    'Fares Qasem' => 'fares.png',
                    'Maen Mohanad' => 'maen.png',
                    'Reem Emad' => 'reem.png',
                    'Jana Qader' => 'jana.png',
                ];
                
                while($instructor = mysqli_fetch_assoc($instructors_result)): 
                    $image_file = isset($instructor_images[$instructor['name']]) ? $instructor_images[$instructor['name']] : null;
                    $image_path = $image_file ? "../Asset/$image_file" : null;
                ?>
                    <div class="instructor-card">
                        <div class="instructor-img">
                            <?php if($image_path && file_exists($image_path)): ?>
                                <img src="<?php echo $image_path; ?>" 
                                     alt="<?php echo htmlspecialchars($instructor['name']); ?>" 
                                     class="instructor-photo"
                                     onload="this.style.opacity='1'">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                        </div>
                        
                        <h3><?php echo htmlspecialchars($instructor['name']); ?></h3>
                        <p class="role"><?php echo htmlspecialchars($instructor['role']); ?></p>
                        
<!-- Full qualifications -->
                        <div class="qualifications-full">
                            <?php 
                            // Split qualifications display as list
                            $qualifications = explode(';', htmlspecialchars($instructor['qualifications']));
                            foreach($qualifications as $qualification):
                                $qualification = trim($qualification);
                                if(!empty($qualification)):
                            ?>
                                <div class="qualification-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><?php echo $qualification; ?></span>
                                </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

<!-- Membership -->
        <section class="membership-section">
            <h2><i class="fas fa-crown"></i> Membership Plans</h2>
            <div class="membership-grid">
                <?php 
                $counter = 0;
                while($membership = mysqli_fetch_assoc($memberships_result)): 
                    $counter++;
                    $popular = ($counter == 3) ? 'popular' : ''; 
                ?>
                    <div class="membership-card <?php echo $popular; ?>">
                        <?php if($popular): ?>
                            <div class="popular-badge">Most Popular</div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($membership['name']); ?></h3>
                        <div class="price">JOD<?php echo htmlspecialchars($membership['price']); ?><span>/month</span></div>
                        <p class="details"><?php echo htmlspecialchars($membership['details']); ?></p>
                        <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                            <a href="../index/my_book.php?form=memberships&plan=<?php echo urlencode($membership['name']); ?>" class="btn-primary">Select Plan</a>
                        <?php else: ?>
                            <a href="../sign_log/Login.php" class="btn-primary">Login to Select</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

<!-- Timetable -->
        <section class="timetable-preview">
            <h2><i class="fas fa-clock"></i> Today's Classes</h2>
            <div class="timetable-container">
                <?php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                $today = $days[date('N') - 1];
                
                $today_query = "SELECT * FROM timetable WHERE day='$today' ORDER BY time";
                $today_result = mysqli_query($conn, $today_query);
                ?>
                
                <div class="timetable-header">
                    <h3><?php echo $today; ?>'s Schedule</h3>
                </div>
                
                <div class="timetable-grid">
                    <?php while($class = mysqli_fetch_assoc($today_result)): ?>
                        <div class="class-item">
                            <span class="class-time"><?php echo htmlspecialchars($class['time']); ?>:00</span>
                            <span class="class-name"><?php echo htmlspecialchars($class['course_name']); ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                    <a href="courses.php" class="btn-secondary view-full">View Full Timetable</a>
                <?php else: ?>
                    <a href="../sign_log/Login.php" class="btn-secondary view-full">Login to View Timetable</a>
                <?php endif; ?>
            </div>
        </section>

    <!-- Call to Action -->
        <section class="cta-section">
            <h2>Ready to Start Your Martial Arts Journey?</h2>
            <p>Join our community today and transform your life</p>
            <div class="cta-buttons">
                <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                    <a href="courses.php" class="btn-primary btn-large">Check Timetable & Book a Class</a>
                <?php else: ?>
                    <a href="../sign_log/sign_up.php" class="btn-primary btn-large">Sign Up Now</a>
                    <a href="../sign_log/Login.php" class="btn-secondary btn-large">Login</a>
                <?php endif; ?>
            </div>
        </section>
    </main>

<!-- Footer -->
    <?php include '../footer/footer.php'; ?>

<!-- JavaScript -->
    <script src="../nav/nav.js"></script>
    <script src="../JavaScript/index.js"></script>
</body>
</html>