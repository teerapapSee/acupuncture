<?php

include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM `user` INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.user_ID = '".$_GET["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
			
?>
<div class="HotTopic" style="position:relative">
	<font style="font-size:48px">แก้ไขข้อมูลผู้ใช้</font>
</div>
<form name="editdatadesese" action="blackEnd/manageWeb/updateuser.php" method="post" enctype="multipart/form-data">

<input type="hidden" value="<?php echo $_GET["id"]; ?>" name="id" />
	<div class="formNews">
    	<font>ชื่อ</font> 
        <input type="text" style="width:300px;margin-left:65px" name="name" placeholder="แก้ไขชื่อผู้ใช้" 
        value="<?php echo $resultBord["name"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">นามสกุล</font> 
    	<input type="text" style="width:300px;margin-left:50px" name="lastname" placeholder="แก้ไขนามสกุลผู้ใช้" 
        value="<?php echo $resultBord["last_names"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">ชื่อเล่น</font> 
    	<input type="text" style="width:300px;margin-left:70px" name="nickname" placeholder="แก้ไขชื่อเล่น" 
        value="<?php echo $resultBord["Nickname"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">รหัสบัตรประชาชน</font> 
    	<input type="text" style="width:300px;margin-left:-50px" name="idcard" placeholder="แก้ไขรหัสบัตรผู้ใช้" 
        value="<?php echo $resultBord["ID_card"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">วันเกิด</font> 
    	<input type="date" style="width:300px;margin-left:70px" name="date" placeholder="แก้ไขวันเกิดผู้ใช้" 
        value="<?php echo $resultBord["Bday"]; ?>"/>
    </div>
     <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">เบอร์ติดต่อ</font> 
    	<input type="text" style="width:300px;margin-left:22px" name="tel" placeholder="แก้ไขเบอร์ผู้ใช้" 
        value="<?php echo $resultBord["Tel"]; ?>"/>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:0px;">สถานะการใช้งาน</font> 
    	<select style="width:300px;margin-left:-32px" name="stateuser">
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
    	<textarea style="width:300px;margin-left:90px;height:100px;text-align:left;" name="address" placeholder="แก้ไขชื่อผู้ใช้"><?php echo $resultBord["Address"]; ?></textarea>
    </div><br /><br /><br />
     <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">รูปภาพ</font>
        <div style="position:relative;top:-100px;">
        <div style="margin-left:200px;">
        <img src="imagesUser/<?php echo $resultBord["imageName"]; ?>" width="100" height="100"/>
        </div> 
        <div style="margin-left:200px;">
    	<input id="uploadFile" placeholder="Choose File" disabled="disabled" style="width:200px"
        value="<?php echo $resultBord["imageName"]; ?>"/>
		<div class="fileUpload">  
    		<span>เลือก</span>
    		<input id="uploadBtn" type="file" class="upload" onchange="chang12()" name="imuser"/>
		</div>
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
        </div> 
        <div style="margin-left:200px;">
    	<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px"
        value="<?php echo $resultBord2["Im_IDcrad_name"]; ?>"/>
		<div class="fileUpload">  
    		<span>เลือก</span>
    		<input id="uploadBtn2" type="file" class="upload" onchange="chang122()" name="imusercon1"/>
		</div>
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
        </div> 
        <div style="margin-left:200px;">
    	<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px"
        value="<?php echo $resultBord2["Im_confirm_name"]; ?>"/>
		<div class="fileUpload">  
    		<span>เลือก</span>
    		<input id="uploadBtn3" type="file" class="upload" onchange="chang123()" name="imusercon2"/>
		</div>
        </div>
        </div>
    </div>
    <?php
		}
	}
	?>
    <a class="submit" id="sendeditde" onclick="sendtoeditde12();" style="position:relative;top:-80px"/>แก้ไขข้อมูล</a>	
</form>
<?php
	}

?>