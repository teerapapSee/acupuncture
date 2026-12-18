<div class="HotTopic">
    <font style="font-size:48px">แก้ไขข้อมูลจุดฝังเข็ม</font>
</div>
<form style="position:relative;top:-50px;">
<div class="HotTopic">
    <font style="font-size:36px">เลือกการค้นหาข้อมูล</font>
</div>
<select style="width:300px;position:relative;top:-40px" id="changelist" onChange="chngefunclist()">
<option value="1">รายชื่อจุดทั้งหมด</option>
<option value="2">ค้นหาจากรหัสจุด</option>
<option value="3">ค้นหาจากชื่อภาษาไทย</option>
<option value="4">ค้นหาจากชื่อภาษาอังกฤษ</option>
</select><br/>
<div id="changinlist">
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<div id="changinlist2">
<select style="width:300px;position:relative;top:-80px" id="acupuntrue">
<?php 
include("../main/connectdb.php");	
conndb();
$bord = "SELECT * FROM `acupuncture`";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
?>
<option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
<?php		
}
?>
</select>
</div>
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a>
</div>
</form>