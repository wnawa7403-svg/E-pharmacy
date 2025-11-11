<<?php
session_start();  // Ensure session is started

// Check if the user is not logged in (i.e., session is not set)
if (!isset($_SESSION['id'])) {
    header("location: admin_login.php");  // Redirect to login page if not logged in
    exit();  // Ensure the script stops here
}
require_once "../connection/database_connection.php";
?>
	<?php 
	if (isset($_GET['product_id'])) {
		$product_id=$_GET['product_id'];
		$query1="delete from products where product_id='$product_id'";
		$run1=mysqli_query($con,$query1);
		if ($run1) {
			header('Location: admin_dashboard.php');
		}
		else{
			echo "Class not deleted. Frist of all delete record  from the child table then you can delete from here ";
			header('Refresh: 5; url=admin_dashboard.php');
		}
	}
	?>
  