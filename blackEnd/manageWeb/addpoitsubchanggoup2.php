<select style="width:300px;margin-left:180px;" name="selectmainbord2" onchange="changemanide31changmain(this.value);" id="selectmainbord2">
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
<select style="width:300px;margin-left:265px;" name="selectmainbord" id="selectmainbord3">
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

<input type="text" style="width:300px;margin-left:265px;" name="editbordtext" id="editbordtext" placeholder="ใสจำนวนอาการ"/>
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