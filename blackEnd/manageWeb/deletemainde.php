<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$news = "UPDATE main_disease SET `visitable`='1' WHERE Main_ID = '".$_POST["selectmainbord"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");

header("location:../../"."manageWeb.php");






?>