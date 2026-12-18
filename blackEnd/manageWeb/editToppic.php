<form name="editToppicNews" method="post" enctype="multipart/form-data" action="blackEnd/manageWeb/editnews.php">
<?php
	include("../main/connectdb.php");	
	conndb();
	$news1 = "SELECT * FROM news_images WHERE news_imagesID = '".$_GET["id"]."'";
	$querynews1 =  mysql_query($news1) or die ("Error Query [".$news1."]");
	while($resultnews1 = mysql_fetch_array($querynews1)){
?>
	<input type="hidden" value="<?php echo($resultnews1["imageName"]); ?>" name="imnews"/>
	<input type="hidden" value="<?php echo($resultnews1["news_imagesID"]); ?>" name="idnews"/>
	<div class="formNews">
    	<font>หัวข้อข่าว</font> 
       <input type="text" style="width:300px" value="<?php echo($resultnews1["NeswToppic"]); ?>" name="toppicnewinput"  placeholder="ใส่หัวข้อข่าว"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px">คำอธิบายข่าว</font> 
    	<input type="text" style="width:300px" value="<?php echo($resultnews1["NewsDescription"]); ?>"
         name="toppicnewsdescription" placeholder="ใส่คำอธิบาย"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:85px">ไฟล์รูปภาพ</font> 
    	<input id="uploadFile" placeholder="<?php echo($resultnews1["imageName"]); ?>" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn" type="file" class="upload" onchange="chang2()" name="toppicnewsimmage"/>
		</div>
   	</div>
    <br>
	<div class="formNews">
    	<font style="margin-right:105px">เชื่อมไปยังรหัสบอร์ด</font>
        
		<div id="formID" style="margin-top:-50px;">
			<input type="text" style="width:300px;margin-left:205px;" value="<?php echo($resultnews1["bordID"]); ?>" name="passbordnewsadd" placeholder="ใส่รหัสบอร์ด" onchange="textchange2();"/>
		</div>
		 <br />
        <a class="submit" id="AddToppicNewsA" onclick="sendckbordedit();" style="margin-left:205px;"/>ตรวจสอบบอร์ด</a>	
<?php	
}
?>
	<br />
    <br />
    <br />
	</div>
	<a class="submit" id="editToppicNewsA" onclick="dialogEdit()"/>แก้ไขข้อมูล</a>
</form>