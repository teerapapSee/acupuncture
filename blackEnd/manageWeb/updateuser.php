<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$stateuse = "";
if($_POST["stateuser"]==1){
	$stateuse = "doctor";
}else if($_POST["stateuser"]==2){
	$stateuse = "student";
}else if($_POST["stateuser"]==3){
	$stateuse = "user";
}else if($_POST["stateuser"]==4){
	$stateuse = "admin";
}
$bord = "UPDATE `user` SET `name`='".$_POST["name"]."',`last_names`='".$_POST["lastname"]."',`Nickname`='".$_POST["nickname"]."',`ID_card`='".$_POST["idcard"]."',`Bday`='".$_POST["date"]."',`Address`='".$_POST["address"]."',`Tel`='".$_POST["tel"]."',`state`='".$stateuse."' WHERE `user_ID`='".$_POST["id"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
if($stateuse=='doctor'||$stateuse=='student'){
	$news = "SELECT * FROM image_doctor_confirm WHERE userID = '".$_POST["id"]."'";
$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
while($resultnews = mysql_fetch_array($querynews)){
	$bord = "DELETE FROM `image_doctor_confirm` WHERE userID = '".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	unlink("../../imageDoctor/".$resultnews["Im_confirm_name"]);
	unlink("../../imageDoctor/".$resultnews["Im_IDcrad_name"]);
}
$bord = "INSERT INTO `image_doctor_confirm`(`userID`, `Im_confirm_name`, `Im_IDcrad_name`, `state_allow`) VALUES ('".$_POST["id"]."','','','no')";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
}

if($_FILES["imuser"]["name"]!=""){	
	$news = "SELECT * FROM `user_image` WHERE userID = '".$_POST["id"]."'";
	$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
	while($resultnews = mysql_fetch_array($querynews)){
		unlink("../../imagesUser/".$resultnews["imageName"]);
	}
	$cutlastnamebu = substr($_FILES["imuser"]["name"],strrpos($_FILES["imuser"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["imuser"]["tmp_name"],"../../imagesUser/".$cutlastname)){
			$bord = "DELETE FROM `user_image` WHERE userID = '".$_POST["id"]."'";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$_POST["id"]."','".$cutlastname."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
		
		
	}else {
  		
	}
	
}
if($_FILES["imusercon1"]["name"]!=""){	
	if($_FILES["imusercon2"]["name"]!=""){	
		$news = "SELECT * FROM `image_doctor_confirm` WHERE userID ='".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imageDoctor/".$resultnews["Im_confirm_name"]);
			unlink("../../imageDoctor/".$resultnews["Im_IDcrad_name"]);
		}
		$cutlastnamebu = substr($_FILES["imusercon1"]["name"],strrpos($_FILES["imusercon1"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["imusercon1"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			$cutlastnamebu2 = substr($_FILES["imusercon2"]["name"],strrpos($_FILES["imusercon2"]["name"],"."));
			$cutlastname2 = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu2;
			if(move_uploaded_file($_FILES["imusercon2"]["tmp_name"],"../../imageDoctor/".$cutlastname2)){
				$bord = "DELETE FROM `image_doctor_confirm` WHERE  userID = '".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				$bord = "INSERT INTO `image_doctor_confirm`(`userID`, `Im_confirm_name`, `Im_IDcrad_name`,state_allow) VALUES ('".$_POST["id"]."','".$cutlastname2."','".$cutlastname."','no')";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			}else {
			
			}
			
		}else {
			
		}
	}else{
		$news = "SELECT * FROM `image_doctor_confirm` WHERE userID ='".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imageDoctor/".$resultnews["Im_IDcrad_name"]);
		}
		$cutlastnamebu = substr($_FILES["imusercon1"]["name"],strrpos($_FILES["imusercon1"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["imusercon1"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			
				$bord = "UPDATE `image_doctor_confirm` SET `Im_IDcrad_name`='".$cutlastname."' WHERE `userID`='".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}
}else{
	if($_FILES["imusercon2"]["name"]!=""){	
		$news = "SELECT * FROM `image_doctor_confirm` WHERE userID ='".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imageDoctor/".$resultnews["Im_confirm_name"]);
			
		}
		$cutlastnamebu = substr($_FILES["imusercon2"]["name"],strrpos($_FILES["imusercon2"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["imusercon2"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			
				
				$bord = "UPDATE `image_doctor_confirm` SET Im_confirm_name='".$cutlastname."' WHERE `userID`='".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}
}
header("location:../../"."manageWeb.php");

?>