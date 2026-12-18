<?php
if($_GET["id"]==2){
	?>
    <br /><br />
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
</select><br/>
    <div id="newTopic" class="fontTopic" style="left:0px;position:relative;top:-70px" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
<?php
}
?>

    <?php
}else if($_GET["id"]==3){
	?>
     <br /><br />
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
</select><br/>
    <div id="newTopic" class="fontTopic" style="left:0px;position:relative;top:-70px" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
<?php
}
?>

    <?php
}else if($_GET["id"]==4){
	?>
     <br /><br />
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
</select><br/>
    <div id="newTopic" class="fontTopic" style="left:0px;position:relative;top:-70px" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
<?php
}
?>

    <?php
}
?>