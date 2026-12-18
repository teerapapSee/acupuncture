<?php

include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM `acupuncture` WHERE AcupunctureID = '".$_GET["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
			
?>
<div class="HotTopic" style="position:relative">
	<font style="font-size:48px">แก้ไขข้อมูลจุดฝังเข็ม</font>
</div>
<form name="editdatadesese" action="blackEnd/manageWeb/updatepoit.php" method="post" enctype="multipart/form-data">
<input type="hidden" value="<?php echo $_GET["id"]; ?>" name="id" />
	<div class="formNews">
    	<font>รหัสจุด</font> 
        <input type="text" style="width:300px;margin-left:40px" name="pass" placeholder="แก้ไขรหัส" value="<?php echo $resultBord["PassName"]; ?>"/>
    </div>
    <div class="formNews"><br />
    	<font>ชื่อภาษาไทย</font> 
        <input type="text" style="width:300px;margin-left:-10px" name="nameth" placeholder="แก้ไขชื่อไทย" value="<?php echo $resultBord["name"]; ?>"/>
    </div>
	<div class="formNews"><br />
    	<font>ชื่อภาษาอังกฤษ</font> 
        <input type="text" style="width:300px;margin-left:-50px" name="eng" placeholder="แก้ไขชื่ออังกฤษ" value="<?php echo $resultBord["EngName"]; ?>"/>
    </div><br /><br /><br /><br /><br /><br /><br />
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">ตำแหน่งของจุด</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:217px;position:relative;top:-125px" name="position"
         placeholder="แก้ไขตำแหน่ง" ><?php echo $resultBord["position"]; ?></textarea>
    </div>
    
	<div class="formNews" style="position:relative;top:-100px;">
    	<font style="margin-right:57px;position:relative;top:-50px;">ข้อบ่งใช้</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;position:relative;left:78px;" name="use"
         placeholder="แก้ไขข้อบ่งใช้" ><?php echo $resultBord["TermsofUse"]; ?></textarea>
    </div>
    <div class="formNews" style="position:relative;top:-100px;">
    	<font style="margin-right:57px;position:relative;top:-50px;">วิธีการแทง</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;position:relative;left:45px;" name="method"
         placeholder="แก้ไขวิธีแทง" ><?php echo $resultBord["method"]; ?></textarea>
    </div>
    <a class="submit" id="sendeditde" onclick="sendtoeditpoit();" style="position:relative;top:-100px;"/>แก้ไขข้อมูล</a>	
</form>
<?php
	}

?>