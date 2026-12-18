<form name="editToppicbord" action="blackEnd/manageWeb/deleteresultde.php" method="post">
<select style="width:300px;margin-left:275px;" name="selectmainbord3" id="selectmainbord3">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$_GET["id"]."' AND noResult = '0';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
?>
	<option value="<?php echo($resultBord["Result_ID"]); ?>"><?php echo($resultBord["Result_Name"]); ?></option>         	
<?php
		$numfrist++;
	}
	if($numfrist==0){
?>
	<option value="0">ยังไม่มีข้อมูลจร้า</option>
<?php
	}
?>
</select><br />
<?php
if($numfrist!=0){
?>
	<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
<?php
	}
?>

</form>