<?php
if($_GET["id"]=='1'){
?>
<div class="HotTopic">
    <font style="font-size:48px">ลบกลุ่มโรคใหญ่</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/deletegroupde.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord" id="selectmainbord">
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
<br />
<?php 
if($numfrist!=0){
?>
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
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
    <font style="font-size:48px">ลบกลุ่มโรคหลัก</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:0px;" name="selectmainbord1" onchange="changemanide32(this.value);" id="selectmainbord1">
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/deletemainde.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord"  id="selectmainbord">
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
</select>
<br />
<?php 
if($numfrist!=0){
?>
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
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
    <font style="font-size:48px">ลบโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide232(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide332(this.value);" id="selectmainbord2">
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord2">
<form name="editToppicbord" action="blackEnd/manageWeb/deleteresultde.php" method="post">
<select style="width:300px;margin-left:275px;" name="selectmainbord3" id="selectmainbord3">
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
	<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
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
}if($_GET["id"]=='4'){
?>
<div class="HotTopic">
    <font style="font-size:48px">ลบจุดฝังเข็มของกลุ่มโรคหลัก</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:0px;" name="selectmainbord1" onchange="changemanide32poit(this.value);" id="selectmainbord1">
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/deletepoitmainpoitde.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord"  id="selectmainbord">
<?php 
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$getStringdes."';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$checkac = false;
		$bord2 = "SELECT * FROM `disease_acupuncture` WHERE Main_ID = '".$resultBord["Main_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$checkac = true;
			break;
		}		
		if($checkac){
			if($numfrist==0){
				$getStringdes2=$resultBord["Main_Name"];				
			}
?>
	<option value="<?php echo($resultBord["Main_ID"]); ?>"><?php echo($resultBord["Main_Name"]); ?></option>         	
<?php
		$numfrist++;
		}
	}
	if($numfrist==0){
?>
	<option value="0">ยังไม่มีข้อมูลจร้า</option>
<?php
	}
?>
</select>
<br />
<?php 
if($numfrist!=0){
?>
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
<?php
	}
?>
</form>
</div>
<br />
</div>


<?php
	}
}if($_GET["id"]=='5'){
?>
<div class="HotTopic">
    <font style="font-size:48px">ลบจุดฝังเข็มที่ใช้กับโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide2322(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide3322(this.value);" id="selectmainbord2">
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord2">
<form name="editToppicbord" action="blackEnd/manageWeb/deleteresultdepoit.php" method="post">
<select style="width:300px;margin-left:275px;" name="selectmainbord3" id="selectmainbord3">
<?php 
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$getStringdes2."' AND noResult = '0';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$checkac = false;
		$bord2 = "SELECT * FROM sup_disease_acupuncture WHERE Result_ID = '".$resultBord["Result_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$checkac = true;
			break;
		}		
		if($checkac){
?>
	<option value="<?php echo($resultBord["Result_ID"]); ?>"><?php echo($resultBord["Result_Name"]); ?></option>         	
<?php
		$numfrist++;
		}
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
</div>
<br />
</div>
<?php
}
?>
</div>
<?php
	}
}else if($_GET["id"]=='6'){
?>
<div class="HotTopic">
    <font style="font-size:48px">ลบรายชื่ออาการของโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide2322sym(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide3322sym(this.value);" id="selectmainbord2">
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
<font style="font-size:36px;margin-left:50px;">เลือกข้อมูลที่ต้องการลบ </font><br /><br />
<div style="display:block" id="editbord2">
<form name="editToppicbord" action="blackEnd/manageWeb/deleteresultdesym.php" method="post">
<select style="width:300px;margin-left:275px;" name="selectmainbord3" id="selectmainbord3">
<?php 
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$getStringdes2."' AND noResult = '0';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$checkac = false;
		$bord2 = "SELECT * FROM symptom WHERE Result_ID = '".$resultBord["Result_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$checkac = true;
			break;
		}		
		if($checkac){
?>
	<option value="<?php echo($resultBord["Result_ID"]); ?>"><?php echo($resultBord["Result_Name"]); ?></option>         	
<?php
		$numfrist++;
		}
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