<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'conn.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses & Membership - HTU Martial Arts</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="../CSS/couses.css">
    <link rel="stylesheet" href="../nav/nav.css">
    <link rel="stylesheet" href="../footer/footer.css">
</head>
<body>
    <!-- Navigation -->
    <?php include '../nav/nav.php'; ?>

    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="container text-center text-white py-5">
            <h1 class="display-4 fw-bold mb-3">Training Programs</h1>
            <p class="lead mb-4">Choose from our professional martial arts courses, classes, and membership plans</p>
            <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                <a href="My_courses.php" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-calendar-check me-2"></i>View My Bookings
                </a>
            <?php endif; ?>
        </div>
    </section>

    <main class="container py-5">
        <!-- Martial Arts Courses -->
        <section class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="section-title">
                    <i class="fas fa-dumbbell me-3"></i>Specialty Courses
                </h2>
            </div>
            
            <div class="row g-4">
                <?php
                // Get all courses from database
                $courses_query = "SELECT * FROM courses ORDER BY course_id";
                $courses_result = mysqli_query($conn, $courses_query);
                
                if(mysqli_num_rows($courses_result) > 0):
                    while($course = mysqli_fetch_assoc($courses_result)):
                        // Determine icon
                        $course_icon = 'fa-dumbbell'; 
                        $course_color = 'primary'; 
                        $course_name_lower = strtolower($course['name']);
                        
                        if(stripos($course_name_lower, 'self') !== false || stripos($course_name_lower, 'defense') !== false || stripos($course_name_lower, 'defence') !== false) {
                            $course_icon = 'fa-shield-alt';
                            $course_color = 'primary';
                        } elseif(stripos($course_name_lower, 'fitness') !== false || stripos($course_name_lower, 'room') !== false) {
                            $course_icon = 'fa-dumbbell';
                            $course_color = 'success';
                        } elseif(stripos($course_name_lower, 'personal') !== false || stripos($course_name_lower, 'training') !== false) {
                            $course_icon = 'fa-running';
                            $course_color = 'warning';
                        } elseif(stripos($course_name_lower, 'karate') !== false) {
                            $course_icon = 'fa-user-ninja';
                            $course_color = 'danger';
                        } elseif(stripos($course_name_lower, 'jiu') !== false) {
                            $course_icon = 'fa-user-graduate';
                            $course_color = 'info';
                        }
                ?>
                <div class="col-md-4">
                    <div class="card course-card h-100 border-0 shadow-lg">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="course-icon me-3">
                                    <i class="fas <?php echo $course_icon; ?> fa-2x text-<?php echo $course_color; ?>"></i>
                                </div>
                                <h3 class="card-title h5 mb-0"><?php echo htmlspecialchars($course['name']); ?></h3>
                            </div>
                            <p class="card-text text-muted mb-4">
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-info text-dark fs-6"><?php echo htmlspecialchars($course['duration']); ?></span>
                                </div>
                                <h4 class="price mb-0">JOD<?php echo $course['price']; ?></h4>
                            </div>
                            <div class="mt-4">
                                <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                                    <a href="my_book.php?form=courses&course_id=<?php echo $course['course_id']; ?>" class="btn btn-primary w-100">
                                        <i class="fas fa-bookmark me-2"></i>Book This Course
                                    </a>
                                <?php else: ?>
                                    <a href="../sign_log/Login.php" class="btn btn-primary w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else: 
                ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No courses available at the moment. Please check back later.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Weekly Timetable -->
        <section class="mb-5">
            <h2 class="section-title mb-4">
                <i class="fas fa-calendar-alt me-3"></i>Weekly Class Schedule
            </h2>
            
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <!-- day selection tabs -->
                    <ul class="nav nav-tabs mb-4" id="dayTabs" role="tablist">
                        <?php
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        $today = date('l');
                        foreach($days as $day):
                        ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo ($day == $today) ? 'active' : ''; ?>" 
                                        id="<?php echo strtolower($day); ?>-tab" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#<?php echo strtolower($day); ?>" 
                                        type="button">
                                    <?php echo $day; ?>
                                    <?php if($day == $today): ?>
                                        <span class="badge bg-danger ms-1">Today</span>
                                    <?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Timetable content -->
                    <div class="tab-content" id="dayContent">
                        <?php foreach($days as $day): ?>
                            <div class="tab-pane fade <?php echo ($day == $today) ? 'show active' : ''; ?>" 
                                 id="<?php echo strtolower($day); ?>">
                                <h4 class="mb-3"><?php echo $day; ?> Classes</h4>
                                
                                <?php
                                // Get classes for this day from database
                                $query = "SELECT * FROM timetable WHERE day='$day' ORDER BY time";
                                $result = mysqli_query($conn, $query);
                                
                                if(mysqli_num_rows($result) > 0):
                                ?>
                                    <div class="row g-3">
                                        <?php while($class = mysqli_fetch_assoc($result)): ?>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="class-card card border-0 shadow-sm h-100">
                                                    <div class="card-body">
                                                        <h5 class="card-title">
                                                            <?php echo htmlspecialchars($class['course_name']); ?>
                                                        </h5>
                                                        <p class="text-muted mb-3">
                                                            <i class="fas fa-clock me-1"></i>
                                                            <?php echo $class['time']; ?>:00 - <?php echo $class['time'] + 1.5; ?>:00
                                                        </p>
                                                        <?php if(isset($_SESSION['htu_martial_arts'])): ?>
                                                            <a href="my_book.php?form=classes&day=<?php echo $day; ?>&time=<?php echo $class['time']; ?>&class=<?php echo urlencode($class['course_name']); ?>" 
                                                               class="btn btn-outline-primary w-100">
                                                                <i class="fas fa-calendar-plus me-1"></i>Book This Class
                                                            </a>
                                                        <?php else: ?>
                                                            <a href="../sign_log/Login.php" class="btn btn-outline-primary w-100">
                                                                <i class="fas fa-sign-in-alt me-1"></i>Login to Book
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No classes scheduled for <?php echo $day; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <?php include '../footer/footer.php'; ?>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    </main>
</body>
</html>