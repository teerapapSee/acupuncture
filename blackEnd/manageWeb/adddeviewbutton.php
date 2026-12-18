<?php
include("../main/connectdb.php");	
conndb();
$numresult = 0;

$bord ="SELECT * FROM `result_disease` ORDER BY Result_ID DESC";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){

	 $numresult = $resultBord["Result_ID"]+1;
	 break;
	
}
if($numresult==0){
	$numresult=1;
}
	$bord ="INSERT INTO `result_disease`(`Result_ID`, `Main_ID`, `Result_Name`, `noResult`, `isanalyz`, `visitable`) VALUES ('".$numresult."','".$_GET["id"]."','".$_GET["resultname"]."','0','0','0')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord ="INSERT INTO `description_result_doctor`(`Result_ID`, `diagnose`, `treatment`, `drug`, `besicdescript`) VALUES ('".$numresult."','','','','')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	$bord ="INSERT INTO description_result_user(`Result_ID`, `diagnose`, `treatment`, `drug`, `besicdescript`) VALUES ('".$numresult."','','','','')";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");

?>

<div class="HotTopic">
    <font style="font-size:48px">ตัวเลือกการเพิ่มข้อมูล</font>
</div>
<br /><br /><br />
<a onclick="addmainadesend4('<?php echo $numresult; ?>','<?php echo $_GET["resultname"]; ?>')" class="myButton">เพิ่มข้อมูลโรคในมุมมองของแพทย์</a>
<br /><br /><br />
<a onclick="addmainadesend5('<?php echo $numresult; ?>','<?php echo $_GET["resultname"]; ?>')" class="myButton">เพิ่มข้อมูลโรคในมุมมองของผู้ใช้ทั่วไป</a>
