<?php
session_start();
session_unset();
session_destroy();

if (session_status() === PHP_SESSION_NONE) {
    echo "Session destroyed successfully";
} else {
    echo "Error destroying session";
}
    
header("Location: /final/index/index.php");
exit();
?>