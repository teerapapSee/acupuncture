<?php
@session_start(); 
include("../main/connectdb.php");	
conndb();
$bord ="UPDATE `acupuncture` SET `name`='".$_POST["nameth"]."',`EngName`='".$_POST["eng"]."',`PassName`='".$_POST["pass"]."',`position`='".$_POST["position"]."',`TermsofUse`='".$_POST["use"]."',`method`='".$_POST["method"]."' WHERE `AcupunctureID`='".$_POST["id"]."'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

header("location:../../"."manageWeb.php");
?>