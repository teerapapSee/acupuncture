<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
$bordid = 1;
$bord1 = "SELECT * FROM brod ORDER BY brodID DESC";
$querybord1 =  mysql_query($bord1) or die ("Error Query [".$bord1."]");
while($resultbord = mysql_fetch_array($querybord1)){
	$bordid = $resultbord["brodID"]+1;
	break;
}
$bord = "INSERT INTO brod (brodID,userID, mainBrodID, topicName, content, date, time) VALUES ('".$bordid."','".$_SESSION["userID"]."','".$_POST["selecttoppic"]."','".$_POST["inputnamebord"]."','".$_POST["contentbordinput"]."','".date("Y-m-d")."','".date("h:i:sa")."');";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
if($_FILES["fileinput1"]["name"]!=""){	
	$cutlastnamebu = substr($_FILES["fileinput1"]["name"],strrpos($_FILES["fileinput1"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["fileinput1"]["tmp_name"],"../../images/".$cutlastname)){
		
		$bord = "INSERT INTO brod_image (brodID, imageName, description) VALUES ('".$bordid."','".$cutlastname."','".$_POST["inputdescrip1"]."');";
		$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	}else {
  		echo "cmncvgmkgfmkftg";
	}
}
if($_FILES["fileinput2"]["name"]!=""){	
	$cutlastnamebu = substr($_FILES["fileinput2"]["name"],strrpos($_FILES["fileinput2"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["fileinput2"]["tmp_name"],"../../images/".$cutlastname)){
		
		$bord = "INSERT INTO brod_image (brodID, imageName, description) VALUES ('".$bordid."','".$cutlastname."','".$_POST["inputdescrip2"]."');";
		$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	}else {
  		echo "cmncvgmkgfmkftg";
	}
}
if($_FILES["fileinput3"]["name"]!=""){	
	$cutlastnamebu = substr($_FILES["fileinput3"]["name"],strrpos($_FILES["fileinput3"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["fileinput3"]["tmp_name"],"../../images/".$cutlastname)){
		
		$bord = "INSERT INTO brod_image (brodID, imageName, description) VALUES ('".$bordid."','".$cutlastname."','".$_POST["inputdescrip3"]."');";
		$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	}else {
  		echo "cmncvgmkgfmkftg";
	}
}
header("location:../../"."bord.php?brod=1");
?>


