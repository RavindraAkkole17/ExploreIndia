<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'users_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$error = ''; // Initialize error message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check if the email exists in the database
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Start a session and redirect to index.html
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password! Please try again.";
        }
    } else {
        $error = "No user found with this email!";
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
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
        <style>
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
                <h2 class="text-center">Login</h2>
                <p class="text-center">Welcome back! Please login to your account.</p>
                <hr>
                <!-- Show error message if it exists -->
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required="required">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required="required">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Login</button>
                </div>
                <p class="small text-center">Don't have an account? <a href="signup.php">Sign Up</a></p>
            </form>
        </div>
    </body>
</html>
