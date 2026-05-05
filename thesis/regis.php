<?php
		// Start Session
		session_start();

		// Load PHP files for Database connection
		$servername = "localhost:3306";
        $username = "phpuser";
        $password = "123456";
        $dbname = "email_taken";
        
        $conn = mysqli_connect($servername,$username,$password,$dbname);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

		require_once __DIR__ . '/PHPGangsta/GoogleAuthenticator.php';
		$pga = new PHPGangsta_GoogleAuthenticator();
		$secret = $pga->createSecret();

		$register_error_message = '';

		// check Register request
		if (!empty($_POST['regis'])) {
			 if ($_POST['email'] == "") {
				$register_error_message = 'Email field is required!';
            }else if ($_POST['password'] == "") {
				$register_error_message = 'Password field is required!';
			}else if ($_POST["customer"] == ""){
				$register_error_message = 'Name field is required!';
			}else {
				$result = mysqli_query(
                    $conn,
                    "INSERT INTO users " . 
                        "  (email, password, secret, customer) " .
                        " VALUES ('" . $_POST['email'] . "', '" . $_POST['password'] . "', '" . $secret . "', '" . $_POST['customer'] . "')");
                $_SESSION['email'] = $_POST['email'];
                header("location: auth.php");
			}
		}
		?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
    <link rel="stylesheet" 
href=https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css >
</head>
<body>

<div class="container">
       <div class="row">
        <div class="col-md-5 col-md-offset-3 well">
		<h4>Register</h4>
		 <?php
		  if ($register_error_message != "") {
			echo '<div class="alert alert-danger"><strong>Error: </strong> ' . 
			$register_error_message . '</div>';
		  }
		 ?>
		 <form action="" method="post">
		  <div class="form-group">
			<div class="form-group">
			 <label for="">Email</label>
			 <input type="email" name="email" class="form-control"/>
			</div>
			<div class="form-group">
			 <label for="">Password</label>
			 <input type="password" name="password" class="form-control"/>
			</div>
			<div class="form-group">
			 <label for="">Name</label>
			 <input type="customer" name="customer" class="form-control"/>
			</div>
			<div class="form-group">
			 <input type="submit" name="regis" class="btn btn-primary" value="Register"/>
			</div>
		</form>
        </div>
	   
	   </div>
</div>

</body>
</html>