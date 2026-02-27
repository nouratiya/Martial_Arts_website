<?php
include '../index/conn.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['htu_martial_arts'])) {
    header("Location: ../sign_log/Login.php");
    exit();
}
    
if($_SESSION['role'] != 'admin'){
    header("Location: ../index/index.php");
    exit(); 
}

$user_identifier = $_SESSION['htu_martial_arts'];

// Initialize messages
$message = '';
$error = '';

// Upload directory
$upload_dir = "../Asset/";

// Handle Add Instructor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_instructor'])) {
    $name = trim($_POST['instructor_name']);
    $role = trim($_POST['instructor_role']);
    $qualifications = trim($_POST['instructor_qualifications']);
    
    // Validate inputs
    if (empty($name) || empty($role) || empty($qualifications)) {
        $error = "All fields are required!";
    } else {
        // Clean inputs
        $name = mysqli_real_escape_string($conn, $name);
        $role = mysqli_real_escape_string($conn, $role);
        $qualifications = mysqli_real_escape_string($conn, $qualifications);
        
        // Handle photo upload
        $photo_filename = '';
        
        if (isset($_FILES['instructor_photo']) && $_FILES['instructor_photo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['instructor_photo']['name'];
            $file_tmp = $_FILES['instructor_photo']['tmp_name'];
            $file_size = $_FILES['instructor_photo']['size'];
            
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed) && $file_size <= 5000000) {
                $photo_filename = strtolower(str_replace(' ', '_', $name)) . '_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $photo_filename;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Photo uploaded successfully
                } else {
                    $error .= " Failed to upload photo.";
                }
            } else {
                $error .= " Invalid file type or size too large (max 5MB).";
            }
        }
        
        // Insert into database
        $query = "INSERT INTO instructors (name, role, qualifications, photo_filename) 
                  VALUES ('$name', '$role', '$qualifications', '$photo_filename')";
        
        if (mysqli_query($conn, $query)) {
            $message = "Instructor added successfully!" . (empty($photo_filename) ? "" : " Photo uploaded.");
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Update Instructor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_instructor'])) {
    $id = intval($_POST['instructor_id']);
    $name = trim($_POST['instructor_name']);
    $role = trim($_POST['instructor_role']);
    $qualifications = trim($_POST['instructor_qualifications']);
    
    // Validate inputs
    if (empty($name) || empty($role) || empty($qualifications)) {
        $error = "All fields are required!";
    } else {
        // Clean inputs
        $name = mysqli_real_escape_string($conn, $name);
        $role = mysqli_real_escape_string($conn, $role);
        $qualifications = mysqli_real_escape_string($conn, $qualifications);
        
        // Handle photo upload
        $photo_update = '';
        
        if (isset($_FILES['instructor_photo']) && $_FILES['instructor_photo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['instructor_photo']['name'];
            $file_tmp = $_FILES['instructor_photo']['tmp_name'];
            $file_size = $_FILES['instructor_photo']['size'];
            
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed) && $file_size <= 5000000) {
                // Delete old photo if exists
                $old_photo_query = "SELECT photo_filename FROM instructors WHERE instructor_id = $id";
                $old_photo_result = mysqli_query($conn, $old_photo_query);
                if ($old_row = mysqli_fetch_assoc($old_photo_result) && !empty($old_row['photo_filename'])) {
                    $old_photo_path = $upload_dir . $old_row['photo_filename'];
                    if (file_exists($old_photo_path)) {
                        unlink($old_photo_path);
                    }
                }
                
                $photo_filename = strtolower(str_replace(' ', '_', $name)) . '_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $photo_filename;
                
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $photo_update = ", photo_filename = '$photo_filename'";
                } else {
                    $error .= " Failed to upload photo.";
                }
            } else {
                $error .= " Invalid file type or size too large (max 5MB).";
            }
        }
        
        // Update in database
        $query = "UPDATE instructors SET 
                  name = '$name', 
                  role = '$role', 
                  qualifications = '$qualifications'
                  $photo_update
                  WHERE instructor_id = $id";
        
        if (mysqli_query($conn, $query)) {
            $message = "Instructor updated successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Handle Delete Instructor
if (isset($_GET['delete_instructor'])) {
    $id = intval($_GET['delete_instructor']);
    
    // Get photo filename first
    $photo_query = "SELECT photo_filename FROM instructors WHERE instructor_id = $id";
    $photo_result = mysqli_query($conn, $photo_query);
    if ($photo_row = mysqli_fetch_assoc($photo_result)) {
        // Delete photo file
        if (!empty($photo_row['photo_filename'])) {
            $photo_path = $upload_dir . $photo_row['photo_filename'];
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }
        }
    }
    
    // Delete from database
    $delete_query = "DELETE FROM instructors WHERE instructor_id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $message = "Instructor deleted successfully!";
    } else {
        $error = "Error deleting instructor: " . mysqli_error($conn);
    }
}

// Handle Add Course
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_course'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['course_name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['course_description']));
    $price = floatval($_POST['course_price']);
    $duration = mysqli_real_escape_string($conn, trim($_POST['course_duration']));
    
    $query = "INSERT INTO courses (name, description, price, duration) 
              VALUES ('$name', '$description', $price, '$duration')";
    
    if (mysqli_query($conn, $query)) {
        $message = "Course added successfully!";
    } else {
        $error = "Error adding course: " . mysqli_error($conn);
    }
}

// Handle Update Course
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_course'])) {
    $id = intval($_POST['course_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['course_name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['course_description']));
    $price = floatval($_POST['course_price']);
    $duration = mysqli_real_escape_string($conn, trim($_POST['course_duration']));
    
    $query = "UPDATE courses SET 
              name = '$name', 
              description = '$description', 
              price = $price, 
              duration = '$duration'
              WHERE course_id = $id";
    
    if (mysqli_query($conn, $query)) {
        $message = "Course updated successfully!";
    } else {
        $error = "Error updating course: " . mysqli_error($conn);
    }
}

// Handle Add Membership
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_membership'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['membership_name']));
    $details = mysqli_real_escape_string($conn, trim($_POST['membership_details']));
    $price = floatval($_POST['membership_price']);
    
    $query = "INSERT INTO memberships (name, details, price) 
              VALUES ('$name', '$details', $price)";
    
    if (mysqli_query($conn, $query)) {
        $message = "Membership added successfully!";
    } else {
        $error = "Error adding membership: " . mysqli_error($conn);
    }
}

// Handle Update Membership
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_membership'])) {
    $id = intval($_POST['membership_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['membership_name']));
    $details = mysqli_real_escape_string($conn, trim($_POST['membership_details']));
    $price = floatval($_POST['membership_price']);
    
    $query = "UPDATE memberships SET 
              name = '$name', 
              details = '$details', 
              price = $price
              WHERE membership_id = $id";
    
    if (mysqli_query($conn, $query)) {
        $message = "Membership updated successfully!";
    } else {
        $error = "Error updating membership: " . mysqli_error($conn);
    }
}

// Handle Delete Course
if (isset($_GET['delete_course'])) {
    $id = intval($_GET['delete_course']);
    $query = "DELETE FROM courses WHERE course_id = $id";
    if (mysqli_query($conn, $query)) {
        $message = "Course deleted successfully!";
    }
}

// Handle Delete Membership
if (isset($_GET['delete_membership'])) {
    $id = intval($_GET['delete_membership']);
    $query = "DELETE FROM memberships WHERE membership_id = $id";
    if (mysqli_query($conn, $query)) {
        $message = "Membership deleted successfully!";
    }
}

// Check if editing an item
$editing_instructor = null;
if (isset($_GET['edit_instructor'])) {
    $id = intval($_GET['edit_instructor']);
    $result = mysqli_query($conn, "SELECT * FROM instructors WHERE instructor_id = $id");
    if ($result && mysqli_num_rows($result) > 0) {
        $editing_instructor = mysqli_fetch_assoc($result);
    }
}

$editing_course = null;
if (isset($_GET['edit_course'])) {
    $id = intval($_GET['edit_course']);
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id = $id");
    if ($result && mysqli_num_rows($result) > 0) {
        $editing_course = mysqli_fetch_assoc($result);
    }
}

$editing_membership = null;
if (isset($_GET['edit_membership'])) {
    $id = intval($_GET['edit_membership']);
    $result = mysqli_query($conn, "SELECT * FROM memberships WHERE membership_id = $id");
    if ($result && mysqli_num_rows($result) > 0) {
        $editing_membership = mysqli_fetch_assoc($result);
    }
}

// Fetch data
$instructors = mysqli_query($conn, "SELECT * FROM instructors ORDER BY instructor_id");
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_id");
$memberships = mysqli_query($conn, "SELECT * FROM memberships ORDER BY membership_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - HTU Martial Arts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-user-shield"></i> Admin Panel</h1>
            <p>Welcome, <?php echo htmlspecialchars($user_identifier); ?> </p>
            <p><a href="../index/index.php" style="color: white; text-decoration: underline;">← Back to Website</a></p>
        </div>
        
        <?php if ($message): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="admin-sections">
            
            <!-- Manage Instructors -->
            <div class="admin-section">
                <h2><i class="fas fa-users"></i> Manage Instructors</h2>
                
                <div class="add-form">
                    <h3><?php echo $editing_instructor ? 'Update Instructor' : 'Add New Instructor'; ?></h3>
                    <form method="POST" enctype="multipart/form-data">
                        <?php if ($editing_instructor): ?>
                            <input type="hidden" name="instructor_id" value="<?php echo $editing_instructor['instructor_id']; ?>">
                        <?php endif; ?>
                        
                        <input type="text" name="instructor_name" 
                               placeholder="Instructor Name" 
                               value="<?php echo $editing_instructor ? htmlspecialchars($editing_instructor['name']) : ''; ?>" 
                               required>
                        <input type="text" name="instructor_role" 
                               placeholder="Role (e.g., Head Coach)" 
                               value="<?php echo $editing_instructor ? htmlspecialchars($editing_instructor['role']) : ''; ?>" 
                               required>
                        <textarea name="instructor_qualifications" 
                                  placeholder="Qualifications (e.g., 5th Dan Blackbelt; Certified Trainer)" 
                                  required rows="3"><?php echo $editing_instructor ? htmlspecialchars($editing_instructor['qualifications']) : ''; ?></textarea>
                        
                        <div class="form-group">
                            <label>Instructor Photo (Optional)</label>
                            <input type="file" name="instructor_photo" accept="image/*">
                            <small>Max 5MB - JPG, PNG, GIF</small>
                            <?php if ($editing_instructor && !empty($editing_instructor['photo_filename'])): ?>
                                <div style="margin-top: 5px;">
                                    <small>Current: <?php echo $editing_instructor['photo_filename']; ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($editing_instructor): ?>
                            <button type="submit" name="update_instructor" class="btn update-btn">
                                <i class="fas fa-save"></i> Update Instructor
                            </button>
                            <a href="admin.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php else: ?>
                            <button type="submit" name="add_instructor" class="btn add-btn">
                                <i class="fas fa-plus"></i> Add Instructor
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
                
                <div class="data-list">
                    <h3>Current Instructors</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Qualifications</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($instructors)): 
                                $photo = isset($row['photo_filename']) ? $row['photo_filename'] : '';
                            ?>
                            <tr>
                                <td><?php echo $row['instructor_id']; ?></td>
                                <td>
                                    <?php if (!empty($photo) && file_exists($upload_dir . $photo)): ?>
                                        <img src="<?php echo $upload_dir . $photo; ?>" 
                                             alt="<?php echo htmlspecialchars($row['name']); ?>"
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                    <?php else: ?>
                                        <i class="fas fa-user-circle" style="font-size: 2rem; color: #ccc;"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['role']); ?></td>
                                <td><?php echo htmlspecialchars($row['qualifications']); ?></td>
                                <td class="action-buttons">
                                    <a href="?edit_instructor=<?php echo $row['instructor_id']; ?>" 
                                       class="btn edit-btn">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?delete_instructor=<?php echo $row['instructor_id']; ?>" 
                                       class="btn delete-btn"
                                       onclick="return confirm('Delete <?php echo addslashes($row['name']); ?>?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Manage Courses -->
            <div class="admin-section">
                <h2><i class="fas fa-dumbbell"></i> Manage Courses</h2>
                
                <div class="add-form">
                    <h3><?php echo $editing_course ? 'Update Course' : 'Add New Course'; ?></h3>
                    <form method="POST">
                        <?php if ($editing_course): ?>
                            <input type="hidden" name="course_id" value="<?php echo $editing_course['course_id']; ?>">
                        <?php endif; ?>
                        
                        <input type="text" name="course_name" 
                               placeholder="Course Name" 
                               value="<?php echo $editing_course ? htmlspecialchars($editing_course['name']) : ''; ?>" 
                               required>
                        <textarea name="course_description" 
                                  placeholder="Description" 
                                  required rows="3"><?php echo $editing_course ? htmlspecialchars($editing_course['description']) : ''; ?></textarea>
                        <input type="number" step="0.01" name="course_price" 
                               placeholder="Price (JOD)" 
                               value="<?php echo $editing_course ? $editing_course['price'] : ''; ?>" 
                               required>
                        <input type="text" name="course_duration" 
                               placeholder="Duration" 
                               value="<?php echo $editing_course ? htmlspecialchars($editing_course['duration']) : ''; ?>" 
                               required>
                        
                        <?php if ($editing_course): ?>
                            <button type="submit" name="update_course" class="btn update-btn">
                                <i class="fas fa-save"></i> Update Course
                            </button>
                            <a href="admin.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php else: ?>
                            <button type="submit" name="add_course" class="btn add-btn">
                                <i class="fas fa-plus"></i> Add Course
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
                
                <div class="data-list">
                    <h3>Current Courses</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php mysqli_data_seek($courses, 0); while($row = mysqli_fetch_assoc($courses)): ?>
                            <tr>
                                <td><?php echo $row['course_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td>JOD<?php echo $row['price']; ?></td>
                                <td><?php echo htmlspecialchars($row['duration']); ?></td>
                                <td class="action-buttons">
                                    <a href="?edit_course=<?php echo $row['course_id']; ?>" 
                                       class="btn edit-btn">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?delete_course=<?php echo $row['course_id']; ?>" 
                                       class="btn delete-btn"
                                       onclick="return confirm('Delete this course?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Manage Memberships -->
            <div class="admin-section">
                <h2><i class="fas fa-id-card"></i> Manage Memberships</h2>
                
                <div class="add-form">
                    <h3><?php echo $editing_membership ? 'Update Membership' : 'Add New Membership'; ?></h3>
                    <form method="POST">
                        <?php if ($editing_membership): ?>
                            <input type="hidden" name="membership_id" value="<?php echo $editing_membership['membership_id']; ?>">
                        <?php endif; ?>
                        
                        <input type="text" name="membership_name" 
                               placeholder="Membership Name" 
                               value="<?php echo $editing_membership ? htmlspecialchars($editing_membership['name']) : ''; ?>" 
                               required>
                        <textarea name="membership_details" 
                                  placeholder="Details" 
                                  required rows="3"><?php echo $editing_membership ? htmlspecialchars($editing_membership['details']) : ''; ?></textarea>
                        <input type="number" step="0.01" name="membership_price" 
                               placeholder="Price (JOD/month)" 
                               value="<?php echo $editing_membership ? $editing_membership['price'] : ''; ?>" 
                               required>
                        
                        <?php if ($editing_membership): ?>
                            <button type="submit" name="update_membership" class="btn update-btn">
                                <i class="fas fa-save"></i> Update Membership
                            </button>
                            <a href="admin.php" class="btn cancel-btn">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php else: ?>
                            <button type="submit" name="add_membership" class="btn add-btn">
                                <i class="fas fa-plus"></i> Add Membership
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
                
                <div class="data-list">
                    <h3>Current Memberships</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Details</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php mysqli_data_seek($memberships, 0); while($row = mysqli_fetch_assoc($memberships)): ?>
                            <tr>
                                <td><?php echo $row['membership_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['details']); ?></td>
                                <td>JOD<?php echo $row['price']; ?>/month</td>
                                <td class="action-buttons">
                                    <a href="?edit_membership=<?php echo $row['membership_id']; ?>" 
                                       class="btn edit-btn">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?delete_membership=<?php echo $row['membership_id']; ?>" 
                                       class="btn delete-btn"
                                       onclick="return confirm('Delete this membership?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>