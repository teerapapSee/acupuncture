<?php 
ob_start();
include("connectdb.php");	
conndb(); 
session_start();
$login = "SELECT * FROM login INNER JOIN user ON login.user_ID = user.user_ID WHERE login.username = '".$_POST["username"]."' and login.password = '".$_POST["password"]."' and user.visitable = '0'";
$queryLogin =  mysql_query($login) or die ("Error Query [".$login."]");
$resultLogin = mysql_fetch_array($queryLogin);
if($resultLogin){
	$_SESSION["userID"] = $resultLogin["user_ID"];	
	$_SESSION["success"] = 0;
	header("location:../../"."index.php");
	
	
}else{
	$_SESSION["userID"] = "";
	$_SESSION["success"] = 1;
	header("location:../../"."index.php");
	
}
session_write_close();
?>
