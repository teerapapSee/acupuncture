<select style="width:300px;margin-left:180px;" name="selectmainbord2" id="selectmainbord2">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$_GET["id"]."';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		if($numfrist==0){
			$getStringdes2=$resultBord["Main_ID"];
			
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
</select><br /><br />


<?php 
if($numfrist!=0){
?>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">ชื่อโรคย่อย </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/adddesese3.php" method="post">
<input type="text" style="width:300px;margin-left:275px;" name="editbordtext" id="editbordtext" placeholder="ใส่ชื่อโรคย่อย"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="addmainade3()">เพิ่มข้อมูล</a>
</form>
</div>
<br />
</div>
<?php
}
?>