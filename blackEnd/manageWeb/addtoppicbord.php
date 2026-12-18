<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord = "INSERT INTO `main_brod`(`main_brod_Name`) VALUES ('".$_POST["bordname"]."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");

?>