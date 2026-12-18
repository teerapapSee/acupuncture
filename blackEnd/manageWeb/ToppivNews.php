<?php if($_GET["id"]=='1'){
	include("../main/connectdb.php");	
	conndb();
	$numnews = 0;
	$news = "SELECT * FROM news_images";
	$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
	while($resultnews = mysql_fetch_array($querynews)){
		$numnews++;
	}
	if($numnews<8){
?>
<div class="HotTopic">
	<font style="font-size:48px">เพิ่มหัวข้อข่าว</font>
</div>
<form name="AddToppicNews" action="blackEnd/manageWeb/addnews.php" method="post" enctype="multipart/form-data">
	<div class="formNews">
    	<font>หัวข้อข่าว</font> 
        <input type="text" style="width:300px" name="toppicnewinput" placeholder="ใส่หัวข้อข่าว"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:57px">คำอธิบายข่าว</font> 
    	<input type="text" style="width:300px" name="toppicnewsdescription" placeholder="ใส่คำอธิบาย"/>
    </div>
	<div class="formNews">
    	<font style="margin-right:85px">ไฟล์รูปภาพ</font> 
    	<input id="uploadFile" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn" type="file" class="upload" onchange="chang()" name="toppicnewsimmage"/>
		</div>
   	</div>
    <br>
	<div class="formNews"  >
    	<font style="margin-right:105px">เชื่อมไปยังรหัสบอร์ด</font>
		
		
       
		<div id="formID" style="margin-top:-50px;">
			<input type="text" style="width:300px;margin-left:205px;" name="passbordnewsadd" placeholder="ใส่รหัสบอร์ด"/>
		</div>
        
        <br />
        <a class="submit" id="AddToppicNewsA" onclick="sendckbord();" style="margin-left:205px;"/>ตรวจสอบบอร์ด</a>		
	</div>
    <br />
    <br />
    <br />
    <a class="submit" id="AddToppicNewsA" onclick="dialogAdd();"/>เพิ่มข้อมูล</a>	
</form>
<?php
	}else{
?>
<div class="HotTopic">
	<font style="font-size:48px">เพิ่มหัวข้อข่าวไม่ได้จร้า หัวข้อเต็มแล้ว<br/> ลองลบข่าวก่อนสิ</font>
</div>
<?php
	}
}else if($_GET["id"]=='2'){
?>
<div class="HotTopic">
	<font style="font-size:48px">แก้ไขหัวข้อข่าว</font>
</div>
<div id="editNews">
	<div class="formNews">
    	<font>เลือกหัวข้อข่าว</font> 
        <select style="width:300px;position:relative;left:-50px" id="toppicID">
        <?php 
			include("../main/connectdb.php");	
			conndb();
			$news = "SELECT * FROM news_images";
			$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
			while($resultnews = mysql_fetch_array($querynews)){
		?>
			<option value="<?php echo($resultnews["news_imagesID"]); ?>"><?php echo($resultnews["NeswToppic"]); ?></option>
        <?php
			}
		?>
		</select><br /><br />
        <a class="submit" style="margin-left:200px" onclick="sendEditNews(toppicID.value);">แก้ไข</a>
    </div>
</div>
<?php
}else if($_GET["id"]=='3'){
?>
<div class="HotTopic">
	<font style="font-size:48px">ลบหัวข้อข่าว</font>
</div>
<div id="editNews">
	<div class="formNews">
    	<form action="blackEnd/manageWeb/deletenews.php" name="deleteToppicNews" method="post">
        <font>เลือกหัวข้อข่าว</font>         
        <select style="width:300px;position:relative;left:-50px" id="toppicID" name="selectToppic">
        <?php 
			include("../main/connectdb.php");	
			conndb();
			$news = "SELECT * FROM news_images";
			$querynews =  mysql_query($news) or die ("Error Query [".$news."]");
			while($resultnews = mysql_fetch_array($querynews)){
		?>
			<option value="<?php echo($resultnews["news_imagesID"]); ?>"><?php echo($resultnews["NeswToppic"]); ?></option>
        <?php
			}
		?>
		</select><br /><br />        
        <a class="submit" style="margin-left:200px" onclick="dialogDelete();">ลบข้อมูล</a>
        </form>
    </div>
</div>
<?php
}
?>



