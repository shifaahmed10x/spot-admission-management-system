<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name= "student1";

// Create connection 
$conn = new mysqli($servername, $username, $password,$db_name);

// Check connection
if ($conn->connect_error){
 echo "Not connected";
} 
else
//echo "Connected successfully"; 
?> 