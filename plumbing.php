<?php session_start(); ?>
<?php require_once('source/connection.php'); ?>
<?php require_once ('inc/functions.php'); ?>

<?php

  if (!isset($_SESSION['username'])) {
    header('Location: signin.php');
  }
?>

<?php

  $errors = array();

  if (isset($_POST['submit'])) {

    // cheking required fields
    $req_fields = array('name', 'address', 'contact_no', 'service', 'category', 'date' );

    foreach ($req_fields as  $field) {
      if (empty(trim($_POST[$field]))) {
      $errors[] = $field. ' is required';
      }
    }

    if (empty($errors)) {
      // no errors found.. adding new record
      $name = mysqli_real_escape_string($connection, $_POST['name']);
      $address = mysqli_real_escape_string($connection, $_POST['address']);
      $contact_no = mysqli_real_escape_string($connection, $_POST['contact_no']);
      $service = mysqli_real_escape_string($connection, $_POST['service']);
      $category = mysqli_real_escape_string($connection, $_POST['category']);
      $date = mysqli_real_escape_string($connection, $_POST['date']);

      $query = "INSERT INTO reservation (";
      $query .= "name, address, contact_no, service,category,date, is_deleted";
      $query .= ") VALUES(";
      $query .= "'{$name}', '{$address}' ,'{$contact_no}', '{$service}' , '{$category}', '{$date}', 0 ";
      $query .=")";

      $result = mysqli_query($connection, $query);

      if ($result) {
        // query successful...redirecting to user page
        header('Location:electrical.php?reservation=true');
      } else 
        $errors [] = 'Failed to add the new record.';

    }
  }

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

  <head>
    <meta charset="utf-8">
    <title>Get your Assist</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

      <ul class="nav nav-tabs mb-3" id="ex1" role="tablist">

      <li class="nav-item" role="presentation">
        <a class="nav-link " href="Electrical.php">Electrical</a>
      </li>

       <li class="nav-item" role="presentation">
        <a class="nav-link active" href="Plumbing.php">Plumbing</a>
      </li>

       <li class="nav-item" role="presentation">
        <a class="nav-link" href="Constructional.php">Construction</a>
      </li>

      <li class="nav-item" role="presentation">
        <a class="nav-link" href="#">Carpentry</a>
      </li>

      <li class="nav-item" role="presentation">
        <a class="nav-link" href="#">Interior</a>
      </li>

      <li class="nav-item" role="presentation">
        <a class="nav-link" href="#">Painting</a>
      </li>

      <li class="nav-item" role="presentation">
        <a class="nav-link" href="#">Automobile</a>
      </li>
    </ul>

      <!-- Tabs navs -->
      <div class="service" class="row">
        <h2 id="Electrical">Plumbing Services</h2><br>
          <div class="row">

            <div class="column">
            <div class="card" style="width: 18rem;">
              <img src="assets/img2/drain.jpg">
              <div class="card-body">
                <h5 class="card-title">Drain Services</h5>
                <div class="ratings"> <span class="product-rating">4.8</span><span>/5</span>
                  <div class="stars"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                  <div class="rating-text"> <span>41 ratings & 15 reviews</span> </div>
                  <span class="badge badge-danger">Rs.2350 Per Hour</span>
                </div> <br>
                <a type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Hire me</a>
              </div>
            </div>
           </div>

           <div class="column">
            <div class="card" style="width: 18rem;">
              <img src="assets/img2/Installation.jpg">
              <div class="card-body">
                <h5 class="card-title">Installation & Maintanance</h5>
                <div class="ratings"> <span class="product-rating">4.1</span><span>/5</span>
                  <div class="stars"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                  <div class="rating-text"> <span>40 ratings & 09 reviews</span> </div>
                  <span class="badge badge-danger">Rs.1400 Per Hour</span>
                </div> <br>
                <a type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Hire me</a>
              </div>
            </div>
           </div>

           <div class="column">
            <div class="card" style="width: 18rem;">
              <img src="assets/img2/mechanical.jpg">
              <div class="card-body">
                <h5 class="card-title">Mechanical Services</h5>
                <div class="ratings"> <span class="product-rating">4.3</span><span>/5</span>
                  <div class="stars"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                  <div class="rating-text"> <span>54 ratings & 24 reviews</span> </div>
                  <span class="badge badge-danger">Rs.550 Per Hour</span>
                </div> <br>
                <a type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Hire me</a>
              </div>
            </div>
           </div>

           <div class="column">
            <div class="card" style="width: 18rem;">
              <img src="assets/img2/plumbing.jpg">
              <div class="card-body">
                <h5 class="card-title">Plumbing Services</h5>
                <div class="ratings"> <span class="product-rating">4.2</span><span>/5</span>
                  <div class="stars"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                  <div class="rating-text"> <span>61 ratings & 25 reviews</span> </div>
                  <span class="badge badge-danger">Rs.800 Per Hour</span>
                </div> <br>
                 <a type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Hire me</a>
              </div>
            </div>
           </div>

         </div>
      </div>

      <!-- The Modal -->
      <div class="modal fade" id="myModal">
        <div class="modal-dialog">
          <div class="modal-content">
          
            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title">Make the Reservation..</h4>
              <button type="button" class="close" data-dismiss="modal">×</button>
            </div>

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
            
            <!-- Modal body -->
            <div class="modal-body">
              <form  action="electrical.php" method = "post">
            <div class = "form-group">
              <label>Name</label>
              <input type = "text" class = "form-control" name = "name" value="<?php echo $_SESSION['username']; ?>" />
            </div>
            <div class = "form-group">
              <label>Address</label>
              <input type = "text" class = "form-control" name = "address" />
            </div>
            <div class = "form-group">
              <label>Contact No</label>
              <input type = "text" class = "form-control" name = "contact_no" />
            </div>
            <div class = "form-group">
              <label for="sel1">Select Service</label>
                  <select class="form-control" id="sel1" name = "service">
                    <option>Drain Services</option>
                    <option>Installation & Maintanance</option>
                    <option>Mechanical Services</option>
                    <option>Plumbing</option>
                  </select>
            </div>
            <div class = "form-group">
              <label>Category</label>
              <input type = "text" class = "form-control" name = "category" value="Plumbing" />
            </div>
            <div class = "form-group">
              <label>Date</label>
              <input type = "date" class = "form-control" name = "date" required = "required" />
            </div> 
            <br />
            <div class = "form-group">
              <button class = "btn btn-info form-control" name = "submit"><i class = "glyphicon glyphicon-save"></i> Submit</button>
            </div>
            </div>
            
          </div>
        </div>
      </div>
  </body>
</html>
    
    