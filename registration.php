<?php session_start(); ?>
<?php require_once('source/connection.php'); ?>
<?php require_once ('inc/functions.php'); ?>

<?php

  $errors = array();

  if (isset($_POST['submit'])) {

    // cheking required fields
    $req_fields = array('username', 'email', 'password');

    foreach ($req_fields as  $field) {
      if (empty(trim($_POST[$field]))) {
      $errors[] = $field. ' is required';
      }
    }

    if (empty($errors)) {
      // no errors found.. adding new record
      $username = mysqli_real_escape_string($connection, $_POST['username']);
      $email = mysqli_real_escape_string($connection, $_POST['email']);
      $password = mysqli_real_escape_string($connection, $_POST['password']);
      $hashed_password =sha1($password);

      $query = "INSERT INTO customer (";
      $query .= "username, email,password, is_deleted";
      $query .= ") VALUES(";
      $query .= "'{$username}', '{$email}' , '{$hashed_password}', 0 ";
      $query .=")";

      $result = mysqli_query($connection, $query);

      if ($result) {
        // query successful...redirecting to user page
        header('Location:signin.php?user_added=true');
      } else 
        $errors [] = 'Failed to add the new record.';

    }
  }

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/getin.css">

	<title>Get your Assist</title>
</head>
<body>
	<div class="container">
		<form action="registration.php" method="post" class="login-email">
		        <p class="signin-text" style="font-size: 2rem; font-weight: 650;"> Sign up</p>
		        <?php
					      if (!empty($errors)) {
					        echo '<div class="errmsg">';
					        echo '<b>There were error(s) on your form.</b><br>';
					        foreach ($errors as $error) {
					          echo $error. '<br>';
					        }
					        echo '</div>';
					      }
					  ?>

						<div class="input-group">
							<input type="text" placeholder="Username" name="username">
						</div>
						<div class="input-group">
							<input type="email" placeholder="Email" name="email">
						</div>
						<div class="input-group">
							<input type="password" placeholder="Password" name="password">
			            </div>
					<div class="input-group">
						<button name="submit" class="btn" value="sign">Sign Up</button>
					</div>
				<p class="signin-register-text">Already a member? <a href="Signin.php">Sign in</a></p>
				<br>
				<p class="signin-register-text">Back to <a href="index.php">Home</a></p>
			</div>
		</form>
	</div>
</body>
</html>