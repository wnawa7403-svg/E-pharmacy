<?php
 
require_once "./connection/database_connection.php"; // Include your database connection

if (isset($_POST["login"])) { // Ensure you're checking for the right POST variable
    $email = $_POST["email"];
    $password = $_POST["password"]; // Use $_POST["password"]

    // Use prepared statements to avoid SQL injection
    $query = "SELECT * FROM Users WHERE email = ?";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        die('Prepare failed: ' . htmlspecialchars($con->error)); // Handle preparation failure
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $row['password'])) { // Check the hashed password
            $_SESSION['id'] = $row["email"]; // Store the user ID in session

            // Redirect based on user role
            if ($row["Role"] == "Admin") {
                header('Location: ../admin/admin-dashboard.php');
            } else if ($row["Role"] == "User") {
                header('Location: ../Users/user-dashboard.php');
            }
            exit(); // Always exit after a redirect
        } else {
            $message = "Invalid username or password."; // Invalid password
        }
    } else {
        $message = "Invalid username or password."; // User not found
    }

    $stmt->close(); // Close the statement
    $con->close(); // Close the database connection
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
    <div class="login-div mt-3 rounded">
        <h1 class="text-center text-black">Login</h1>
        <div class="login-padding">
            <div class="container-fluid text-center body-cont"> 
                <div class="container">
                    <form class="p-1" action="login.php" method="POST" autocomplete="off">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email" class="form-control" required><br><br>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" placeholder="Enter Password" class="form-control" required>
                        </div>
                        <div class="form-group text-center mb-3 mt-4">
                            <input type="submit" name="login" class="button"> <!-- Ensure this matches your check -->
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
