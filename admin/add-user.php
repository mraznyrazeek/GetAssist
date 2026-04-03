<?php session_start(); ?>
<?php require_once('../source/connection.php'); ?>
<?php require_once ('../inc/functions.php'); ?>

<?php

  if (!isset($_SESSION['username'])) {
    header('Location: login.php');
  }

  $errors = array();
  $username = '';
  $email ='';
  $password ='';

  if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $email =$_POST['email'];
    $password =$_POST['password'];

    // cheking required fields
    $req_fields = array('username', 'email', 'password');
    $errors = array_merge($errors,check_req_fields($req_fields));

    // checking max leghth
    $max_len_fields = array('username' => 50, 'email' => 100, 'password' => 40);
    $errors = array_merge($errors,check_max_len($max_len_fields));

    if (empty($errors)) {
      // no errors found.. adding new record
      $username = mysqli_real_escape_string($connection, $_POST['username']);
      $email = mysqli_real_escape_string($connection, $_POST['email']);
      $password = mysqli_real_escape_string($connection, $_POST['password']);
      $hashed_password =sha1($password);

      $query = "INSERT INTO admin (";
      $query .= "username, email,password, is_deleted";
      $query .= ") VALUES(";
      $query .= "'{$username}', '{$email}' , '{$hashed_password}', 0 ";
      $query .=")";

      $result = mysqli_query($connection, $query);

      if ($result) {
        // query successful...redirecting to user page
        header('Location:users.php?user_added=true');
      } else {
        $errors [] = 'Failed to add the new record.';
      }

    }
  }

?>

<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
	<!-- JavaScript Bundle with Popper -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
	<!-- Boostrap fontawesome -->
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
	<!-- JavaScript fontawesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
	<!-- Local CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/panel.css">

  <title>Add new user</title>

</head> 
<body>

    <nav class="navbar navbar-expand-sm bg-light">
    <ul class="navbar-nav">
      <span class="openbtn" style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>
      <a href="logout.php"> <i class="fa fa-power-off"></i></a>
    </nav>

  <div id="mySidenav" class="sidenav">
    <li>
  	 <a class="nav-link" href="index.php">
     <h4> <img src="../assets/img2/user.png"> <?php echo $_SESSION['username']; ?> </h4>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a href="admin.php"><i class="fa fa-fw fa-home"></i> Dashbord</a>
    <a href="service.php"><i class="fa fa-fw fa-wrench"></i> Services</a>
    <a href="customer.php"><i class="fa fa-fw fa-user"></i> Customers</a>
    <a href="worker.php"><i class="fa fa-fw fa-user"></i> Workers</a>
    <a href="users.php"><i class="fa fa-fw fa-user"></i> Users</a>

  </div>
  </div>

<!-- Panel Content -->
<div id="main">
  <div class="container">
  <h1> Add new user <span><a href="users.php"> Back to user list </a></span> </h1> 

  <?php
      if (!empty($errors)) {
        display_erros($errors);
      }
  ?>

  <form action="add-user.php" method="post">
  <div class="row">
    <div class="col-25">
      <label for="fname">Username</label>
    </div>
    <div class="col-75">
      <input type="text" id="fname" name="username" <?php echo 'value="' .$username.'"'; ?>>
    </div>
  </div>

  <div class="row">
    <div class="col-25">
      <label for="lname">Email</label>
    </div>
    <div class="col-75">
      <input type="email" id="lname" name="email"<?php echo 'value="' .$email.'"'; ?>>
    </div>
  </div> 

  <div class="row">
    <div class="col-25">
      <label for="lname">New Password</label>
    </div>
    <div class="col-75">
      <input type="password" id="lname" name="password">
    </div>
  </div> <br>

  <div class="row">
    <input type="submit" name="submit" value="Save">
  </div>
  </form>
</div>
</div>

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
}
</script>
   
</body>
</html> 
