<?php
session_start();
require_once "../connection/database_connection.php"; // Assuming the database connection is already established
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = floatval($_POST['price']);

    // Handle file upload
    $targetDirectory = "uploads/"; // Directory to store uploaded images
    $fileName = basename($_FILES['image_path']['name']); // Only the filename
    $targetFile = $targetDirectory . $fileName; // Full path for uploading
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a valid image
    $check = getimagesize($_FILES['image_path']['tmp_name']);
    if ($check === false) {
        $uploadOk = 0;
        $error_message = 'File is not an image.';
    }

    // Check file size (optional)
    if ($_FILES['image_path']['size'] > 500000) {
        $uploadOk = 0;
        $error_message = 'Sorry, your file is too large.';
    }

    // Allow certain file formats
    $allowedExtensions = array("jpg", "jpeg", "png", "gif");
    if (!in_array($imageFileType, $allowedExtensions)) {
        $uploadOk = 0;
        $error_message = 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.';
    }

    if ($uploadOk === 0) {
        // Output the error message
        echo "<script>alert('$error_message');</script>";
    } else {
        // If everything is ok, try to upload file
        if (move_uploaded_file($_FILES['image_path']['tmp_name'], $targetFile)) {
            // File uploaded successfully, insert only the filename into the database
            $imagePath = mysqli_real_escape_string($con, $fileName);

            $sql = "INSERT INTO products (name, price, image_path) VALUES ('$name', $price, '$imagePath')";
            $result = mysqli_query($con, $sql);

            if ($result) {
                echo "<script>alert('Product added successfully!'); window.location.href = '../admin/admin_dashboard.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error in insertion: " . mysqli_error($con) . "');</script>";
            }
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
        }
    }
}

?>

 