<div class="HotTopic">
    <font style="font-size:48px;position:relative;top:50px;">บล็อคการใช้งานของผู้ใช้</font>
</div>
<form style="position:relative;top:-50px;" name="blockuser" action="blackEnd/manageWeb/blockuser.php" method="post">
<div class="HotTopic">
    <font style="font-size:36px">เลือกการค้นหาผู้ใช้</font>
</div>
<select style="width:300px;position:relative;top:-40px" id="changelist" onChange="chngefunclistblockuser()">
<option value="1">ค้นหาจากรหัส</option>
<option value="2">ค้นหาจากชื่อ</option>
<option value="3">ค้นหาจากนามสกุล</option>
<option value="4">ค้นหาจากเลขบัตรประชาชน</option>
</select><br/>
<div id="changinlist">
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:180px;" placeholder="ใส้่รหัส" name="editbordtext" id="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-20px;display:block;width:100px;" onclick="chngefunclistblockuser2()">ค้นหาข้อมูล</a>
<div id="changinlist2">
</div>
</div>
</form>