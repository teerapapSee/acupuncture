<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$news = "DELETE FROM `disease_acupuncture` WHERE Main_ID ='".$_POST["selectmainbord"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");

header("location:../../"."manageWeb.php");






?>