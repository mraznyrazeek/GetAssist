<?php session_start(); ?>
<?php require_once('source/connection.php'); ?>
<?php require_once ('inc/functions.php'); ?>

<?php

  if (!isset($_SESSION['username'])) {
    header('Location: signin.php');
  }
?>


<html lang="en" dir="ltr">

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
  <link rel="stylesheet" type="text/css" href="assets/css/activity.css">

  <link rel="stylesheet" type="text/css" href="assets/css/hire.css">
  
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  </head>

  <body>
     <nav class="navbar navbar-dark bg-dark navbar-expand-sm">
    <a class="navbar-brand" href="electrical.php"> <i class="fa fa-cogs" aria-hidden="true"></i> Get your Assist</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-list-4" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <ul class="navbar-nav">
      <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <span class="mr-2 d-none d-lg-inline text-gray-600 small"> <?php echo $_SESSION['username']; ?> </span>
                <img class="img-profile rounded-circle" src="assets/img2/user.png" width="40" height="40" class="rounded-circle">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"aria-labelledby="userDropdown">
              <a class="dropdown-item" href="#">
                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profile</a>
              <a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>Settings</a>
              <a class="dropdown-item" href="#"><i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>Activity Log</a>
            <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="signout.php">
                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout</a>
            </div>
        </li>
    </nav>

<h1 class="mt-3">Activity List</h1>
    <table class="masterlist mt-5">
    <tr>
      <th>Customer</th>
      <th>Address</th>
      <th>Contact No</th>
      <th>Service</th>
      <th>Category</th>
      <th>Date</th>
      <th>Business Status</th>
      <th>Progress</th>
     
    </tr>

<?php

$user =  $_SESSION['username'];


    $aVar = mysqli_connect('localhost','root','','getassist');
    $resultt = mysqli_query($aVar,"SELECT * FROM reservation WHERE (name = '" . ($user) . "')") or die (mysqli_error($aVar));
            if (mysqli_num_rows($resultt)>0)
            {
               while($resultss = mysqli_fetch_array($resultt)){
    
    
    
                    echo'<tr>
                    <td>'.$resultss['name'].'</td>
                    <td>'.$resultss['address'].'</td>
                    <td>'.$resultss['contact_no'].'</td>	
                    <td>'.$resultss['service'].'</td>
                    <td>'.$resultss['category'].'</td>
                    <td>'.$resultss['date'].'</td>
                    <td>'.$resultss['status'].'</td>	
                    <td>'.$resultss['progress'].'</td>
                 
                    </tr>';
    
    
               }
            }
       
            ?>


   
    
  </table>
