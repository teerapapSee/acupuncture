<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$news = "UPDATE `user` SET `visitable`='1' WHERE `user_ID`='".$_POST["userid"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");

header("location:../../"."manageWeb.php");






?>