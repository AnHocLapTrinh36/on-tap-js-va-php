<?php 
$host="localhost";
$user="root";
$pass="";
$db="onLan2";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error)
{
    die("loi ket noi ".$conn->connect_error);
}
$conn->set_charset("utf8mb4");
$upload=__DIR__."/upload/";
$path="/01_OnThiLan2/phan02/upload/";
?>