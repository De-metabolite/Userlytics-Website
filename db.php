<?php 
$serverName = "localhost";
$userName ="root";
$password= "";
$database = "Userlytics";

$conn = mysqli_connect($serverName, $userName, $password, $database);
if( $conn -> connect_error){
    die("Connection failed: ". $conn -> connect_error);
}
?>