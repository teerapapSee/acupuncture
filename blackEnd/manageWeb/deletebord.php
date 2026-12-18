<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE `brod` SET vsitable='1' WHERE brodID = '".$_POST["toppicnewinput"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");






?>