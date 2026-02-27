<?php
include '../index/conn.php';


if (isset($_POST ['add']))

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    </head>
    <body>
<form action="" method="post">
 
        <label for="name">Name and job</label>
<input type="text" name="name" id="name" required>
 
        <br><br>
 
          <label for="Details">Details</label>
<input type="text" id="Details" name="Details" required>
<br><br>
 
      <label for="Price">Price</label>
<input type="number" id="Price" name="Price" required>
<br><br>
 
<button type="submit" name = "add">Add</button>
</form>
</body>
</html>