<?php session_start(); ?>
<?php require_once ('../source/connection.php'); ?>
<?php require_once ('../inc/functions.php'); ?>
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
			$query = "SELECT * FROM worker
						WHERE username ='{$username}'
						AND password = '{$hashed_password}'
						LIMIT 1";


			$result_set = mysqli_query($connection, $query);

			verify_query($result_set);
		
				if (mysqli_num_rows($result_set) == 1 ) {
				// valid user found
				$user = mysqli_fetch_assoc($result_set);
				$_SESSION['user_id'] = $user['id'];
				$_SESSION['username'] = $user['username'];
				// updating last login
				$query = "UPDATE worker SET last_login = NOW() ";
				$query .= "WHERE Id = {$_SESSION['user_id']} LIMIT 1";

				$result_set = mysqli_query($connection, $query);

				verify_query($result_set);
				
				// redirect to page
				header('Location:worker.php');

				} else {
					// username and password invalid
					$errors[] = 'Invalid Username or Password';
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
	<link rel="stylesheet" type="text/css" href="../assets/css/getin.css">

	<title>Worker-Login</title>
</head>
<body>
	<div class="container">
		<form action="getin.php" method="post" class="login-email">
			<p class="signin-text" style="font-size: 2rem; font-weight: 650;">Welcome Worker</p>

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
				<button type ="submit" name="submit" class="btn">Log In</button>
			</div>
		</form>
	</div>
</body>
</html>

<?php mysqli_close ($connection); ?>