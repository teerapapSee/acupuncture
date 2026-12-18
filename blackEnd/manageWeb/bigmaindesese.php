<?php
if($_GET["id"]=='1'){
?>
<div class="HotTopic">
    <font style="font-size:48px">แก้ไขชื่อของกลุ่มโรคใหญ่</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการแก้ไข </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/edittoppicgropdeses.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord" onchange="onselectMianbord();" id="selectmainbord">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist = 0;
	$getStringdes = "";
	$bord = "SELECT * FROM  group_disease WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		if($numfrist==0){
			$getStringdes=$resultBord["Group_Name"];
			
		}
?>
	<option value="<?php echo($resultBord["Group_ID"]); ?>"><?php echo($resultBord["Group_Name"]); ?></option>         	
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
<input type="text" style="width:300px;margin-left:180px;" name="editbordtext" id="editbordtext" placeholder="แก้ไขชื่อกลุ่มโรคใหญ่"
value="<?php echo($getStringdes); ?>"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogEdit2()">แก้ไขข้อมูล</a>
<?php
	}
?>
</form>
</div>
<br />
</div>
<?php
}else if($_GET["id"]=='2'){
?>
<div class="HotTopic">
    <font style="font-size:48px">แก้ไขชื่อของกลุ่มโรคหลัก</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:0px;" name="selectmainbord1" onchange="changemanide(this.value);" id="selectmainbord1">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist = 0;
	$getStringdes = "";
	$bord = "SELECT * FROM  group_disease WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		if($numfrist==0){
			$getStringdes=$resultBord["Group_ID"];
			
		}
?>
	<option value="<?php echo($resultBord["Group_ID"]); ?>"><?php echo($resultBord["Group_Name"]); ?></option>         	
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
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการแก้ไข </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/edittoppicmainde.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord" onchange="onselectMianbord();" id="selectmainbord">
<?php 
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$getStringdes."';";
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
<input type="text" style="width:300px;margin-left:180px;" name="editbordtext" id="editbordtext" placeholder="แก้ไขชื่อกลุ่มโรคหลัก"
value="<?php echo($getStringdes2); ?>"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogEdit2()">แก้ไขข้อมูล</a>
<?php
	}
?>
</form>
</div>
<br />
</div>


<?php
	}
}else if($_GET["id"]=='3'){
?>
<div class="HotTopic">
    <font style="font-size:48px">แก้ไขข้อมูลของกลุ่มโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide2(this.value);" id="selectmainbord2">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist = 0;
	$getStringdes = "";
	$bord = "SELECT * FROM  group_disease WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		if($numfrist==0){
			$getStringdes=$resultBord["Group_ID"];
			
		}
?>
	<option value="<?php echo($resultBord["Group_ID"]); ?>"><?php echo($resultBord["Group_Name"]); ?></option>         	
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

<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคหลัก </font><br /><br />
</div>




<div style="display:block" id="editbord">
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide3(this.value);" id="selectmainbord2">
<?php 
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$getStringdes."';";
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการแก้ไข </font><br /><br />
<div style="display:block" id="editbord2">
<form>
<select style="width:300px;margin-left:275px;" name="selectmainbord" id="selectmainbord3">
<?php 
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$getStringdes2."' AND noResult = '0';";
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
	<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogEdit3()">แก้ไขข้อมูล</a>
<?php
	}
?>

</form>
</div>
<br />
</div>
<?php
}
?>
</div>
<?php
	}
}
?>