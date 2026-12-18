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
<font>รหัสกระทู้</font> 

<font style="color:#0C3;position:relative;top:0px">พบข้อมูล</font>

        <input type="text" style="width:300px;position:relative;left:150px" name="toppicnewinput" placeholder="ใส่รหัสกระทู้" value="<?php echo $_GET["id"]; ?>" onchange="deletettextchangebord()"/>
<?php
}else{
?>
<font>รหัสกระทู้</font> 

<font style="color:#F00;position:relative;top:0px">ไม่พบข้อมูล</font>

        <input type="text" style="width:300px;position:relative;left:150px" name="toppicnewinput" placeholder="ใส่รหัสกระทู้" value="" onchange="deletettextchangebord()"/>
<?php
}
?>
