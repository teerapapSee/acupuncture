<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE group_disease SET Group_Name='".$_POST["editbordtext"]."' WHERE Group_ID='".$_POST["selectmainbord"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");




?>