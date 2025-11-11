<?php
session_start();
error_reporting(E_ALL);

// Connect to database
require_once('../connection/database_connection.php');

// Cart functionality
if (isset($_GET['action']) && $_GET['action'] == "add") {
    $product_id = intval($_GET['product_id']);
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $sql_p = "SELECT * FROM products WHERE product_id={$product_id}";
        $query_p = mysqli_query($con, $sql_p);
        if (mysqli_num_rows($query_p) != 0) {
            $row_p = mysqli_fetch_array($query_p);
            $_SESSION['cart'][$row_p['product_id']] = array("quantity" => 1, "price" => $row_p['Price']);
            header('location:cart.php');
            exit();
        } else {
            $message = "Product ID is invalid";
        }
    }
}

// Product Review Submission
if (isset($_POST['submit'])) {
    // Sanitize form inputs to prevent SQL injection
    $qty = intval($_POST['quality']);
    $price = intval($_POST['price']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $summary = mysqli_real_escape_string($con, $_POST['summary']);
    $review = mysqli_real_escape_string($con, $_POST['review']);
    $pid = intval($_POST['pid']);  // Ensure we're inserting the correct product ID

    // Insert data into review table
    $query = "INSERT INTO review (product_id, quality, price, name, summary, review) 
              VALUES ('$pid', '$qty', '$price', '$name', '$summary', '$review')";

    if (mysqli_query($con, $query)) {
        
        echo "<script>alert('Review submitted successfully!'); window.location.href = '../admin/cart.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/green.css">
    <link rel="stylesheet" href="../assets/css/owl.carousel.css">
    <link rel="stylesheet" href="../assets/css/owl.transitions.css">
    <link href="../assets/css/lightbox.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
    <link rel="stylesheet" href="../assets/css/rateit.css">
    <link rel="stylesheet" href="../assets/css/bootstrap-select.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <style>/* (Your custom styles here) *//* Reset some default styling */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Basic body styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
}

/* Container for the product details */
.product-details {
    width: 80%;
    margin: 40px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

/* Image styling */
.product-details img {
    max-width: 250px;
    max-height: 350px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
}

/* Title and Price */
.product-details h2 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 10px;
}

.product-details p {
    font-size: 20px;
    color: #27ae60;
    margin-bottom: 20px;
}

/* Form styling for cart and review */
form {
    width: 48%;
    margin-top: 20px;
}

h5 {
    font-size: 18px;
    margin-bottom: 10px;
}

/* Quantity input styling */
input[type="number"] {
    width: 60px;
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 20px;
}

/* Submit buttons */
input[type="submit"], button[name="submit"] {
    background-color: #27ae60;
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover, button[name="submit"]:hover {
    background-color: #2ecc71;
}

/* Review form section */
.product-add-review {
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    margin-top: 20px;
}

.product-add-review h4.title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 20px;
}

/* Review Table */
.review-table table {
    width: 100%;
    border-collapse: collapse;
}

.review-table th, .review-table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ccc;
}

.review-table td input {
    margin: 0;
}

/* Form for review details */
.review-form .form-group {
    margin-bottom: 15px;
}

.review-form label {
    font-size: 16px;
    font-weight: bold;
}

.review-form .form-control {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.review-form textarea {
    height: 150px;
    resize: vertical;
}

/* Review star radio buttons */
input[type="radio"] {
    margin-right: 5px;
}

/* Responsiveness */
@media (max-width: 768px) {
    .product-details {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .product-details img {
        margin-bottom: 20px;
    }

    form {
        width: 100%;
    }

    .review-form .form-group {
        width: 100%;
    }

    .review-table table {
        font-size: 14px;
    }
}

/* Button and links */
.btn-upper {
    text-transform: uppercase;
}

.action {
    margin-top: 20px;
    text-align: right;
}

.action .btn {
    background-color: #27ae60;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.action .btn:hover {
    background-color: #2ecc71;
}
/* Review star radio buttons */
input[type="radio"] {
    margin-right: 10px;
    transform: scale(0.8); /* Scale down the radio buttons */
    width: 6px;  /* Set a smaller width */
    height: 8px; /* Set a smaller height */
}

/* Optional: Ensure that the label is aligned properly with the smaller radio buttons */
.review-table td {
    vertical-align: middle;
}

</style>
    
</head>
<body>
<section class="right-section">
<div class="top-bar animate-dropdown">
    <div class="container">
        <div class="header-top-inner">
            <div class="cnt-account">
                <ul class="list-unstyled">

              

                    <li><a href="../user/user_dashboard.php"><i class="icon fa fa-user"></i>Home</a></li>
                    <li><a href="../admin/cart.php"><i class="icon fa fa-heart"></i>View Cart</a></li>
                    <li><a href="../admin/confirmation.php"><i class="fa fa-user-circle  "></i>Orders</a></li>
                    <li><a href="order_item.php"><i class="icon fa fa-notification-circle"></i>notifications</a></li>
                    <li><a href="order_item.php"><i class="icon fa fa-notification-circle"></i>inprocess</a></li>
                    <li><a href="order_item.php"><i class="icon fa fa-notification-circle"></i>history</a></li>
                     
                </ul>
            </div>

            <div class="cnt-block">
                <ul class="list-unstyled list-inline">
                    <li class="dropdown dropdown-small">
                      
                    </li>
                </ul>
            </div>
            
            <div class="clearfix"></div>
        </div><!-- /.header-top-inner -->
    </div><!-- /.container -->
</div><!-- /.header-top -->
<?php
// Ensure product ID is passed correctly
$pid = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
if ($pid == 0) {
    echo "Product ID is missing or invalid.";
    exit;
}

$ret = mysqli_query($con, "SELECT 
    products.name AS name,
    products.price AS price,
    products.image_path AS image_path,
    products.product_id AS product_id
FROM products 
WHERE products.product_id = '$pid'");

if (!$ret) {
    die("Query Failed: " . mysqli_error($con));
}

if (mysqli_num_rows($ret) == 0) {
    echo "No product found with the given ID.";
    exit;
}

while ($rw = mysqli_fetch_array($ret)) {
    $imagePath = '/Pharmacy/Admin/uploads/' . $rw['image_path'];
?>
    <div class="product-details">
        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlentities($rw['name']); ?>" style="max-width: 200px; max-height: 300px;">
        <h2><?php echo htmlentities($rw['name']); ?></h2>
        <p>Price: K<?php echo number_format($rw['price'], 2); ?></p>

        <!-- Add to Cart Form -->
        <form method="post" action="../admin/addToCart.php">
            <input type="hidden" name="prid" value="<?php echo htmlspecialchars($rw['product_id']); ?>">
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($rw['name']); ?>">
            <input type="hidden" name="price" value="<?php echo htmlspecialchars($rw['price']); ?>">
            <input type="hidden" name="image_path" value="<?php echo htmlspecialchars($rw['image_path']); ?>">

            <h5>QTY</h5>
            <input type="number" product_id="QTY" name="QTY" value="1" min="1">
            <br><br>
            <input type="submit" value="Add to Cart">
        </form>

        <!-- Review Form -->
        <form role="form" class="cnt-form" name="review" method="post">
            <input type="hidden" name="pid" value="<?php echo htmlspecialchars($rw['product_id']); ?>">
            <div class="product-add-review">
                <h4 class="title">Write your own review</h4>
                <div class="review-table">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="cell-label">
                                    <th>&nbsp;</th>
                                    <th>1 star</th>
                                    <th>2 stars</th>
                                    <th>3 stars</th>
                                    <th>4 stars</th>
                                    <th>5 stars</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="cell-label">Quality</td>
                                    <td><input type="radio" name="quality" class="radio" value="1"></td>
                                    <td><input type="radio" name="quality" class="radio" value="2"></td>
                                    <td><input type="radio" name="quality" class="radio" value="3"></td>
                                    <td><input type="radio" name="quality" class="radio" value="4"></td>
                                    <td><input type="radio" name="quality" class="radio" value="5"></td>
                                </tr>
                                <tr>
                                    <td class="cell-label">Price</td>
                                    <td><input type="radio" name="price" class="radio" value="1"></td>
                                    <td><input type="radio" name="price" class="radio" value="2"></td>
                                    <td><input type="radio" name="price" class="radio" value="3"></td>
                                    <td><input type="radio" name="price" class="radio" value="4"></td>
                                    <td><input type="radio" name="price" class="radio" value="5"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="review-form">
                    <div class="form-container">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="exampleInputName">Your Name <span class="astk">*</span></label>
                                    <input type="text" class="form-control txt" product_id="exampleInputName" name="name" required="required">
                                </div><!-- /.form-group -->
                                <div class="form-group">
                                    <label for="exampleInputSummary">Summary <span class="astk">*</span></label>
                                    <input type="text" class="form-control txt" product_id="exampleInputSummary" name="summary" required="required">
                                </div><!-- /.form-group -->
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputReview">Review <span class="astk">*</span></label>
                                    <textarea class="form-control txt txt-review" product_id="exampleInputReview" rows="4" name="review" required="required"></textarea>
                                </div><!-- /.form-group -->
                            </div>
                        </div><!-- /.row -->

                        <div class="action text-right">
                            <button name="submit" class="btn btn-primary btn-upper">SUBMIT REVIEW</button>
                        </div><!-- /.action -->
                    </div>
                </div>
            </div>
        </form>
    </div>

<?php } ?>

</body>
</html>
