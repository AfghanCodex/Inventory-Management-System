<?php

$server = 'localhost';
$user = 'root';
$password = '';
$dbs = 'shop_database';

$con = mysqli_connect($server,$user,$password,$dbs);

if(!$con){
    echo 'Please Check Your Connection';
}

?>