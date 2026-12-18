<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$news = "UPDATE `group_disease` SET `visitable`='1' WHERE `Group_ID`='".$_POST["selectmainbord"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");

header("location:../../"."manageWeb.php");






?>