<?php
  require_once "./connection/database_connection.php";
if (isset($_POST["bt-login"])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Perform SQL query to check credentials
    $sql = "SELECT * FROM users WHERE email = '$email' AND Password = '$password'";
    $result = $con->query($sql);

    if ($result->num_rows == 1) {
        // If user found, set session variables and redirect
        $row = $result->fetch_assoc();

        session_unset();
        session_start();

        $_SESSION['id'] = $row['id'];
        $_SESSION['fullName'] = $row['FullName'];
        $_SESSION['email'] = $row['email'];
        
        header("Location: ./user/user_dashboard.php"); // Redirect to the dashboard
        exit();
    } else {
        $message = "Invalid username or password."; 
        echo "<script type='text/javascript'>alert('$message');window.location.href = 'user_login.php';</script>";
    }

    $con->close(); // Close the connection
}
?>
 
<!doctype html>
<html lang="en">
<head>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <title>Login</title>
</head>
<body class="login-background">
    <?php include('./common/header.php'); ?>
    <br><br><br><br><br><br><br>
    <div class="login-div mt-3 rounded">
        <h1 class="text-center text-black">Login</h1>
        <div class="login-padding">
            <div class="container-fluid text-center body-cont"> 
                <div class="container">
                    <form class="p-1" action="user_login.php" method="POST" autocomplete="off">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email" class="form-control" required><br><br>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" placeholder="Enter Password" class="form-control" required>
                        </div>
                        <div class="form-group text-center mb-3 mt-4">
                            <input type="submit" name="bt-login" class="button">
                            <div>
                                <li><a href="register.php">Create new account</a></li>
                            </div>
                        </div>
                    </form>
                    <?php
                    // Display error message if set
                    if (isset($message)) {
                        echo "<div class='alert alert-danger'>$message</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


 