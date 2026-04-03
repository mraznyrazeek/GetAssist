


<?php

session_start();

$mysqli = new mysqli('localhost', 'root', '', 'getassist') or die(mysqli_error($mysqli));

	$update = false;
	$customer = '';
	$address = '';
	$service = '';
	$category = '';
	$status = '';


//if (isset($_POST['save'])) {
	//$customer = $_POST['customer'];
	//$address = $_POST['address'];
	//$service = $_POST['service'];
	//$category = $_POST['category'];
	//$status = $_POST['status'];

	//$mysqli -> query ("INSERT INTO reservation (name,address,service,category,status) VALUES ('$customer','$address','$service','$category','$status')") or die($mysqli -> error);

	//$_SESSION['message'] = "Service Has been Save";
	//$_SESSION ['msg_type'] = "success";

	//header("Location: approve-service.php");
//}

if (isset($_GET['delete'])) {
	echo '<script>alert("Are you sure want to delete the reservation..!")</script>';
	$id = $_GET['delete'];
	
	$servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "getassist";


                                                                                                                                                                               

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// sql to delete a record
$sql = "DELETE FROM reservation WHERE (id = '" . $id . "')";

if ($conn->query($sql) === TRUE) {
  echo "Record deleted successfully";
} else {
  echo "Error deleting record: " . $conn->error;
}


}

if (isset($_GET['edit'])){
echo '<script>alert("Are you sure want to approve the reservation..!")</script>';

$status ="Approved";

  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "getassist";

$id = $_GET['edit'];
                                                                                                                                                                               

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $sql = "UPDATE reservation SET status='$status' WHERE id='" . ($id) . "'";

  // Prepare statement
  $stmt = $conn->prepare($sql);

  // execute the query
  $stmt->execute();

  // echo a message to say the UPDATE succeeded
   // echo a message to say the UPDATE succeeded
 echo'<div class="alert alert-success" rle="alert">
 Approve status updated...!
</div>';
} catch(PDOException $e) {
  echo "<br>" . $e->getMessage();
}

$conn = null;

	 header('location:service.php');

}

if (isset($_GET['complete'])){

echo '<script>alert("Are you sure want to complete the reservation..!")</script>';

$status ="Completed";
	
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "getassist";

$id = $_GET['complete'];
                                                                                                                                                                               

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $sql = "UPDATE reservation SET progress='$status' WHERE id='" . ($id) . "'";

  // Prepare statement
  $stmt = $conn->prepare($sql);

  // execute the query
  $stmt->execute();

  // echo a message to say the UPDATE succeeded
   // echo a message to say the UPDATE succeeded
 echo'<div class="alert alert-success" rle="alert">
 Progress status updated...!
</div>';
} catch(PDOException $e) {
  echo "<br>" . $e->getMessage();
}

$conn = null;

header('location:worker-service.php');


}


if (isset($_GET['pending'])){

$status ="Pending";
	
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "getassist";

$id = $_GET['pending'];
                                                                                                                                                                               

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $sql = "UPDATE reservation SET progress='$status' WHERE id='" . ($id) . "'";

  // Prepare statement
  $stmt = $conn->prepare($sql);

  // execute the query
  $stmt->execute();

  // echo a message to say the UPDATE succeeded
   // echo a message to say the UPDATE succeeded
 echo'<div class="alert alert-success" rle="alert">
 Progress status updated...!
</div>';
} catch(PDOException $e) {
  echo "<br>" . $e->getMessage();
}

$conn = null;

	header('location:worker-service.php');

}



if (isset($_GET['not'])){
//	$id = $_GET['edit'];
//	$update = true;
//	$result = $mysqli->query("SELECT * FROM reservation WHERE id = $id") or die(mysqli_error($mysqli));
//	if (is_array($result) && count($result)==1) {
		
//	} else {
//		$row = $result-> fetch_array();

//		$customer=$row['name'];
//		$address=$row['address'];
//		$service=$row['service'];
//		$category=$row['category'];
//		$status=$row['status'];



	$status ="Not Approved";

	
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "getassist";

$id = $_GET['not'];
                                                                                                                                                                               

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $sql = "UPDATE reservation SET status='$status' WHERE id='" . ($id) . "'";

  // Prepare statement
  $stmt = $conn->prepare($sql);

  // execute the query
  $stmt->execute();

  // echo a message to say the UPDATE succeeded
 echo'<div class="alert alert-success" rle="alert">
 Approve status updated...!
</div>';

} catch(PDOException $e) {
  echo "<br>" . $e->getMessage();
}

$conn = null;

	header('location:service.php');

}


if (isset($_POST['submit'])) {

}