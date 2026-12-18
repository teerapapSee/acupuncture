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
$bord = "SELECT * FROM user INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.user_ID LIKE '%".$_GET["finddata"]."%' AND user.visitable = '0' AND image_doctor_confirm.state_allow = '".$_GET["acceptchoi"]."'";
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
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituseracceptmodelfunc2()">แก้ไขข้อมูล</a>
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
$bord = "SELECT * FROM user INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.name LIKE '%".$_GET["finddata"]."%' AND user.visitable = '0' AND image_doctor_confirm.state_allow = '".$_GET["acceptchoi"]."'";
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
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituseracceptmodelfunc2()">แก้ไขข้อมูล</a>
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
$bord = "SELECT * FROM user INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.last_names LIKE '%".$_GET["finddata"]."%' AND user.visitable = '0' AND image_doctor_confirm.state_allow = '".$_GET["acceptchoi"]."'";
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
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituseracceptmodelfunc2()">แก้ไขข้อมูล</a>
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
$bord = "SELECT * FROM user INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.ID_card LIKE '%".$_GET["finddata"]."%' AND user.visitable = '0' AND image_doctor_confirm.state_allow = '".$_GET["acceptchoi"]."'";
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
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituseracceptmodelfunc2()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
}else if($_GET["id"]==0){
?>
<div class="HotTopic" style="position:relative;top:-40px">
    <font style="font-size:36px;">เลือกข้อมูลที่ต้องการแก้ไข</font>
</div>
<select style="width:300px;position:relative;top:-80px" id="userid"  name="userid">
<?php 
include("../main/connectdb.php");	
conndb();
$ckuser = false;
$bord = "SELECT * FROM user INNER JOIN image_doctor_confirm ON user.user_ID = image_doctor_confirm.userID WHERE user.visitable = '0' AND image_doctor_confirm.state_allow = '".$_GET["acceptchoi"]."'";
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
<a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edituseracceptmodelfunc2()">แก้ไขข้อมูล</a>
<?php
	}else{
?>
<option value="">ไม่พบข้อมูล</option></select>
<?php
	}
}
?>
