<?php 
require_once __DIR__."/../model/userModel.php";
require_once __DIR__."/../config.php";
session_start();
$userModel=new userModel($conn);
$userModel->logout();
header("Location:../login.php");
exit;