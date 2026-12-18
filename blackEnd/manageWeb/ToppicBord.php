<div class="HotTopic">
    <font style="font-size:48px">จัดการห้องสนทนา</font>
</div>
<div style="text-align:left">
<input type="radio" checked="checked" name="selecteditbord" style="width:20px;height:20px;margin-left:100px" onchange="showAddBord()"/>
<font style="font-size:36px;margin-left:50px;">เพิ่มห้องสนทนา </font><br /><br />
<div style="display:block" id="addbord">
<form name="AddToppicbrod" action="blackEnd/manageWeb/addtoppicbord.php" method="post" >
<input type="text" style="width:300px;margin-left:180px;" name="bordname" placeholder="ใส่ชื่อห้องที่ต้องการ"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogAdd2()">เพิ่มข้อมูล</a>
</form>
</div><br />
<input type="radio" name="selecteditbord" style="width:20px;height:20px;margin-left:100px" onchange="editAddBord();onselectMianbord();"/>
<font style="font-size:36px;margin-left:50px;">แก้ไขชื่อห้องสนทนา </font><br /><br />
<div style="display:none" id="editbord">
<form name="editToppicbord" action="blackEnd/manageWeb/edittoppicbord.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord" onchange="onselectMianbord();" id="selectmainbord">
<?php 
	include("../main/connectdb.php");	
	conndb();
	$bord = "SELECT * FROM  main_brod WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
?>
	<option value="<?php echo($resultBord["main_brodID"]); ?>"><?php echo($resultBord["main_brod_Name"]); ?></option>         	
<?php
	}
?>
</select><br />
<input type="text" style="width:300px;margin-left:180px;" name="editbordtext" id="editbordtext" placeholder="แก้ไขชื่อห้องที่ต้องการ"/>
<br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogEdit2()">แก้ไขข้อมูล</a>
</form>
</div>
<br />
<input type="radio" name="selecteditbord" style="width:20px;height:20px;margin-left:100px" onchange="deletednord()"/>
<font style="font-size:36px;margin-left:50px;">ลบห้องสนทนา </font><br /><br />
<div style="display:none" id="deletedbord">
<form name="deleteToppicbord" method="post" action="blackEnd/manageWeb/deletemainbord.php">
<select style="width:300px;margin-left:180px;" name="selectmainbord">
<?php 
	$bord = "SELECT * FROM  main_brod WHERE visitable = '0'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
?>
	<option value="<?php echo($resultBord["main_brodID"]); ?>"><?php echo($resultBord["main_brod_Name"]); ?></option>         	
<?php
	}
?>
</select><br />
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogDelete2();">ลบข้อมูล</a>
</form>
</div>
</div>