<?php
session_start();
require_once "../connection/database_connection.php";
if(isset($_SESSION['username'])){
header("location: ../login/login.php");
exit();
}
if(isset($_POST['submit'])){
$invoice_no=$_POST['invoice_no'];
$cname=$_POST['customer_name'];
$ptype=$_POST['payment_type'];
$total=$_POST['total_ammount'];



$sql= ("INSERT INTO payment_details(invoice_no,customer_name,payment_type,total_ammount)
VALUES('$invoice_no','$cname','$ptype','$total')");
if($sql>0) {header("location:../payment/payment.php");
}else{
$message1="<font color=red>Registration Failed, Try again</font>";
}
	}
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $user;?> -Pharmacy Management System</title>
 
<script src="js/function.js" type="text/javascript"></script>
<style>
    .styled-table {
    border-collapse: collapse;
    margin:  0 auto !important;
    font-size: 0.9em;
    font-family: sans-serif;
    min-width: 400px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
	width: 80%;

}
.styled-table thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: left;
}
.styled-table th,
.styled-table td {
    padding: 12px 15px;
}
.styled-table tbody tr {
    border-bottom: 1px solid #dddddd;
}

.styled-table tbody tr:nth-of-type(even) {
    background-color: #f3f3f3;
}

.styled-table tbody tr:last-of-type {
    border-bottom: 2px solid #009879;
}
.styled-table tbody tr.active-row {
    font-weight: bold;
    color: #009879;
}
.delete-button {
    display: inline-block;
    padding: 8px 12px;
    text-decoration: none;
    background-color: #ff0000; /* Change this to your preferred button color */
    color: #ffffff; /* Button text color */
    border-radius: 4px;
    border: 1px solid #ff0000; /* Matching border color for consistency */
}

.delete-button:hover {
    background-color: #cc0000; /* Change this to a different color on hover if needed */
}
.styled-table tr:hover {
    background-color: #e1e1e1; /* Change to a lighter color on hover */
}
.edit-button {
    display: inline-block;
    padding: 8px 12px;
    text-decoration: none;
    background-color: grey; /* Change this to your preferred button color */
    color: #ffffff; /* Button text color */
    border-radius: 4px;
    border: 1px solid #ff0000; /* Matching border color for consistency */
}


</style>
</head>
<body>
	<?php include('../common/inside-header.php') ?>
 
    <h4>Manage Payments</h4> 
    
            <div class="container">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>payment_id</th>
                            <th>invoice_no</th>
                            <th>customer_name</th>
                            <th>payment_type</th>
                            <th>total_ammount</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require_once('../connection/database_connection.php');
        
                        $query = "SELECT * FROM payment_details";
                        $result = mysqli_query($con, $query);
                        if (!$result) {
                            die("Error in query: " . mysqli_error($con));
                        }
        
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo isset($row['payment_id']) ? ucwords($row['payment_id']) : ''; ?></td>
                                <td class="text-center"><?php echo isset($row['invoice_no']) ? ucwords($row['invoice_no']) : ''; ?></td>
                                <td class="text-center"><?php echo isset($row['customer_name']) ? ucwords($row['customer_name']) : ''; ?></td>
                                <td class="text-center"><?php echo isset($row['payment_type']) ? ucwords($row['payment_type']) : ''; ?></td>
                                <td class="text-center"><?php echo isset($row['total_ammount']) ? ucwords($row['total_ammount']) : ''; ?></td>
                                <td><a class="delete-button" href="delete_payment.php?payment_id=<?php echo $row['payment_id']; ?>">Delete</a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
        
               
        </div>  
        <div id="content_2" class="content">  
         <!--Add Drug-->
		
			<form name="myform" onsubmit="return validateForm(this);" action="payment.php" method="post" >
			<table width="420" height="106" border="0" >	
				<tr><td align="center"><input name="invoice_no" type="text" style="width:170px" placeholder="Invoice No" required="required" id="invoice_no" /></td></tr>
				<tr><td align="center"><input name="customer_name" type="text" style="width:170px" placeholder="Customer Name" required="required" id="customer_name"/></td></tr>
				<tr><td align="center"><input name="payment_type" type="text" style="width:170px" placeholder="Payment Type" required="required" id="payment_type" /></td></tr>
				<tr><td align="center"><input name="total_ammount" type="text" style="width:170px" placeholder="Total" required="required" id="total_ammount" /></td></tr>  
				 
				<tr><td align="center"><input name="submit" type="submit" value="Submit" id="submit"/></td></tr>
            </table>
		</form>
        </div>  
              
    </div>  
  
</div>
 
</div>

</body>
</html>
