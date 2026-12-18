<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
if($_FILES["toppicnewsimmage"]["name"]!=""){	
	$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../images/".$cutlastname)){
		
			$bord = "INSERT INTO `news_images`(`imageName`, `NeswToppic`, `NewsDescription`, `bordID`) VALUES ('".$cutlastname."','".$_POST["toppicnewinput"]."','".$_POST["toppicnewsdescription"]."','".$_POST["passbordnewsadd"]."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
		
		
	}else {
  		
	}
	header("location:../../"."manageWeb.php");
}



?>