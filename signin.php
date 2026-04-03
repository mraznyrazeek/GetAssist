<?php session_start(); ?>
<?php require_once('source/connection.php'); ?>

<?php

	// check for form submission
	if (isset($_POST['submit'])) {

		$errors = array();
		// check if the username and password has been entered

		if (!isset($_POST['username']) ||strlen(trim($_POST['username'])) < 1 ) {
			$errors[] = 'Username is missing or Invalid';
		}

		if (!isset($_POST['password']) ||strlen(trim($_POST['password'])) < 1 ) {
			$errors[] = 'Password is missing or Invalid';
		}
		// check if there any errors in the form
		if (empty($errors)) {
			// save username and password into variables
			$username = mysqli_real_escape_string ($connection, $_POST ['username']);
			$password = mysqli_real_escape_string ($connection, $_POST ['password']);
			$hashed_password = sha1($password);

			// prepare database query 
			$query = "SELECT * FROM customer
						WHERE username ='{$username}'
						AND password = '{$hashed_password}'
						LIMIT 1";


			$result_set = mysqli_query($connection, $query);

			if ($result_set) {
				// query succesful
				

				if (mysqli_num_rows($result_set) == 1 ) {
				// valid user found
				$user = mysqli_fetch_assoc($result_set);
				$_SESSION['user_id'] = $user['Id'];
				$_SESSION['username'] = $user['username'];
				// updating last login
				$query = "UPDATE customer SET last_login = NOW() ";
				$query .= "WHERE Id = {$_SESSION['user_id']} LIMIT 1";

				$result_set = mysqli_query($connection, $query);
				// redirect to page
				header('Location:electrical.php');

				} else {
					// username and password invalid
					$errors[] = 'Invalid Username or Password';
				}

			} else {
				$errors[] = 'Database query failed';
			}
		}

	}
		
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/getin.css">

	<title>Get your Assist</title>
</head>
<body>
	<div class="container">
		<form action="signin.php" method="post" class="login-email">
			<p class="signin-text" style="font-size: 2rem; font-weight: 650;">Sign In</p>

			<?php
			if ( isset($errors) && !empty($errors)) {
				echo '<p class="error"> Invalid Username or Password</p>'; 
			}
			?>

			<?php
			if ( isset($_GET['logout'])) {
				echo '<p class="info"> You have succesfully logged out from the system </p>'; 
			}
			?>

			<div class="input-group">
				<input type="text" name="username" id="" placeholder="Username">
			</div>
			<div class="input-group">
				<input type="password" name="password" id="" placeholder="Password">
			</div>
			<div class="input-group">
				<button type ="submit" name="submit" class="btn">Sign In</button>
			</div>
			<p class="signin-register-text">Not a member? <a href="registration.php">Sign up Here </a></p>
			<p class="signin-register-text">Back to <a href="index.php">Home</a></p>
		</form>
	</div>
</body>
</html>