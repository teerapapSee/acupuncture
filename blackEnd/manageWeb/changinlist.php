<?php
if($_GET["id"]==1){
?>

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
</div><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a>
<?php
}else if($_GET["id"]==2){
?>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:175px;" placeholder="ใส้่รหัสของจุด" 
name="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-20px;display:block;width:100px;" 
onclick="chngefunclist3()">ค้นหาข้อมูล</a>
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
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a></div>
<?php
}else if($_GET["id"]==3){
?>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:175px;" placeholder="ใส่ชื่อภาษาไทย" name="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-20px;display:block;width:100px;" 
onclick="chngefunclist3()">ค้นหาข้อมูล</a>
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
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a></div>
<?php
}else if($_GET["id"]==4){
?>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:175px;" placeholder="ใส้่ชื่อภาษาอังกฤษ" name="editbordtext"/><br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-20px;display:block;width:100px;" onclick="chngefunclist3()">ค้นหาข้อมูล</a>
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
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a></div>
<?php
} 
?>
