<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE `main_brod` SET `main_brod_Name`='".$_POST["editbordtext"]."' WHERE `main_brodID`='".$_POST["selectmainbord"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");




?>