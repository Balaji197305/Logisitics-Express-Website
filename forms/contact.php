	<?php
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) { 
		$name = $_POST['name'];
		$email = $_POST['email'];
		$subject = $_POST['subject'];
    $Message = $_POST['Message'];
		
		// include database connection file
		include_once("config.php");
		
				
		// Insert user data into table
		$result = mysqli_query($mysqli, "INSERT INTO emp (name,email,subject,Message) VALUES('$name','$email','$subject,$Message')");
		
		// Show message when user added
		echo "User added successfully. ";
 	}
	
	?>
