<?php 
if($_POST["stateuse"]==1){
	date_default_timezone_set("Asia/Bangkok");
	include("../main/connectdb.php");	
	conndb();
	$numuer = 1;
	$bord = "SELECT * FROM `user` ORDER BY user_ID DESC";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$numuer = $resultBord["user_ID"]+1;
		break;
	}
	$bord = "INSERT INTO `user`(`user_ID`, `name`, `last_names`, `Nickname`, `ID_card`, `Bday`, `Address`, `Tel`, `state`, `visitable`) VALUES ('".$numuer."','".$_POST["nameuser"]."','".$_POST["lastnameuser"]."','".$_POST["nickname"]."','".$_POST["idcard"]."','".$_POST["dateuser"]."','".$_POST["address"]."','".$_POST["tel"]."','doctor','0')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord = "INSERT INTO `login`(`user_ID`, `username`, `password`) VALUES ('".$numuer."','".$_POST["username"]."','".$_POST["password"]."')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../imagesUser/".$cutlastname)){
			$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$numuer."','".$cutlastname."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
	}else {
  		
	}
	
	$cutlastnamebu = substr($_FILES["toppicnewsimmage2"]["name"],strrpos($_FILES["toppicnewsimmage2"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage2"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			$cutlastnamebu2 = substr($_FILES["toppicnewsimmage3"]["name"],strrpos($_FILES["toppicnewsimmage3"]["name"],"."));
			$cutlastname2 = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu2;
			if(move_uploaded_file($_FILES["toppicnewsimmage3"]["tmp_name"],"../../imageDoctor/".$cutlastname2)){
					$bord = "INSERT INTO `image_doctor_confirm`(`userID`, `Im_confirm_name`, `Im_IDcrad_name`, `state_allow`) VALUES ('".$numuer."','".$cutlastname2."','".$cutlastname."','no')";
					$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
			}else {
				
			}
	}else {
  		
	}
	
	header("location:../../"."index.php");
}else if($_POST["stateuse"]==2){
	date_default_timezone_set("Asia/Bangkok");
	include("../main/connectdb.php");	
	conndb();
	$numuer = 1;
	$bord = "SELECT * FROM `user` ORDER BY user_ID DESC";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$numuer = $resultBord["user_ID"]+1;
		break;
	}
	$bord = "INSERT INTO `user`(`user_ID`, `name`, `last_names`, `Nickname`, `ID_card`, `Bday`, `Address`, `Tel`, `state`, `visitable`) VALUES ('".$numuer."','".$_POST["nameuser"]."','".$_POST["lastnameuser"]."','".$_POST["nickname"]."','".$_POST["idcard"]."','".$_POST["dateuser"]."','".$_POST["address"]."','".$_POST["tel"]."','student','0')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord = "INSERT INTO `login`(`user_ID`, `username`, `password`) VALUES ('".$numuer."','".$_POST["username"]."','".$_POST["password"]."')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../imagesUser/".$cutlastname)){
			$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$numuer."','".$cutlastname."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
	}else {
  		
	}
	
	$cutlastnamebu = substr($_FILES["toppicnewsimmage2"]["name"],strrpos($_FILES["toppicnewsimmage2"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage2"]["tmp_name"],"../../imageDoctor/".$cutlastname)){
			$cutlastnamebu2 = substr($_FILES["toppicnewsimmage3"]["name"],strrpos($_FILES["toppicnewsimmage3"]["name"],"."));
			$cutlastname2 = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu2;
			if(move_uploaded_file($_FILES["toppicnewsimmage3"]["tmp_name"],"../../imageDoctor/".$cutlastname2)){
					$bord = "INSERT INTO `image_doctor_confirm`(`userID`, `Im_confirm_name`, `Im_IDcrad_name`, `state_allow`) VALUES ('".$numuer."','".$cutlastname2."','".$cutlastname."','no')";
					$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
			}else {
				
			}
	}else {
  		
	}
	header("location:../../"."index.php");
}else if($_POST["stateuse"]==3){
	date_default_timezone_set("Asia/Bangkok");
	include("../main/connectdb.php");	
	conndb();
	$numuer = 1;
	$bord = "SELECT * FROM `user` ORDER BY user_ID DESC";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$numuer = $resultBord["user_ID"]+1;
		break;
	}
	$bord = "INSERT INTO `user`(`user_ID`, `name`, `last_names`, `Nickname`, `ID_card`, `Bday`, `Address`, `Tel`, `state`, `visitable`) VALUES ('".$numuer."','".$_POST["nameuser"]."','".$_POST["lastnameuser"]."','".$_POST["nickname"]."','".$_POST["idcard"]."','".$_POST["dateuser"]."','".$_POST["address"]."','".$_POST["tel"]."','user','0')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord = "INSERT INTO `login`(`user_ID`, `username`, `password`) VALUES ('".$numuer."','".$_POST["username"]."','".$_POST["password"]."')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../imagesUser/".$cutlastname)){
			$bord = "INSERT INTO `user_image`(`userID`, `imageName`) VALUES ('".$numuer."','".$cutlastname."')";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
	}else {
  		
	}
	header("location:../../"."index.php");
}
?>