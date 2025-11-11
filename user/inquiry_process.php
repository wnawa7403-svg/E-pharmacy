
<?php
        include 'database_connection.php';
         
         $pharmacy_id = $pharmacyID;
         $user_Name = $_POST['user_name'];
         $user_Contact = $_POST['user_number'];
         $inquiry_Subject = $_POST['subject'];
         $inquiry_Message = $_POST['inquiry_message'];


         $inqurySql = "INSERT INTO inquiry ( PhamacyID, UserName, UserContact, InqurySubect, InquiryMessae ) 
         VALUES ('$pharmacy_id','$user_Name','$user_Contact','$inquiry_Subject', '$inquiry_Message')";

        if ($conn->query($inqurySql) !== TRUE) {
            echo "Error: " . $sqlInfo . "<br>" . $conn->error;
            exit();
        }

        // Redirect to a success page or user dashboard
        echo '<div class="success-notice">
                <p>Inquiry Sent Successfully</p>
                <a href="user_dashboard.php">Go Back To Dashboard</a>
                </div>';

        // Close the database connection
        $conn->close();
    ?>
     