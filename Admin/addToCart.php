 
 <?php
 require_once "../connection/database_connection.php"; 
 
 
 $user_id = $_SESSION['id'];  // Get the user ID from the session
 
 // SQL query to get cart items for the user
 $query = "SELECT * FROM cart WHERE id = ? ORDER BY product_id ASC";
 $stmt = $con->prepare($query);
 
 if (!$stmt) {
     die("Query preparation failed: " . $con->error);
 }
 
 $stmt->bind_param('i', $user_id);  // Use user_id to fetch products in the cart for that user
 $stmt->execute();
 $result = $stmt->get_result();
 
 // Variable to hold the total sum
 $totalSum = 0;
 
 // Start the table to display cart items
 echo '<table class="table table-hover" style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">
     <thead>
         <tr>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Product Image</th>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Product Name</th>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Price</th>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Quantity</th>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Total</th>
             <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">Option</th>
         </tr>
     </thead>
     <tbody>';
 
 if ($result->num_rows > 0) {
     // Loop through cart items
     while ($res = $result->fetch_assoc()) {
         $product_id = $res['product_id'];
         $product_name = htmlspecialchars($res['name']);
         $product_price = $res['price'];
         $product_image = $res['image_path'];  // Assuming 'image_path' stores the image filename
         $image_url = "/Pharmacy/Admin/uploads/" . $product_image;  // Construct the full image URL
         $quantity = $res['quantity'];
         $total = $product_price * $quantity;
 
         // Add to the total sum
         $totalSum += $total;
 
         echo '<tr>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">
                 <img src="' . htmlspecialchars($image_url) . '" alt="' . htmlspecialchars($product_name) . '" style="max-width: 100px; max-height: 100px;">
             </td>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">' . $product_name . '</td>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">K' . number_format($product_price, 2) . '</td>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">' . $quantity . '</td>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">K' . number_format($total, 2) . '</td>
             <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">
                 <a class="btn btn-danger" href="user_delete.php?id=' . $res['product_id'] . '" onClick="return confirm(\'Are you sure you want to delete?\')">Delete</a>
             </td>
         </tr>';
     }
 
     // Display total sum after the loop
     echo '<tr>
             <td colspan="4" style="padding: 10px; text-align: right; font-weight: bold;">Total:</td>
             <td colspan="2" style="padding: 10px; text-align: center; font-weight: bold;">K' . number_format($totalSum, 2) . '</td>
         </tr>';
 
     // Order Form and Payment Selection
     echo '<form action="order.php" method="POST">
             <tr>
                 <td colspan="6" style="text-align: center;">
                     
                     
                     <input type="hidden" name="total_amount" value="' . $totalSum . '">
                     <button type="submit" class="btn btn-success" style="margin-top: 10px;">Place Order</button>
                 </td>
             </tr>
         </form>';
 
 } else {
     echo "<tr><td colspan='6' style='text-align: center;'>Your cart is empty.</td></tr>";
 }
 
 // Close table
 echo '</tbody></table>';
 
 // Close the statement and connection
 $stmt->close();
 $con->close();
 ?>
 
 </div>

	 
 
</div>
</div>
 
 