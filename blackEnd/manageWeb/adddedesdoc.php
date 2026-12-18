<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
	$bord ="UPDATE `result_disease` SET `Result_Name`='".$_POST["namede"]."' WHERE `Result_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

	$bord ="UPDATE `description_result_doctor` SET `diagnose`='".$_POST["diagde"]."',`treatment`='".$_POST["treatde"]."',`drug`='".$_POST["drugde"]."',`besicdescript`='".$_POST["basedesde"]."' WHERE `Result_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
header("location:../../"."manageWeb.php");




?>