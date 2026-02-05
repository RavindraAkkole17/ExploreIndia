<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'users_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for error messages
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into the database
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            // Redirect to login.php
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
        <title>Sign Up</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
        <style type="text/css">
            body {
                color: #fff;
                background-image : url("h1.jpg");
                background-size : cover;
                font-family: 'Roboto', sans-serif;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;

            }
            .form-control {
                min-height: 50px;
                border-color: #e1e4e5;
            }
            .form-control, .btn {        
                border-radius: 3px;
            }    
            .signup-form {
                width: 450px;
                margin: 0 auto;
                padding: 30px 0;
                margin-top: 100px;
            }   
            .signup-form form {
                color: #9ba5a8;
                border-radius: 10px;
                margin-bottom: 15px;
                background: #fff;
                box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
                background :transparent;
                backdrop-filter : blur(20px);
                border : 2px solid white;
                padding: 30px;
            }
            .signup-form h2 {
                color: #333;
                font-weight: bold;   
            }
            .signup-form .form-group {
                margin-bottom: 20px;
            }
            .signup-form .btn {        
                font-size: 16px;
                font-weight: bold;
                background: #5fcaba;
                border: none;
                min-width: 140px;
            }
            .signup-form .btn:hover, .signup-form .btn:focus {
                background: #3fc0ad;
            }
            .signup-form a {
                color: #fff;
                text-decoration: underline;
            }
            .signup-form form a {
                color: #5fcaba;
                text-decoration: none;
            }   
            .signup-form form a:hover {
                text-decoration: underline;
            }
            p{
                color : white;
            }
        </style>
    </head>
    <body>
        <div class="signup-form">
            <form action="" method="post">
                <h2>Sign Up</h2>
                <p>It's free and only takes a minute.</p>
                <hr>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="form-group">
                    <input type="text" class="form-control" name="username" placeholder="Username" required="required">
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required="required">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required="required">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required="required">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Sign Up</button>
                </div>
                <p class="small text-center">By clicking the Sign Up button, you agree to our <br><a href="#">Terms &amp; Conditions</a>, and <a href="#">Privacy Policy</a>.</p>
            </form>
            <div class="text-center">Already have an account? <a href="login.php">Login here</a></div>
        </div>
    </body>
</html>
