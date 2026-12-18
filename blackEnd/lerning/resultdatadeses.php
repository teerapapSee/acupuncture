<?php
if($_GET["idselect"]==1){
	
?>
<?php
	
	include("../main/connectdb.php");
	conndb();
?>


<?php
	$result_name = "SELECT * FROM  result_disease INNER JOIN main_disease ON result_disease.Main_ID = main_disease.Main_ID 
	INNER JOIN description_result_doctor ON result_disease.Result_ID = description_result_doctor.Result_ID WHERE result_disease.Result_ID = '".$_GET["iddesese"]."'";
	$Query_result_name =  mysql_query($result_name) or die ("Error Query [".$result_name."]");
	while($result = mysql_fetch_array($Query_result_name)){
?>			<!-- เป็นการตรวจสอบว่า ในคำถามที่ผ่านมาได้มีการเก็บค่าตัวแปร sumstring ที่รวมอาการที่ใช้เป็นคำถามไว้ -->

				
           		 	<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">โรคกลุ่มหลัก</font><br>
                    <font  style="font-size:28px;margin-left:230px;"><?php echo($result["Main_Name"]); ?></font><br>
            		<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">โรคย่อย</font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["Result_Name"]); ?></font><br>
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">อาการทางคลินิค</font><br>
                    <font style="font-size:28px;margin-left:230px;">
					<?php 
					$srtresult = "";
					$result_name2 = "SELECT * FROM `symptom` WHERE Result_ID = '".$result["Result_ID"]."'";
					$Query_result_name2 =  mysql_query($result_name2) or die ("Error Query [".$result_name2."]");
					while($result2 = mysql_fetch_array($Query_result_name2)){
						$srtresult .= $result2["Symptom_Name"]." ";
					}
					
					echo $srtresult; ?>
                    </font><br>
                    
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">หลักการวินิจฉัย </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["diagnose"]); ?></font><br>
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">วิธีการรักษา </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["treatment"]); ?></font><br>
                    
                     <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ตำหรับยาที่ใช้ </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["drug"]); ?></font><br>
                    
                    
                    
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">จุดฝังเข็มหลัก</font><br>
                    <font style="font-size:28px;margin-left:230px;">
					<?php 
					$srtresult = "";
					$result_name2 = "SELECT * FROM disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  WHERE disease_acupuncture.Main_ID = '".$result["Main_ID"]."'";
					$Query_result_name2 =  mysql_query($result_name2) or die ("Error Query [".$result_name2."]");
					$numnum = 0;
					while($result2 = mysql_fetch_array($Query_result_name2)){
						$srtresult .= $result2["name"]." ";
						$numnum++;
					}
					if($numnum!=0){
						echo $srtresult;
					}else{
						echo("ไม่ระบุ");
					}
					 ?>
                    </font><br>
                    
                    
                    
                     <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">จุดฝังเข็มเสริมที่ใช้กับโรคย่อย</font><br>
                    <font style="font-size:28px;margin-left:230px;">
					<?php 
					$srtresult = "";
					$result_name2 = "SELECT * FROM sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  WHERE sup_disease_acupuncture.Result_ID = '".$result["Result_ID"]."'";
					$numnum = 0;
					$Query_result_name2 =  mysql_query($result_name2) or die ("Error Query [".$result_name2."]");
					while($result2 = mysql_fetch_array($Query_result_name2)){
						$srtresult .= $result2["name"]." ";
						$numnum++;
					}
					if($numnum!=0){
						echo $srtresult;
					}else{
						echo("ไม่ระบุ");
					}
					?>
                    </font><br>
                    
                    
                    
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">คำอธิบายเพิ่มเติม </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["besicdescript"]); ?></font><br>
<?php
		 
	}
?>        






<?php
}else if($_GET["idselect"]==2){
?>
<?php
	
	include("../main/connectdb.php");
	conndb();
?>

<?php
	$result_name = "SELECT * FROM  result_disease INNER JOIN main_disease ON result_disease.Main_ID = main_disease.Main_ID 
	INNER JOIN description_result_user ON result_disease.Result_ID = description_result_user.Result_ID WHERE result_disease.Result_ID = '".$_GET["iddesese"]."'";
	$Query_result_name =  mysql_query($result_name) or die ("Error Query [".$result_name."]");
	while($result = mysql_fetch_array($Query_result_name)){
?>			<!-- เป็นการตรวจสอบว่า ในคำถามที่ผ่านมาได้มีการเก็บค่าตัวแปร sumstring ที่รวมอาการที่ใช้เป็นคำถามไว้ -->

				
           		 	<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">โรคกลุ่มหลัก</font><br>
                    <font  style="font-size:28px;margin-left:230px;"><?php echo($result["Main_Name"]); ?></font><br>
            		<img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">โรคย่อย</font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["Result_Name"]); ?></font><br>
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">อาการทางคลินิค</font><br>
                    <font style="font-size:28px;margin-left:230px;">
					<?php 
					$srtresult = "";
					$result_name2 = "SELECT * FROM `symptom` WHERE Result_ID = '".$result["Result_ID"]."' AND extra = '0'";
					$Query_result_name2 =  mysql_query($result_name2) or die ("Error Query [".$result_name2."]");
					while($result2 = mysql_fetch_array($Query_result_name2)){
						$srtresult .= $result2["Symptom_Name"]." ";
					}
					
					echo $srtresult; ?>
                    </font><br>
                    
                    
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">หลักการวินิจฉัย </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["diagnose"]); ?></font><br>
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">วิธีการรักษา </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["treatment"]); ?></font><br>
                    
                     <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">ตำหรับยาที่ใช้ </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["drug"]); ?></font><br>
                    
                    <img src="images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;margin-left:100px;"><font style="font-size:36px;margin-left:50px;">คำอธิบายเพิ่มเติม </font><br>
                    <font style="font-size:28px;margin-left:230px;"><?php echo($result["besicdescript"]); ?></font><br>
<?php
		 
	}
?>        

<?php
}
?>