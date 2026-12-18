<div class="HotTopic">
    <font style="font-size:48px;position:relative;top:50px;">การยอมรับการใช้งานแบบจำลอง</font>
</div>
<form style="position:relative;top:-50px;" name="blockuser" action="blackEnd/manageWeb/blockuser.php" method="post">
<div class="HotTopic">
    <font style="font-size:36px">เลือกสถานะการตรวจสอบ</font>
</div>
<select style="width:300px;position:relative;top:-40px" id="acceptchoi">
<option value="yes">ยอมรับ</option>
<option value="no">ไม่ยอมรับ</option>
</select>
<div class="HotTopic" style="position:relative;top:-50px">
    <font style="font-size:36px">เลือกการค้นหาผู้ใช้</font>
</div>
<select style="width:300px;position:relative;top:-90px" id="changelist" onChange="chngefunclistaccept()">
<option value="0">รายชื่อทั้งหมด</option>
<option value="1">ค้นหาจากรหัส</option>
<option value="2">ค้นหาจากชื่อ</option>
<option value="3">ค้นหาจากนามสกุล</option>
<option value="4">ค้นหาจากเลขบัตรประชาชน</option>
</select><br/>
<div id="changinlist">
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
</div>
<div id="changinlist2">
</div>
</form>