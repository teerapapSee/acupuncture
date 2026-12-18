<?php 
include("../main/connectdb.php");	
conndb();
$poit =  array_unique($_POST["selectmainbord2"]);
$k = array();
$x=0; 	
foreach($poit as $value){
	$k[$x] = $value;
		$x++;
}
for($i=0;$i<count($k);$i++){
$bord ="INSERT INTO `sup_disease_acupuncture`(`Result_ID`, `AcupunctureID`) VALUES ('".$_POST["mainde"]."','".$k[$i]."')";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
}
header("location:../../"."manageWeb.php");
?>