<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="../../js/jquery-3.0.0.min.js"></script>
<script type="text/javascript" src="analyze.js"></script>
</head>
<link href="../../css/analyze.css" rel="stylesheet" type="text/css" />
<body>

<?php
	error_reporting( error_reporting() & ~E_NOTICE );
	include("../main/connectdb.php");
	conndb();
?>

<div style="width:800px;padding:20px 20px 20px 20px;">
<div class="scrollCss" style="width:770px;height:770px;overflow-x:hidden;overflow-y:auto;word-wrap:break-word;">
<?php
	$result_name = "SELECT * FROM  result_disease WHERE Result_ID = '".$_POST["Aswer"]."'";
	$Query_result_name =  mysql_query($result_name) or die ("Error Query [".$result_name."]");
	while($result = mysql_fetch_array($Query_result_name)){
		 $result_data = "SELECT * FROM  description_result_doctor WHERE Result_ID = '".$_POST["Aswer"]."'";
		 $Query_result_data =  mysql_query($result_data) or die ("Error Query [".$result_data."]");
		 while($resultData = mysql_fetch_array($Query_result_data)){
?>			<!-- เป็นการตรวจสอบว่า ในคำถามที่ผ่านมาได้มีการเก็บค่าตัวแปร sumstring ที่รวมอาการที่ใช้เป็นคำถามไว้ -->
<?php
				if($_POST["sumstring"]!=""){
					$selected = explode(",",$_POST["sumstring"]);
					$numselected = count($selected);					
					isset($_POST["ck"]) ? $numck = count($_POST["ck"]) : $numck = 0;
					$sumsyndom = $numselected+$numck;
					$allsysdom = "SELECT * FROM symptom WHERE Result_ID = '".$_POST["Aswer"]."'";
		 			$Query_allsysdom =  mysql_query($allsysdom) or die ("Error Query [".$allsysdom."]");
					$AllSumSyndom = 0;
					$Allsymptom = "";
					while($resultAllsysdom = mysql_fetch_array($Query_allsysdom)){
						$Allsymptom.= $resultAllsysdom["Symptom_Name"]." ";
						$AllSumSyndom++;
		 			}
					$percent = round(($sumsyndom/$AllSumSyndom)*100);
?>
           		 	<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">โรคที่คุณมีโอกาสที่จะเป็นคือ</font><br>
                    <font class="resultname"><?php echo($result["Result_Name"]); ?></font><br>
            		<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อัตราส่วนร้อยละของอาการผู้ป่วยที่ตรงกับทฤษฏี</font><br>
                    <font class="resultname"><?php echo($percent.""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อยู่ในกลุ่ม</font><br>
                    
<?php				
					$maingoup = "SELECT * FROM main_disease WHERE Main_ID = '".$_POST["Main_ID"]."'";
		 			$Query_maingoup =  mysql_query($maingoup) or die ("Error Query [".$maingoup."]");
					while($resultMaingoup = mysql_fetch_array($Query_maingoup)){
?>					
						<font class="resultname"><?php echo($resultMaingoup["Main_Name"].""); ?></font><br>
                        
<?php
		 			}
?>				<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">คำนิยามเพิ่มเติม</font><br>
				  <font class="resultname"><?php echo($resultData["besicdescript"].""); ?></font><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อาการทางคลินิก</font><br>
				  <font class="resultname"><?php echo($Allsymptom.""); ?></font><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">หลักการวินิจฉัย</font><br>
                  <font class="resultname"><?php echo($resultData["diagnose"].""); ?></font><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">หลักการรักษา</font><br>
                  <font class="resultname"><?php echo($resultData["treatment"].""); ?></font><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">ตำหรับยาที่ใช้</font><br>
                  <font class="resultname"><?php echo($resultData["drug"].""); ?></font><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">จุดฝังเข็มที่ใช้รักษา</font><br>
<?php 			$poit = "(";
				  $acupuncture = "SELECT * FROM acupuncture INNER JOIN disease_acupuncture ON acupuncture.AcupunctureID = disease_acupuncture.AcupunctureID INNER JOIN main_disease ON disease_acupuncture.Main_ID = main_disease.Main_ID WHERE main_disease.Main_ID = '".$_POST["Main_ID"]."'";
				  $Query_acupuncture =  mysql_query($acupuncture) or die ("Error Query [".$acupuncture."]");
				  $sumacupuncture = "";
				  while($resultAcupuncture = mysql_fetch_array($Query_acupuncture)){
				 			$sumacupuncture.=  "<font class=\"resultname\">".$resultAcupuncture["PassName"]." ".$resultAcupuncture["EngName"]." (".$resultAcupuncture["name"].")</font><br/>"; 
							$poit.= $resultAcupuncture["AcupunctureID"]."|";
 				  }
				  $poit .= "),(";
				  
?>
				  <?php 
				  if($sumacupuncture!=""){
					   echo($sumacupuncture."");
				  }else{
					   echo("<font class=\"resultname\">ไม่ระบุ</font><br/>");
				  }
				  ?>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">จุดฝังเข็มที่ใช้เสริมตามอาการ</font><br>
<?php			
				  
				   $increasePoit = "";
				    $supacupuncture = "SELECT * FROM acupuncture INNER JOIN sup_disease_acupuncture ON acupuncture.AcupunctureID = sup_disease_acupuncture.AcupunctureID INNER JOIN result_disease ON sup_disease_acupuncture.Result_ID = result_disease.Result_ID WHERE result_disease.Result_ID = '".$_POST["Aswer"]."'";
				  	$Query_supacupuncture =  mysql_query($supacupuncture) or die ("Error Query [".$supacupuncture."]");
				   while($resultsupacupuncture = mysql_fetch_array($Query_supacupuncture)){
				 			$increasePoit.=  "<font class=\"resultname\">".$resultsupacupuncture["PassName"]." ".$resultsupacupuncture["EngName"]." (".$resultsupacupuncture["name"].")</font><br/>"; 
							
							$poit.= $resultsupacupuncture["AcupunctureID"]."|";
							
 				   }
				   if($numck!=0){
					    for($i = 0;$i<count($_POST["ck"]);$i++){
							$increaseAcupuncture = "SELECT * FROM acupuncture INNER JOIN symptom_acupuncture ON acupuncture.AcupunctureID = symptom_acupuncture.AcupunctureID INNER JOIN symptom ON symptom_acupuncture.Symptom_ID = symptom.Symptom_ID WHERE symptom.Symptom_ID = '".$_POST["ck"][$i]."'";
				   			$Query_increaseAcupuncture =  mysql_query($increaseAcupuncture) or die ("Error Query [".$increaseAcupuncture."]");
				  			while($resultincreaseAcupuncture = mysql_fetch_array($Query_increaseAcupuncture)){
				 				$increasePoit.=  "<font class=\"resultname\">".$resultincreaseAcupuncture["PassName"]." ".$resultincreaseAcupuncture["EngName"]." (".$resultincreaseAcupuncture["name"].")</font><br/> "; 								
								$slicedata = explode(",",$poit);
								$i2 = 0;
								$ckData = "false";
								while($i2<count($slicedata)-1){
									if($resultincreaseAcupuncture["AcupunctureID"].""==$slicedata[$i2].""){
										$ckData = "true";
										break;								
									}else{
										$i2++;
									}
								}
								if($ckData=="false"){
									$poit.= $resultincreaseAcupuncture["AcupunctureID"]."|";
								}	
														
 				  			}
							
						}
						if($increasePoit==""){
							$increasePoit = "<font class=\"resultname\">ไม่มีจุดเสริมที่ใช้</font><br/>";							
						}
				   		
				   }else if($numck==0&&$increasePoit==""){
				   		$increasePoit = "<font class=\"resultname\">ไม่มีจุดเสริมที่ใช้</font><br/>";	
												
				   }
				   $poit .= ")";
?>
				  <?php echo($increasePoit.""); ?><br><br><br>
                   <div class="questionSelect" onClick="callblackPoit('<?php echo($_POST["Main_ID"].",".$_POST["Aswer"].",".$poit.""); ?>');showmodel();" style="margin-left:180px;width:200px"><font style="font-size:28px;">แบบจำลองการฝังเข็ม</font> </div>
				  <!-- เป็นการตรวจสอบว่า ในคำถามที่ผ่านมาไม่ได้มีการเก็บค่าตัวแปร sumstring -->
<?php
				}else{
					isset($_POST["ck"]) ? $numck = count($_POST["ck"]) : $numck = 0;
					$allsysdom = "SELECT * FROM symptom WHERE Result_ID = '".$_POST["Aswer"]."'";
		 			$Query_allsysdom =  mysql_query($allsysdom) or die ("Error Query [".$allsysdom."]");
					$AllSumSyndom = 0;
					$Allsymptom = "";
		 			while($resultAllsysdom = mysql_fetch_array($Query_allsysdom)){
						$Allsymptom.= $resultAllsysdom["Symptom_Name"]." ";
						$AllSumSyndom++;
		 			}
					$percent = round(($numck/$AllSumSyndom)*100);
?>
					<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">โรคที่คุณมีโอกาสที่จะเป็นคือ</font><br>
                    <font class="resultname"><?php echo($result["Result_Name"]); ?></font><br>
            		<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อัตราส่วนร้อยละของอาการผู้ป่วยที่ตรงกับทฤษฏี </font><br>
                    <font class="resultname"><?php echo($percent.""); ?></font>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อยู่ในกลุ่ม</font><br>
<?php			
					$maingoup = "SELECT * FROM main_disease WHERE Main_ID = '".$_POST["Main_ID"]."'";
		 			$Query_maingoup =  mysql_query($maingoup) or die ("Error Query [".$maingoup."]");
					while($resultMaingoup = mysql_fetch_array($Query_maingoup)){
?>					
						<font class="resultname"><?php echo($resultMaingoup["Main_Name"].""); ?></font><br>
<?php
		 			}
?>
					<img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">คำนิยามเพิ่มเติม</font><br>
                    <font class="resultname"><?php echo($resultData["besicdescript"].""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">อาการทางคลินิก</font><br>
 				    <font class="resultname"><?php echo($Allsymptom.""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">หลักการวินิจฉัย</font><br>
                    <font class="resultname"><?php echo($resultData["diagnose"].""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">หลักการรักษา</font><br>
                    <font class="resultname"><?php echo($resultData["treatment"].""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">ตำหรับยาที่ใช้</font><br>
                    <font class="resultname"><?php echo($resultData["drug"].""); ?></font><br>
                    <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">จุดฝังเข็มที่ใช้รักษา</font><br>
<?php 			$poit = "(";
				 $acupuncture = "SELECT * FROM acupuncture INNER JOIN disease_acupuncture ON acupuncture.AcupunctureID = disease_acupuncture.AcupunctureID INNER JOIN main_disease ON disease_acupuncture.Main_ID = main_disease.Main_ID WHERE main_disease.Main_ID = '".$_POST["Main_ID"]."'";
				  $Query_acupuncture =  mysql_query($acupuncture) or die ("Error Query [".$acupuncture."]");
				  $sumacupuncture = "";
				  while($resultAcupuncture = mysql_fetch_array($Query_acupuncture)){
				 			$sumacupuncture.=  "<font class=\"resultname\">".$resultAcupuncture["PassName"]." ".$resultAcupuncture["EngName"]." (".$resultAcupuncture["name"].")</font><br/>";  ;
							
							$poit.= $resultAcupuncture["AcupunctureID"]."|";
 				  }
				  $poit .= "),(";
?>
				  <?php
				   if($sumacupuncture!=""){
					   echo($sumacupuncture."");
				  }else{
					   echo("<font class=\"resultname\">ไม่ระบุุ</font><br/>");
				  }
				  ?><br>
                  <img src="../../images/iconFontLine.png" width="80px" height="80px" style="position:relative;top:20px;"><font class="resultTopic">จุดฝังเข็มที่ใช้เสริมตามอาการ</font><br>
<?php			
				   $increasePoit = "";
				    $supacupuncture = "SELECT * FROM acupuncture INNER JOIN sup_disease_acupuncture ON acupuncture.AcupunctureID = sup_disease_acupuncture.AcupunctureID INNER JOIN result_disease ON sup_disease_acupuncture.Result_ID = result_disease.Result_ID WHERE result_disease.Result_ID = '".$_POST["Aswer"]."'";
				  	$Query_supacupuncture =  mysql_query($supacupuncture) or die ("Error Query [".$supacupuncture."]");
				   while($resultsupacupuncture = mysql_fetch_array($Query_supacupuncture)){
				 			$increasePoit.=  "<font class=\"resultname\">".$resultsupacupuncture["PassName"]." ".$resultsupacupuncture["EngName"]." (".$resultsupacupuncture["name"].")</font><br/>"; 
							
							$poit.= $resultsupacupuncture["AcupunctureID"]."|";
							
 				   }
				   if($numck!=0){
					    for($i = 0;$i<count($_POST["ck"]);$i++){
							$increaseAcupuncture = "SELECT * FROM acupuncture INNER JOIN symptom_acupuncture ON acupuncture.AcupunctureID = symptom_acupuncture.AcupunctureID INNER JOIN symptom ON symptom_acupuncture.Symptom_ID = symptom.Symptom_ID WHERE symptom.Symptom_ID = ".$_POST["ck"][$i];
				   			$Query_increaseAcupuncture =  mysql_query($increaseAcupuncture) or die ("Error Query [".$increaseAcupuncture."]");
				  			while($resultincreaseAcupuncture = mysql_fetch_array($Query_increaseAcupuncture)){
				 				$increasePoit.=  "<font class=\"resultname\">".$resultincreaseAcupuncture["PassName"]." ".$resultincreaseAcupuncture["EngName"]." (".$resultincreaseAcupuncture["name"].")</font><br/>"; 
								
								$slicedata = explode(",",$poit);
								$i2 = 0;
								$ckData = "false";
								while($i2<count($slicedata)-1){
									if($resultincreaseAcupuncture["AcupunctureID"].""==$slicedata[$i2].""){
										$ckData = "true";
										break;								
									}else{
										$i2++;
									}
								}
								if($ckData=="false"){
									$poit.= $resultincreaseAcupuncture["AcupunctureID"]."|";
								}		
 				  			}
								
						}
						if($increasePoit==""){
							$increasePoit = "<font class=\"resultname\">ไม่มีจุดเสริมที่ใช้</font><br/>";
						}
				   		
				   }else if($numck!=0&&$increasePoit==""){
				   		$increasePoit = "<font class=\"resultname\">ไม่มีจุดเสริมที่ใช้</font><br/>";
						
				   }
				   $poit .= ")";
?>
				  <?php echo($increasePoit.""); ?><br><br><br>
                   <div class="questionSelect" onClick="callblackPoit('<?php echo($_POST["Main_ID"].",".$_POST["Aswer"].",".$poit.""); ?>');showmodel();" style="margin-left:180px;width:200px"><font style="font-size:28px;">แบบจำลองการฝังเข็ม</font> </div>
<?php				
				}
		 }
	}
?>			
<div class="force-overflow"></div>                      							
</div>
</div>


</body>
</html>
