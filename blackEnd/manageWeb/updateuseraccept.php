<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$bord = "UPDATE `image_doctor_confirm` SET `state_allow`='".$_POST["accept"]."' WHERE `userID`='".$_POST["id"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
header("location:../../"."manageWeb.php");

?>