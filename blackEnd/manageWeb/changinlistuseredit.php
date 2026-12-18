<?php
if($_GET["id"]==1){
?>
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<select style="width:300px;position:relative;top:-80px" id="userid" name="userid">
<?php 
include("../main/connectdb.php");	
conndb();
$ckuser = false;
$bord = "SELECT * FROM `user` WHERE user_ID LIKE '%".$_GET["finddata"]."%' AND visitable = '0'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
	$ckuser = true;
?>
<option value="<?php echo $resultBord["user_ID"];  ?>"><?php echo ($resultBord["name"]."&nbsp;&nbsp;&nbsp;".$resultBord["last_names"]); ?></option>
<?php		
}
if($ckuser){
?>
</select>
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituserfunc()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
}else if($_GET["id"]==2){
?>
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<select style="width:300px;position:relative;top:-80px" id="userid" name="userid">
<?php 
include("../main/connectdb.php");	
conndb();
$ckuser = false;
$bord = "SELECT * FROM `user` WHERE name LIKE '%".$_GET["finddata"]."%' AND visitable = '0'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
	$ckuser = true;
?>
<option value="<?php echo $resultBord["user_ID"];  ?>"><?php echo ($resultBord["name"]."&nbsp;&nbsp;&nbsp;".$resultBord["last_names"]); ?></option>
<?php		
}
if($ckuser){
?>
</select>
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituserfunc()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
}else if($_GET["id"]==3){
?>
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<select style="width:300px;position:relative;top:-80px" id="userid" name="userid">
<?php 
include("../main/connectdb.php");	
conndb();
$ckuser = false;
$bord = "SELECT * FROM `user` WHERE last_names LIKE '%".$_GET["finddata"]."%' AND visitable = '0'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
	$ckuser = true;
?>
<option value="<?php echo $resultBord["user_ID"];  ?>"><?php echo ($resultBord["name"]."&nbsp;&nbsp;&nbsp;".$resultBord["last_names"]); ?></option>
<?php		
}
if($ckuser){
?>
</select>
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituserfunc()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
}else if($_GET["id"]==4){
?>
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<select style="width:300px;position:relative;top:-80px" id="userid"  name="userid">
<?php 
include("../main/connectdb.php");	
conndb();
$ckuser = false;
$bord = "SELECT * FROM `user` WHERE ID_card LIKE '%".$_GET["finddata"]."%' AND visitable = '0'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
	$ckuser = true;
?>
<option value="<?php echo $resultBord["user_ID"];  ?>"><?php echo ($resultBord["name"]."&nbsp;&nbsp;&nbsp;".$resultBord["last_names"]); ?></option>
<?php		
}
if($ckuser){
?>
</select>
<br/>
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituserfunc()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
} 
?>
