<div class="HotTopic" style="position:relative">
    <font style="font-size:48px">เพิ่มอาการของ<?php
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
<font style="font-size:36px;margin-left:50px;">อาการที่ <?php echo ($i+1); ?></font><br /><br />
</div>
<input type="text" placeholder="ใส่อาการของโรค" style="width:300px" name="selectmainbord2[]"/>
<div style="text-align:left">
<font style="font-size:36px;margin-left:50px;">มุมมองของอาการที่ <?php echo ($i+1); ?></font><br /><br />
</div>
<select name="symselect[]" style="width:300px">
<option value="1">อาการมุมมองแพทย์</option>
<option value="0">อาการมุมมองผู้ใช้ทั่วไป</option>
</select>
<?php
}
?><br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="adddpoittomain()">เพิ่มข้อมูล</a>
<br/><br/><br/>
</form>
