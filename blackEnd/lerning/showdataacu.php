<?php
include("../main/connectdb.php");
conndb();
	$result_name = "SELECT * FROM acupuncture WHERE AcupunctureID = '".$_GET["id"]."'";
	$Query_result_name =  mysql_query($result_name) or die ("Error Query [".$result_name."]");
	while($result = mysql_fetch_array($Query_result_name)){
?>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">รหัสจุด</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["PassName"]); ?></font><br>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ชื่อจุดคำอ่านไทย</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["name"]); ?></font><br>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ชื่อจุดคำอ่านอังกฤษ (พินอิน)</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["EngName"]); ?></font><br>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ตำแหน่งจุดฝังเข็ม</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["position"]); ?></font><br>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ข้อบ่งใช้</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["TermsofUse"]); ?></font><br>
<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">วิธีการแทง</font><br>
<font  style="font-size:28px;margin-left:230px;"><?php echo($result["method"]); ?></font><br>
<?php
	}	
?>