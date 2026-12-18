<?php
if($_POST["state"]=='doctor'||$_POST["state"]=='student'){
	date_default_timezone_set("Asia/Bangkok");
	include("../main/connectdb.php");	
	conndb();
	$bord = "UPDATE `user` SET `name`='".$_POST["nameuser"]."',`last_names`='".$_POST["lastnameuser"]."',`Nickname`='".$_POST["nickname"]."',`ID_card`='".$_POST["idcard"]."',`Bday`='".$_POST["dateuser"]."',`Address`='".$_POST["address"]."',`Tel`='".$_POST["tel"]."' WHERE `user_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord = "UPDATE `login` SET `username`='".$_POST["username"]."',`password`='".$_POST["password"]."' WHERE `user_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	if($_FILES["toppicnewsimmage"]["name"]!=""){
		$news = "SELECT * FROM `user_image` WHERE userID = '".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imagesUser/".$resultnews["imageName"]);
		}
		$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../imagesUser/".$cutlastname)){
				$bord = "DELETE FROM `user_image` WHERE userID = '".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$_POST["id"]."','".$cutlastname."')";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}	
if($_FILES["toppicnewsimmage2"]["name"]!=""){	
	if($_FILES["toppicnewsimmage3"]["name"]!=""){	
		$news = "SELECT * FROM `image_doctor_confirm` WHERE userID ='".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imageDoctor/".$resultnews["Im_confirm_name"]);
			unlink("../../imageDoctor/".$resultnews["Im_IDcrad_name"]);
		}
		$cutlastnamebu = substr($_FILES["toppicnewsimmage2"]["name"],strrpos($_FILES["toppicnewsimmage2"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["toppicnewsimmage2"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			$cutlastnamebu2 = substr($_FILES["toppicnewsimmage3"]["name"],strrpos($_FILES["toppicnewsimmage3"]["name"],"."));
			$cutlastname2 = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu2;
			if(move_uploaded_file($_FILES["toppicnewsimmage3"]["tmp_name"],"../../imageDoctor/".$cutlastname2)){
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
		$cutlastnamebu = substr($_FILES["toppicnewsimmage2"]["name"],strrpos($_FILES["toppicnewsimmage2"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["toppicnewsimmage2"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			
				$bord = "UPDATE `image_doctor_confirm` SET `Im_IDcrad_name`='".$cutlastname."',state_allow = 'no' WHERE `userID`='".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}
}else{
	if($_FILES["toppicnewsimmage3"]["name"]!=""){	
		$news = "SELECT * FROM `image_doctor_confirm` WHERE userID ='".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imageDoctor/".$resultnews["Im_confirm_name"]);
			
		}
		$cutlastnamebu = substr($_FILES["toppicnewsimmage3"]["name"],strrpos($_FILES["toppicnewsimmage3"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["toppicnewsimmage3"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			
				
				$bord = "UPDATE `image_doctor_confirm` SET Im_confirm_name='".$cutlastname."',state_allow = 'no' WHERE `userID`='".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}
}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	header("location:../../"."index.php");
	
}else{
	date_default_timezone_set("Asia/Bangkok");
	include("../main/connectdb.php");	
	conndb();
	$bord = "UPDATE `user` SET `name`='".$_POST["nameuser"]."',`last_names`='".$_POST["lastnameuser"]."',`Nickname`='".$_POST["nickname"]."',`ID_card`='".$_POST["idcard"]."',`Bday`='".$_POST["dateuser"]."',`Address`='".$_POST["address"]."',`Tel`='".$_POST["tel"]."' WHERE `user_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord = "UPDATE `login` SET `username`='".$_POST["username"]."',`password`='".$_POST["password"]."' WHERE `user_ID`='".$_POST["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	if($_FILES["toppicnewsimmage"]["name"]!=""){
		$news = "SELECT * FROM `user_image` WHERE userID = '".$_POST["id"]."'";
		$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
		while($resultnews = mysql_fetch_array($querynews)){
			unlink("../../imagesUser/".$resultnews["imageName"]);
		}
		$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
		$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
		if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../imagesUser/".$cutlastname)){
				$bord = "DELETE FROM `user_image` WHERE userID = '".$_POST["id"]."'";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$_POST["id"]."','".$cutlastname."')";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			
			
		}else {
			
		}
	}
	header("location:../../"."index.php");	
}
?>