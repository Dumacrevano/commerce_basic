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
    
    
    if(!empty($_POST['email']) && !empty($_POST['password']))
    //if(!empty($_POST['btnlogin'])) 
    {
        $email= $_POST['email'];
        $password = $_POST['password'];
        $result = mysqli_query($conn,"SELECT * FROM users where email='$email' and password='$password'");
        $count = mysqli_num_rows($result);
        if($count > 0){
            $_SESSION['email'] = $_POST['email'];
            header("location: verify.php");
        }else{
            echo "Check your email and password again";
        }
        
    }
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href=https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css >
</head>
<body>


	<div class="container">
	 <div class="row">
	  <div class="col-md-5 col-md-offset-3 well">
	   <h4>Login</h4>
		<form action="" method="post">
			<div class="form-group">
				<label for="">Email</label>
				<input type="email" name="email" class="form-control"/>
			</div>
			<div class="form-group">
				<label for="">Password</label>
				<input type="password" name="password" class="form-control"/>
			</div>
			<div class="form-group">
				<input type="submit" name="btnLogin" class="btn btn-primary" value="Login"/>
			</div>
            <div>
                <a href="regis.php">Register now!</a>
            </div>

		</form>
	   </div>
	  </div>
	</div>


</body>
</html>