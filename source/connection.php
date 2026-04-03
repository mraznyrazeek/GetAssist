<?php

$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'getassist';

$connection = mysqli_connect('localhost','root','','getassist');

	//Checking the connection
	if (mysqli_connect_errno()) {
		die('Database connection failed' . mysqli_connect_error());
	} else {
		// echo "success";
	}

?>