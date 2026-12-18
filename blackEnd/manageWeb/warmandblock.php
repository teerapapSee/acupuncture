<?php if($_GET["id"]=='1'){
?>
<div class="HotTopic">
	<font style="font-size:48px">ลบกระทู้ที่ไม่เหมาะสม</font>
</div>
<form name="deletebordvsiti" action="blackEnd/manageWeb/deletebord.php".php" method="post">
	<div class="formNews" id= "formID">
    	<font>รหัสกระทู้</font> 
        <input type="text" style="width:300px" name="toppicnewinput" placeholder="ใส่รหัสกระทู้"/>
    </div>
	 <br />
        <a class="submit" id="AddToppicNewsA" onclick="sendbordckdelete();" style="margin-left:205px;"/>ตรวจสอบบอร์ด</a>
	<br/><br/><br/>
    
    <a class="submit" id="AddToppicNewsA" onclick="dialogAdd3();">ลบข้อมูล</a>	
</form>
<?php
}else if($_GET["id"]=='2'){
?>
<div class="HotTopic">
	<font style="font-size:48px">ลบความคิดเห็นที่ไม่เหมาะสม</font>
</div>
<form name="deletebordvsiti" action="blackEnd/manageWeb/deletecomment.php" method="post">
	<div class="formNews" id= "formID">
    	<font>รหัสความคิดเห็น</font> 
        <input type="text" style="width:250px" name="toppicnewinput" placeholder="ใส่รหัสคอมเม้นท์"/>
    </div>
	 <br />
        <a class="submit" id="AddToppicNewsA" onclick="sendbordckdelete2();" style="margin-left:205px;"/>ตรวจสอบคอมเม้นท์</a>
	<br/><br/><br/>
	
    
    <a class="submit" id="AddToppicNewsA" onclick="dialogAdd4();">ลบข้อมูล</a>	
</form>
<?php
}
?>



