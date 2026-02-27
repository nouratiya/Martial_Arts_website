<?php

    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "htu_martial_arts";
    $port = 3307;  
   
    $conn = mysqli_connect($host, $username, $password, $database, $port);  
    
    if (!$conn) {
        echo("Connection failed".mysqli_connect_error());
    }

?>