<?php
if($_GET["id"]==2){
	?>
    <select style="width:300px;position:relative;top:-80px" id="acupuntrue">
<?php 
include("../main/connectdb.php");	
conndb();
$num = 0;
$bord = "SELECT * FROM `acupuncture` WHERE PassName LIKE '%".$_GET["findtoedit"]."%' OR PassName LIKE '%".strtolower($_GET["findtoedit"])."%'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
?>
<option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
<?php	
	$num++;	
}
if($num==0){
?>
<option>ไม่มีข้อมูล</option></select>
<?php
}else{
?>
</select><br/><a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a>
<?php
}
?>

    <?php
}else if($_GET["id"]==3){
	?>
    <select style="width:300px;position:relative;top:-80px" id="acupuntrue">
<?php 
include("../main/connectdb.php");	
conndb();
$num = 0;
$bord = "SELECT * FROM `acupuncture` WHERE name LIKE '%".$_GET["findtoedit"]."%'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
?>
<option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
<?php		
	$num++;
}
if($num==0){
?>
<option>ไม่มีข้อมูล</option></select>
<?php
}else{
?>
</select><br/><a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a>
<?php
}
?>

    <?php
}else if($_GET["id"]==4){
	?>
    <select style="width:300px;position:relative;top:-80px" id="acupuntrue">
<?php 
include("../main/connectdb.php");	
conndb();
$num=0;
$bord = "SELECT * FROM `acupuncture` WHERE EngName LIKE '%".$_GET["findtoedit"]."%' OR EngName LIKE '%".strtolower($_GET["findtoedit"])."%'";
$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
while($resultBord = mysql_fetch_array($querybord)){
?>
<option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
<?php
	$num++;		
}
if($num==0){
?>
<option>ไม่มีข้อมูล</option></select>
<?php
}else{
?>
</select><br/><a class="submit" style="margin-left:200px;margin-left:180px;position:relative;top:-60px" onclick="edipoittoinput()">แก้ไขข้อมูล</a>
<?php
}
?>

    <?php
}
?>