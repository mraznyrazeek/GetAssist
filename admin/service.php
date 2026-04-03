<?php session_start(); ?>
<?php require_once('../source/connection.php'); ?>
<?php require_once ('../inc/functions.php'); ?>


<?php

  if (!isset($_SESSION['username'])) {
    header('Location: login.php');
  }

  $user_list = '';

  // getting the list of users
  $query = "SELECT * FROM reservation WHERE is_deleted=0 ORDER BY Id";
  $users = mysqli_query($connection, $query);

  verify_query($users);
    while ($user = mysqli_fetch_assoc($users)) {
      $user_list .="<tr>";
      $user_list .="<td>{$user['name']}</td>";
      $user_list .="<td>{$user['address']}</td>";
      $user_list .="<td>{$user['contact_no']}</td>";
      $user_list .="<td>{$user['service']}</td>";
      $user_list .="<td>{$user['category']}</td>";
      $user_list .="<td>{$user['date']}</td>";
      $user_list .="<td>{$user['status']}</td>";
      $user_list .="<td>{$user['progress']}</td>";
      $user_list .="<td><a href='approve-service.php?user_id=".$user['id']."'> Confirm <a/></td>";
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
  <h1> Reservations</h1> 


  <form action="filter.php" method="post">
<div class="row col-12">
  <div class="col-2">
    <select class="form-select mb-5 col-4" name="year" aria-label="Default select example">
      <option selected>Year</option>
      <option value="2021">2021</option>
      <option value="2022">2022</option>
    </select>
  </div>
  <div class="col-2">
    <select class="form-select mb-5 col-4" name="month" aria-label="Default select example">
      <option selected>Month</option>
      <option value="01">01</option>
      <option value="02">02</option>
      <option value="03">03</option>
      <option value="04">04</option>
      <option value="05">05</option>
      <option value="06">06</option>
      <option value="07">07</option>
      <option value="08">08</option>
      <option value="10">10</option>
      <option value="11">11</option>
      <option value="12">12</option>
    </select>
  </div>
  <div class="col-2">
    <select class="form-select mb-5 col-4" name="date" aria-label="Default select example">
      <option selected>Date</option>
      <option value="01">01</option>
      <option value="02">02</option>
      <option value="03">03</option>
      <option value="04">04</option>
      <option value="05">05</option>
      <option value="06">06</option>
      <option value="07">07</option>
      <option value="08">08</option>
      <option value="10">10</option>
      <option value="11">11</option>
      <option value="12">12</option>
      <option value="13">13</option>
      <option value="14">14</option>
      <option value="15">15</option>
      <option value="16">16</option>
      <option value="17">17</option>
      <option value="18">18</option>
      <option value="19">19</option>
      <option value="20">20</option>
      <option value="21">21</option>
      <option value="22">22</option>
      <option value="23">23</option>
      <option value="24">24</option>
      <option value="25">25</option>
      <option value="26">26</option>
      <option value="27">27</option>
      <option value="28">28</option>
      <option value="29">29</option>
      <option value="30">30</option>
      <option value="31">31</option>
    </select>
  </div>
  <div class="col-2">
    <select class="form-select mb-5 col-4" name="approve" aria-label="Default select example">
      <option selected>Approve Status</option>
      <option value="Approved">Approved</option>
        <option value="Not Approved">Not Approved</option>
     
    </select>
  </div>
  <div class="col-2">
  <input type="submit" name="filter" value="Filter" class="btn btn-primary"> 
  </div>
</div>
</form>


  <table class="masterlist">
    <tr>
      <th>Customer</th>
      <th>Address</th>
      <th>Contact No</th>
      <th>Service</th>
      <th>Category</th>
      <th>Date</th>
      <th>Business Status</th>
      <th>Progress</th>
      <th>Status</th>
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
