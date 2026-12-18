<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$news = "UPDATE `result_disease` SET `visitable`='1' WHERE `Result_ID`='".$_POST["selectmainbord3"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");

header("location:../../"."manageWeb.php");






?>