<?php

include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM `user` INNER JOIN user_image ON user.user_ID = user_image.userID INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.user_ID = '".$_GET["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
			
?>
<div class="HotTopic" style="position:relative">
	<font style="font-size:48px">แก้ไขการยอมรับการใช้แบบจำลอง</font>
</div>
<form name="editdatadesese" action="blackEnd/manageWeb/updateuseraccept.php" method="post" enctype="multipart/form-data">

<input type="hidden" value="<?php echo $_GET["id"]; ?>" name="id" />
	<div class="formNews">
    	<font>ชื่อ</font> 
        <input type="text" style="width:300px;margin-left:65px" disabled="disabled"  
        value="<?php echo $resultBord["name"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">นามสกุล</font> 
    	<input type="text" style="width:300px;margin-left:50px" disabled="disabled"
        value="<?php echo $resultBord["last_names"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">ชื่อเล่น</font> 
    	<input type="text" style="width:300px;margin-left:70px" disabled="disabled"
        value="<?php echo $resultBord["Nickname"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">รหัสบัตรประชาชน</font> 
    	<input type="text" style="width:300px;margin-left:-50px" disabled="disabled"
        value="<?php echo $resultBord["ID_card"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">วันเกิด</font> 
    	<input type="date" style="width:300px;margin-left:70px" disabled="disabled"
        value="<?php echo $resultBord["Bday"]; ?>"/>
    </div>
     <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">เบอร์ติดต่อ</font> 
    	<input type="text" style="width:300px;margin-left:22px" disabled="disabled" 
        value="<?php echo $resultBord["Tel"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">สถานะการใช้งาน</font> 
    	<select style="width:300px;margin-left:-32px" disabled="disabled">
        <?php 
		if($resultBord["state"]=='doctor'){ ?>
        <option selected="selected" value="1">แพทย์จีน</option>
        <?php }else {
		?>
         <option value="1">แพทย์จีน</option>
        <?php
		}
		if($resultBord["state"]=='student'){
		?>
        <option selected="selected" value="2">นักศึกษาแพทย์จีน</option>
        <?php
		}else {
		?>
         <option value="2">นักศึกษาแพทย์จีน</option>
        <?php
		}
		if($resultBord["state"]=='user'){
		?>
        <option selected="selected" value="3">ผู้ใช้ทั่วไป</option>
        <?php
		}else{
		?>
        <option value="3">ผู้ใช้ทั่วไป</option>
		<?php
		}
		if($resultBord["state"]=='admin'){
		?>
        <option selected="selected" value="4">ผู้ดูแลระบบ</option>
        <?php 
		}else{
		?>
         <option value="4">ผู้ดูแลระบบ</option>
        <?php
		}?>
        </select>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">ที่อยู่</font> 
    	<textarea style="width:300px;margin-left:90px;height:100px;text-align:left;" disabled="disabled"><?php echo $resultBord["Address"]; ?></textarea>
    </div><br /><br /><br />
     <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">รูปภาพ</font>
        <div style="position:relative;top:-100px;">
        <div style="margin-left:200px;">
        <img src="imagesUser/<?php echo $resultBord["imageName"]; ?>" width="100" height="100"/>
        <a href="imagesUser/<?php echo $resultBord["imageName"]; ?>">ดูรูปขนาดใหญ่</a>
        </div> 
        </div>
    </div>
    <?php 
	if($resultBord["state"]=='doctor'||$resultBord["state"]=='student'){
		$bord2 = "SELECT * FROM `image_doctor_confirm` WHERE userID = '".$resultBord["user_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
	?>
     <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">บัตรประชาชน</font>
        <div style="position:relative;top:-100px;">
        <div style="margin-left:200px;">
        <img src="imageDoctor/<?php echo $resultBord2["Im_IDcrad_name"]; ?>" width="100" height="100"/>
        <a href="imageDoctor/<?php echo $resultBord2["Im_IDcrad_name"]; ?>">ดูรูปขนาดใหญ่</a>
        </div> 
        </div>
    </div>
    <div class="formNews">
    <?php
		if($resultBord["state"]=='doctor'){
	?>
    	<font style="margin-right:57px;position:relative;top:-50px;">ใบประกอบโรคศิลป์</font>
    <?php
		}else if($resultBord["state"]=='student'){
	?>
    	<font style="margin-right:57px;position:relative;top:-50px;">บัตรนักศึกษา</font>
    <?php
		}
	?>
        <div style="position:relative;top:-100px;">
        <div style="margin-left:200px;">
        <img src="imageDoctor/<?php echo $resultBord2["Im_confirm_name"]; ?>" width="100" height="100"/>
        <a href="imageDoctor/<?php echo $resultBord2["Im_confirm_name"]; ?>">ดูรูปขนาดใหญ่</a>
        </div> 
        </div>
    </div>
    <?php
		}
	}
	?>
     <div class="formNews" style="position:relative;top:-70px">
    	<font style="margin-right:0px;position:relative;top:0px;">สถานะการใช้แบบจำลอง</font> <br />
    	<select style="width:300px;margin-left:200px" name="accept">
        <?php 
		if($resultBord["state_allow"]=='yes'){ ?>
        <option selected="selected" value="yes">อนุญาติ</option>
        <?php }else {
		?>
         <option value="yes">อนุญาติ</option>
        <?php
		}
		if($resultBord["state_allow"]=='no'){ ?>
        <option selected="selected" value="no">ไม่อนุญาติ</option>
        <?php }else {
		?>
         <option value="no">ไม่อนุญาติ</option>
        <?php
		}
		?>
        </select>
    </div><br /><br /><br />
    <a class="submit" id="sendeditde" onclick="sendtoeditde12();" style="position:relative;top:-80px"/>แก้ไขข้อมูล</a>	
</form>
<?php
	}

?>