<?php
if($_GET["id"]=='1'){
?>
<div class="HotTopic">
    <font style="font-size:48px">เพิ่มรายชื่อของกลุ่มโรคใหญ่</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">ชื่อกลุ่มโรคใหญ่ </font><br /><br />
<div style="display:block" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/adddesese.php" method="post">
<input type="text" style="width:300px;margin-left:260px;position:relative;top:-70px;" name="editbordtext" id="editbordtext" placeholder="ใส่ชื่อกลุ่มโรคใหญ่"
/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="addmainade1()">เพิ่มข้อมูล</a>
</form>
</div>
<br />
</div>
<?php
}else if($_GET["id"]=='2'){
?>
<div class="HotTopic">
    <font style="font-size:48px">เพิ่มรายชื่อของกลุ่มโรคหลัก</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>
<form name="editToppicbord" action="blackEnd/manageWeb/adddesese2.php" method="post">
<select style="width:300px;margin-left:0px;" name="selectmainbord1" id="selectmainbord1">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$numfrist=0;
	$bord = "SELECT * FROM  group_disease WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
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
<font style="font-size:36px;margin-left:50px;">ชื่อกลุ่มโรคหลัก </font><br /><br />
<div style="display:block" id="editbord">

<input type="text" style="width:300px;margin-left:180px;" name="editbordtext" id="editbordtext" placeholder="ใส่ชื่อกลุ่มโรคหลัก"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="addmainade2()">เพิ่มข้อมูล</a>

</div>
<br />
</div>


<?php
	}
?>
	</form>
<?php
}else if($_GET["id"]=='3'){
?>
<div class="HotTopic">
    <font style="font-size:48px">เพิ่มข้อมูลของกลุ่มโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord1" onchange="changemanideadd(this.value);" id="selectmainbord1">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" id="selectmainbord2">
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
</div>
<?php
	}
}else if($_GET["id"]=='4'){
?>
<div class="HotTopic">
    <font style="font-size:48px">เพิ่มจุดฝังเข็มที่ใช้กับกลุ่มโรคหลัก</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>
<select style="width:300px;margin-left:180px;" name="selectmainbord1" onchange="changemanidepoit(this.value);" id="selectmainbord1">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" id="selectmainbord2">
<?php 
	$numfrist = 0;
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$getStringdes."';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$ckpoit = true;
		$bord2 = "SELECT * FROM disease_acupuncture WHERE Main_ID = '".$resultBord["Main_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$ckpoit = false;
			break;
		}
		if($ckpoit){
?>
	<option value="<?php echo($resultBord["Main_ID"]); ?>"><?php echo($resultBord["Main_Name"]); ?></option>         	
<?php
			$numfrist++;
		}		
	}
	if($numfrist==0){
?>
	<option value="0">ไม่มีรายชื่อโรคหรือลบจุดเก่าก่อน</option>
<?php
	}
?>
</select><br /><br />
<?php
if($numfrist!=0){
?>

<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">ใส่จำนวนจุดที่ต้องการเพิ่ม </font><br /><br />
</div>

<input type="text" style="width:300px;margin-left:190px;" name="editbordtext" id="editbordtext" placeholder="ใสจำนวนจุด"/>
<br />


<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="senddatapoitadd()">เพิ่มข้อมูล</a>
<?php
}
?>

</div>
<?php
	}
}else if($_GET["id"]=='5'){
?>
<div class="HotTopic">
    <font style="font-size:48px">เพิ่มจุดฝังเข็มที่ใช้กับกลุ่มโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanidepoit21(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide31(this.value);" id="selectmainbord2">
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
	<option value="0">ยังไม่มีข้อมูลหรือลบรายชื่อจุดก่อน</option>
<?php
	}
?>
</select><br /><br />


<?php 
if($numfrist!=0){
?>


<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกโรคย่อย </font><br /><br />
<div style="display:block" id="editbord2">
<form>
<select style="width:300px;margin-left:275px;" name="selectmainbord"3 id="selectmainbord3">
<?php 
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$getStringdes2."' AND noResult = '0';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$ckpoit = true;
		$bord2 = "SELECT * FROM sup_disease_acupuncture WHERE Result_ID = '".$resultBord["Result_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$ckpoit = false;
			break;
		}
		if($ckpoit){
?>
	<option value="<?php echo($resultBord["Result_ID"]); ?>"><?php echo($resultBord["Result_Name"]); ?></option>         	
<?php
			$numfrist++;
		}
		
	}
	if($numfrist==0){
?>
	<option value="0">ยังไม่มีข้อมูลหรือลบรายชื่อจุดก่อน</option>
<?php
	}
?>
</select><br /><br />
<?php
if($numfrist!=0){
?>
	<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">ใส่จำนวนจุดที่ต้องการเพิ่ม </font><br /><br />
</div>

<input type="text" style="width:300px;margin-left:275px;" name="editbordtext" id="editbordtext" placeholder="ใสจำนวนจุด"/>
<br />
	<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="senddatapoitadd222()">เพิ่มข้อมูล</a>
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
}else if($_GET["id"]==6){
?>
	<div class="HotTopic">
    <font style="font-size:48px">เพิ่มอาการกลุ่มโรคย่อย</font>
</div>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกกลุ่มโรคใหญ่ </font><br /><br />
</div>

<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanidepoit21changgroup(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide31changmain(this.value);" id="selectmainbord2">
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
	<option value="0">ยังไม่มีข้อมูลหรือลบรายชื่อจุดก่อน</option>
<?php
	}
?>
</select><br /><br />


<?php 
if($numfrist!=0){
?>


<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">เลือกโรคย่อย </font><br /><br />
<div style="display:block" id="editbord2">
<form>
<select style="width:300px;margin-left:275px;" name="selectmainbord" id="selectmainbord3">
<?php 
	$numfrist=0;
	$bord = "SELECT * FROM  result_disease WHERE visitable = '0' AND Main_ID ='".$getStringdes2."' AND noResult = '0';";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		$ckpoit = true;
		$bord2 = "SELECT * FROM symptom WHERE Result_ID = '".$resultBord["Result_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$ckpoit = false;
			break;
		}
		if($ckpoit){
?>
	<option value="<?php echo($resultBord["Result_ID"]); ?>"><?php echo($resultBord["Result_Name"]); ?></option>         	
<?php
			$numfrist++;
		}
		
	}
	if($numfrist==0){
?>
	<option value="0">ยังไม่มีข้อมูลหรือลบรายชื่ออาการก่อน</option>
<?php
	}
?>
</select><br /><br />
<?php
if($numfrist!=0){
?>
	<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">ใส่จำนวนอาการที่ต้องการเพิ่ม </font><br /><br />
</div>

<input type="text" style="width:300px;margin-left:275px;" name="editbordtext" id="editbordtext" placeholder="ใสจำนวนอาการ"/>
<br />
	<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="senddatapoitadd222sym()">เพิ่มข้อมูล</a>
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