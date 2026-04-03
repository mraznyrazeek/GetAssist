
<?php require_once('../source/connection.php'); ?>
<?php require_once('../admin/process.php'); ?>

<?php

  if (!isset($_SESSION['username'])) {
    header('Location: login.php');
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

  <title>Approve Service</title>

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

<?php
if (isset($_SESSION['message'])): ?>
  <div class="alert alert-<?=$_SESSION['msg_type']?>"> 

      <?php
        echo $_SESSION['message'];
        unset($_SESSION['message']);
      ?>
  </div>
  <?php endif ?>

<?php
$id = $_GET['user_id'];
$mysqli = new mysqli('localhost', 'root', '', 'getassist') or die(mysqli_error($mysqli));
$result = $mysqli -> query ("SELECT * FROM reservation  WHERE (id = '" . $id . "')") or die($mysqli -> query);
//pre_r($result);
?>


<div id="main">
  <h3><span><a href="service.php"> Back to Services </a></span> </h3> 
  <br> <br>
  <div class="row justufy-content-center">
    <table class="table">
      <thead>
        <tr>
          <th> Customer</th>
          <th> Address</th>
          <th> Service</th>
          <th> Category</th>
          <th> Date </th>
          <th colspan="2">Action</th>
        </tr>
      </thead>
      <?php
        while ($row = $result -> fetch_assoc()) : ?>
          <tr>
            <td> <?php echo $row['name'] ?> </td>
            <td> <?php echo $row['address'] ?> </td>
            <td> <?php echo $row['service'] ?> </td>
            <td> <?php echo $row['category'] ?> </td>
            <td> <?php echo $row['date'] ?> </td>
            <td>
              <a href="approve-service.php?edit=<?php echo $row['id']; ?>"
                class = "btn btn-success"> Approve </a>

              <a href="approve-service.php?not=<?php echo $row['id']; ?>"
                class = "btn btn-warning"> Not Approve </a>
              
               <a href="process.php?delete=<?php echo $row['id']; ?>"
                class = "btn btn-danger"> Delete </a>
            </td>
          </tr>
        <?php endwhile; ?>
    </table>
  </div>

<?php
pre_r($result -> fetch_assoc());
pre_r($result -> fetch_assoc());

function pre_r($array) {
  echo '<pre>';
  print_r($array);
  echo '</pre>';
}
?>


 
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
