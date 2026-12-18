<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE comment_bord SET visitable='1' WHERE commentID = '".$_POST["toppicnewinput"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");






?>