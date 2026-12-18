<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$news = "SELECT * FROM news_images WHERE news_imagesID = '".$_POST["selectToppic"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
while($resultnews = mysql_fetch_array($querynews)){
unlink("../../images/".$resultnews["imageName"]);
}
$news = "DELETE FROM `news_images` WHERE  news_imagesID = '".$_POST["selectToppic"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
header("location:../../"."manageWeb.php");




?>