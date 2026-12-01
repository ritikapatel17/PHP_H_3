<?php 

$conn=new mysqli("localhost","root","","m1_php1");
session_start();

if(!$conn){
    echo "Database Not Connected";
}


?>