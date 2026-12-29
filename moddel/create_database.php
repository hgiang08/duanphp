<?php 
$mysqli = new mysqli("localhost","root","root");
//
if($mysqli===false){
    die("ERROR; Could not connect.".$mysqli -> connect_error);
}
//
$sql="CREATE DATABASE thoitrang";
if($mysqli->query($sql)=== true){
    echo"Database creates successfully";
}
else{
    echo"ERROR ;Could not able to execute $sql." .$mysqli ->error;
}
}