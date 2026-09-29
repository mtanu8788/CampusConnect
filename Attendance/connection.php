<?php 
$servername="localhost";
$username="root";
$password="";
$dbname="iforum";

$conn=mysqli_connect($servername,$username,$password,$dbname);
if(!$conn)
{
  die("connection is faield");
}
else
{
  echo " ".mysqli_connect_error();
}

?>