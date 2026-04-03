<?php session_start(); ?>
<?php require_once('../source/connection.php'); ?>
<?php require_once ('../inc/functions.php'); ?>


<?php

  if (!isset($_SESSION['username'])) {
    header('Location: login.php');
  }

  $user_list = '';

  // getting the list of users
  $query = "SELECT * FROM worker WHERE is_deleted=0 ORDER BY username";
  $users = mysqli_query($connection, $query);

  verify_query($users);
    while ($user = mysqli_fetch_assoc($users)) {
      $user_list .="<tr>";
      $user_list .="<td>{$user['username']}</td>";
      $user_list .="<td>{$user['email']}</td>";
      $user_list .="<td>{$user['contact_no']}</td>";
      $user_list .="<td>{$user['address']}</td>";
      $user_list .="<td>{$user['last_login']}</td>";
      $user_list .="<td><a href=\"modify-user.php?user_id={$user['username']}\"> Edit <a/></td>";
      $user_list .="<td><a href=\"delete-user.php?user_id={$user['username']}\"> Delete <a/></td>";
      $user_list .="</tr>";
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

  <title>Admin</title>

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
  <h1> Workers <span><br/><a href="add-worker.php" class="btn btn-primary"> + Add New</a></span> </h1> 

  <table class="masterlist">
    <tr>
      <th>Worker</th>
      <th>Email</th>
      <th>Contact No</th>
      <th>Address</th>
      <th>Last login</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>

    <?php echo $user_list; ?>
    
  </table>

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
