<?php 
    session_start();
    $servername = "localhost:3306";
    $username = "phpuser";
    $password = "123456";
    $dbname = "email_taken";
    
    $conn = mysqli_connect($servername,$username,$password,$dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

?>

<html>
<head>
      <title>Welcome </title>
   </head>
   
   <body>
      <h1>Welcome <?php 
                            if (isset($_SESSION['customer'])) {
                                echo $POST['customer'];
                           
                            }
                        ?></h1> 
    </body>