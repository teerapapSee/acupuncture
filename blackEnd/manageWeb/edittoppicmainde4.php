<?php
if($_GET["id"]=='1'){
include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM result_disease INNER JOIN description_result_doctor ON result_disease.Result_ID = description_result_doctor.Result_ID WHERE result_disease.Result_ID = '".$_GET["deid"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
			
?>
<div class="HotTopic">
	<font style="font-size:48px">แก้ไขข้อมูลโรคย่อย</font>
</div>
<form name="editdatadesese" action="blackEnd/manageWeb/updatedesesdoc.php" method="post" enctype="multipart/form-data">
<input type="hidden" value="<?php echo $_GET["deid"]; ?>" name="deid" />
<input type="hidden" value="<?php echo $_GET["id"]; ?>" name="id" />
	<div class="formNews">
    	<font>ชื่อโรค</font> 
        <input type="text" style="width:300px;margin-left:50px" name="namede" placeholder="แก้ไขชื่อโรค" value="<?php echo $resultBord["Result_Name"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">หลักการวินิจฉัย</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;" name="diagde" placeholder="แก้ไขหลักการวินิจฉัย"><?php echo $resultBord["diagnose"]; ?></textarea>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">วิธีการรักษา</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:30px" name="treatde"
         placeholder="แก้ไขวิธีการรักษา" ><?php echo $resultBord["treatment"]; ?></textarea>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">ตำยาที่ใช้</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:65px" name="drugde"
         placeholder="แก้ไขชื่อตำรายา" ><?php echo $resultBord["drug"]; ?></textarea>
    </div>
    
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">คำอธิบายเพิ่มเติม</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;position:relative;left:-20px;" name="basedesde"
         placeholder="แก้ไขคำอธิบายเพิ่มเติม" ><?php echo $resultBord["besicdescript"]; ?></textarea>
    </div>
    <a class="submit" id="sendeditde" onclick="sendtoeditde();"/>แก้ไขข้อมูล</a>	
</form>
<?php
	}
}else if($_GET["id"]=='2'){
include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM result_disease INNER JOIN description_result_user ON result_disease.Result_ID = description_result_user.Result_ID WHERE result_disease.Result_ID = '".$_GET["deid"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
			
?>
<div class="HotTopic">
	<font style="font-size:48px">แก้ไขข้อมูลโรคย่อย</font>
</div>
<form name="editdatadesese" action="blackEnd/manageWeb/updatedesesdoc.php" method="post" enctype="multipart/form-data">
<input type="hidden" value="<?php echo $_GET["deid"]; ?>" name="deid" />
<input type="hidden" value="<?php echo $_GET["id"]; ?>" name="id" />
	<div class="formNews">
    	<font>ชื่อโรค</font> 
        <input type="text" style="width:300px;margin-left:50px" name="namede" placeholder="แก้ไขชื่อโรค" value="<?php echo $resultBord["Result_Name"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">หลักการวินิจฉัย</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;" name="diagde" placeholder="แก้ไขหลักการวินิจฉัย"><?php echo $resultBord["diagnose"]; ?></textarea>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">วิธีการรักษา</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:30px" name="treatde"
         placeholder="แก้ไขวิธีการรักษา" ><?php echo $resultBord["treatment"]; ?></textarea>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">ตำยาที่ใช้</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:65px" name="drugde"
         placeholder="แก้ไขชื่อตำรายา" ><?php echo $resultBord["drug"]; ?></textarea>
    </div>
    
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">คำอธิบายเพิ่มเติม</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;position:relative;left:-20px;" name="basedesde"
         placeholder="แก้ไขคำอธิบายเพิ่มเติม" ><?php echo $resultBord["besicdescript"]; ?></textarea>
    </div>
    <a class="submit" id="sendeditde" onclick="sendtoeditde();"/>แก้ไขข้อมูล</a>	
</form>
<?php
	}	
}
?>