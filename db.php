<?php
$a=$_POST['username'];
$b=$_POST['age'];
$c=$_POST['gender'];
$d=$_POST['dateofbirth'];
$e=$_POST['email'];
$f=$_POST['password'];

$conn=mysqli_connect("localhost","root","","broken");
$sql="INSERT INTO user(username, age, gender, dateofbirth, email, password) VALUES ('$a','$b','$c','$d','$e','$f')";

?>
