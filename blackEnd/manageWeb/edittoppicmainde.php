<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE main_disease SET Main_Name='".$_POST["editbordtext"]."' WHERE Main_ID='".$_POST["selectmainbord"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");




?>