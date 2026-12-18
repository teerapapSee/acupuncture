<?php
include("../main/connectdb.php");	
	conndb();
$subbord = "SELECT * FROM  brod WHERE brodID = '".$_GET["id"]."' AND vsitable = '0'";
$querysubbord =  mysql_query($subbord) or die ("Error Query [".$subbord."]");
$count = false;
while($resultsubBord = mysql_fetch_array($querysubbord)){
		$count = true;
}
if($count){
?>
<br/>
<font style="margin-left:255px;color:#0C3;position:relative;top:-8px">พบข้อมูล</font>
<input type="text" style="width:300px;margin-left:205px;" name="passbordnewsadd" value="<?php echo $_GET["id"]; ?>" onChange="textchange2();" placeholder="ใส่รหัสบอร์ด"/>
<?php
}else{
?>
<br/>
<font style="margin-left:255px;color:#F00;position:relative;top:-8px">ไม่พบข้อมูล</font>
<input type="text" style="width:300px;margin-left:205px;" name="passbordnewsadd" value="" onChange="textchange2();" placeholder="ใส่รหัสบอร์ด"/>
<?php
}
?>
