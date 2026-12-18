<div class="HotTopic" style="position:relative">
    <font style="font-size:48px">เพิ่มจุดฝังเข็มที่ใช้กับ<?php
	include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM `result_disease` WHERE Result_ID = '".$_GET["mainde"]."'";
	
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
		 echo $resultBord["Result_Name"];
	}
	 ?></font>
</div>
<form action="blackEnd/manageWeb/addpoitmain2.php" name="addpoitmain" method="post">
<input type="hidden" value="<?php echo $_GET["mainde"]; ?>" name="mainde" />
<?php

for($i=0;$i<$_GET["num"];$i++){
?>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">จุดที่ <?php echo ($i+1); ?></font><br /><br />
</div>

<select style="width:300px;margin-left:180px;position:relative;top:-80px" name="selectmainbord2[]" id="selectmainbord2">
<?php 
	
	$bord = "SELECT * FROM `acupuncture`";
	
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
?>
	<option value="<?php echo($resultBord["AcupunctureID"]); ?>"><?php echo($resultBord["EngName"]); ?>&nbsp;&nbsp;&nbsp;(<?php echo($resultBord["PassName"]); ?>)</option>         	
<?php
		$numfrist++;
	}	
?>
</select>
<?php
}
?>
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="adddpoittomain()">เพิ่มข้อมูล</a>
<br/><br/><br/>
</form>
