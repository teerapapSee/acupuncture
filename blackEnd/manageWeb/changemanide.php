<form name="editToppicbord" action="blackEnd/manageWeb/edittoppicgropdeses.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord" onchange="onselectMianbord();" id="selectmainbord">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$_GET["id"]."';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		if($numfrist==0){
			$getStringdes2=$resultBord["Main_Name"];
			
		}
?>
	<option value="<?php echo($resultBord["Main_ID"]); ?>"><?php echo($resultBord["Main_Name"]); ?></option>         	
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
<input type="text" style="width:300px;margin-left:180px;" name="editbordtext" id="editbordtext" placeholder="แก้ไขชื่อห้องที่ต้องการ"
value="<?php echo($getStringdes2); ?>"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogEdit2()">แก้ไขข้อมูล</a>
<?php
	}
?>
</form>