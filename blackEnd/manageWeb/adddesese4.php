
<div class="HotTopic">
	<font style="font-size:48px">เพิ่มข้อมูลโรคย่อย มุมมองของผู้ใช้ทั่วไป</font>
</div>
<form name="addfrom" action="blackEnd/manageWeb/adddedesuser.php" method="post">
<input type="hidden" name="id" value="<?php echo $_GET["id"]; ?>" />
	<div class="formNews">
    	<font>ชื่อโรค</font> 
        <input type="text" style="width:300px;margin-left:50px" name="namede" placeholder="เพิ่มชื่อโรค" value="<?php echo $_GET["resultname"]; ?>"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">หลักการวินิจฉัย</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;" name="diagde" 
        placeholder="เพิ่มหลักการวินิจฉัย"></textarea>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">วิธีการรักษา</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:30px" name="treatde"
         placeholder="เพิ่มวิธีการรักษา" ></textarea>
    </div>
    <div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">ตำยาที่ใช้</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;margin-left:65px" name="drugde"
         placeholder="เพิ่มชื่อตำรายา" ></textarea>
    </div>
    
	<div class="formNews">
    	<font style="margin-right:57px;position:relative;top:-50px;">คำอธิบายเพิ่มเติม</font> 
    	<textarea style="width:300px;height:100px;word-wrap:break-word;overflow-y:auto;position:relative;left:-20px;" name="basedesde"
         placeholder="เพิ่มคำอธิบายเพิ่มเติม" ></textarea>
    </div>
    <a class="submit" id="sendeditde" onclick="addmainade11()"/>แก้ไขข้อมูล</a>	
</form>	
