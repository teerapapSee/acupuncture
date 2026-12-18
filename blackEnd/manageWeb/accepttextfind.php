<?php
if($_GET["id"]==0){
?>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
<?php
}else if($_GET["id"]==1){
?>
<input type="text"  style="width:300px;position:relative;top:-90px;display:block;margin-left:175px;" placeholder="ใส้่รหัส" name="editbordtext" id="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
<?php
}else if($_GET["id"]==2){
?>
<input type="text"  style="width:300px;position:relative;top:-90px;display:block;margin-left:175px;" placeholder="ใส่ชื่อ" name="editbordtext" id="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
<?php
}else if($_GET["id"]==3){
?>
<input type="text"  style="width:300px;position:relative;top:-90px;display:block;margin-left:175px;" placeholder="ใส่นามสกุล" name="editbordtext" id="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
<?php
}else if($_GET["id"]==4){
?>
<input type="text"  style="width:300px;position:relative;top:-90px;display:block;margin-left:175px;" placeholder="ใส่เลขบัตร" name="editbordtext" id="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-70px;display:block;width:100px;" onclick="chngefunclistaccetpmodel()">ค้นหาข้อมูล</a>
<?php
}
?>