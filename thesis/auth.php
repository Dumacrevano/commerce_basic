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
    $_SESSION['email'];
    $result = mysqli_query($conn, "SELECT secret FROM users WHERE email='" . $_SESSION['email'] . "'");
    $secret = '';
    if ($row = mysqli_fetch_assoc($result)) {
        $secret = $row['secret'];
    }

    $authenticator = new PHPGangsta_GoogleAuthenticator();
    $qr_code =  $authenticator->getQRCodeGoogleUrl($_SESSION['email'], $secret, 'OTP');
    
    if (isset($_POST['submit'])) {

        $code = $_POST['otp'];
    
        if ($code == "") {
            echo 'Please Scan QR code below!';
        }
        else
        {
            if($authenticator->verifyCode($secret, $code, 2))
            {
                // success
                $_SESSION['customer'] = $_POST['customer'];
                header("location: profile.php");
            }
            else
            {
                // fail
                echo 'Invalid Authentication Code!';
            }
        }
    }
    
    
    //$code = $authenticator->getCode($secret);

    // work out how to send over SMS

    //$authenticator->verifyCode($secret, $code);

    

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>User Login</title>
<link rel="stylesheet" 
href=https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css >
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<style>
    .page-style{
        margin: 20px;        
    }
</style>
</head>
<body>
<div class="page-style"><p>Please fill in your OTP phone</p></div>
<div class="page-style">
    <div class="form-group">
        <img src="<?php echo $qr_code; ?>">
    </div>
    <form action="" method="POST">
        <div class="form-group">
            <label for="email">OTP</label>
            <input class="form-control" name="otp" placeholder="Enter your OTP" required>
        </div>
        <button type="submit" name= "submit" class="btn btn-primary">Login</button>
    </form>
</div>
</body>
</html>