<?php

$host="localhost";
$user="root";
$pass="";
$db="amor_app";

$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
die("Error de conexión");
}

?>