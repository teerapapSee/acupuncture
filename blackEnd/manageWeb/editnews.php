<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
date_default_timezone_set("Asia/Bangkok");
if($_FILES["toppicnewsimmage"]["name"]!=""){
	unlink("../../images/".$_POST["imnews"]);	
	$cutlastnamebu = substr($_FILES["toppicnewsimmage"]["name"],strrpos($_FILES["toppicnewsimmage"]["name"],"."));
	$cutlastname = md5(uniqid(mt_rand(), true)).date("Y_m_d")."_".date("h_i_sa").$cutlastnamebu;
	if(move_uploaded_file($_FILES["toppicnewsimmage"]["tmp_name"],"../../images/".$cutlastname)){
		
			$bord ="UPDATE `news_images` SET `imageName`='".$cutlastname."',`NeswToppic`='".$_POST["toppicnewinput"]."',`NewsDescription`='".$_POST["toppicnewsdescription"]."',`bordID`='".$_POST["passbordnewsadd"]."' WHERE news_imagesID='".$_POST["idnews"]."'";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
		
		
	}else {
  		echo "cmncvgmkgfmkftg";
	}
	header("location:../../"."manageWeb.php");
}else{
	
		
			$bord ="UPDATE `news_images` SET `NeswToppic`='".$_POST["toppicnewinput"]."',`NewsDescription`='".$_POST["toppicnewsdescription"]."',`bordID`='".$_POST["passbordnewsadd"]."' WHERE news_imagesID='".$_POST["idnews"]."'";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
		
		
		header("location:../../"."manageWeb.php");

}



?>
