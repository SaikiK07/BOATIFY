<?php

session_start();


$server='localhost';
$user='root';
$pass='';
$db='22b057';



$con = mysqli_connect($server,$user,$pass,$db);

if(!$con)
{
    echo "Error";
}
?>