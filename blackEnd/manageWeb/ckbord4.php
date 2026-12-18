<?php
include("../main/connectdb.php");	
	conndb();
$subbord = "SELECT * FROM  comment_bord WHERE commentID = '".$_GET["id"]."' AND visitable = '0'";
$querysubbord =  mysql_query($subbord) or die ("Error Query [".$subbord."]");
$count = false;
while($resultsubBord = mysql_fetch_array($querysubbord)){
		$count = true;
}
if($count){
?>
<font>รหัสความคิดเห็น</font> 

<font style="color:#0C3;position:relative;left:-60px">พบข้อมูล</font>

        <input type="text" style="width:300px;position:relative;left:200px" name="toppicnewinput" placeholder="ใส่รหัสคอมเม้นท์" value="<?php echo $_GET["id"]; ?>" onchange="deletettextchangebord2()"/>
<?php
}else{
?>
<font>รหัสความคิดเห็น</font> 

<font style="color:#F00;position:relative;left:-60px">ไม่พบข้อมูล</font>

        <input type="text" style="width:300px;position:relative;left:200px" name="toppicnewinput" placeholder="ใส่รหัสคอมเม้นท์"
         value="" onchange="deletettextchangebord2()"/>
<?php
}
?>
