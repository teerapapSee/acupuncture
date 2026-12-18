<html>
<head>
	<meta charset="utf-8">
	<title></title>
	<link href="css/main.css" rel="stylesheet" type="text/css" />
    <link href="css/lerndesese.css" rel="stylesheet" type="text/css" />
    <link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
    <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">     	
	<link rel="shortcut icon" href="images/logoWeb.ico">
    <script src="js/jquery-3.0.0.min.js"></script>
    
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>
    <script src="js/hexagons.js"></script>
    <?php include("blackEnd/lerning/lern.php"); ?>
</head>
 <?php
		function error(){
			header("location:http://www.google.com");
		}
	?>
<body >
<?php 
	error_reporting( error_reporting() & ~E_NOTICE ); 
@session_start(); 
include("blackEnd/main/connectdb.php");	
conndb();
include("blackEnd/main/divUser.php");	
?>
<center>
	<div id="allContent">
    	<!-- ส่วนหัว -->
    	<div id="header">
			<?php 
				include("blackEnd/main/divTopMenu.php");
			?>
			<div id="bander"></div>
    	</div>
        <!-- End ส่วนหัว -->
        <!-- ส่วนเนื้อหา -->
        <div id="content">
        	<div id="contentBord">
            	<div class="HotTopic">
                	<font style="font-size:58px;">โรคภัยน่ารู้</font>
                </div>
                <font style="font-size:48px">เลือกโรคหลัก</font>&nbsp;&nbsp;&nbsp;&nbsp;
                <select style="width:300px" onChange="changsubde(this.value)">
            <?php
			$num = 0;
			$frist = 0;
			$bordName = "SELECT * FROM  main_disease";
			$querybordName =  mysql_query($bordName) or die ("Error Query [".$bordName."]");
			while($resultbordName = mysql_fetch_array($querybordName)){
				if($num==0){
					$frist = $resultbordName["Main_ID"];
				}
			?>
            <option value="<?php echo $resultbordName["Main_ID"]; ?>"><?php echo $resultbordName["Main_Name"]; ?></option>
            <?php
				$num++;
			}
			if($num==0){
			?>
            <option value="0">ไม่พบข้อมูล</option>
            <?php
			}
			?>
                </select>
            <?php
			if($num!=0){
			?>
                <div id="subdelern">
                <font style="font-size:48px">เลือกโรคย่อย</font>&nbsp;&nbsp;&nbsp;&nbsp;
                <select style="width:300px" id="subdeselected">
            <?php
			$num = 0;
			$bordName = "SELECT * FROM  result_disease WHERE Main_ID = '".$frist."' AND noResult = '0'";
			$querybordName =  mysql_query($bordName) or die ("Error Query [".$bordName."]");
			while($resultbordName = mysql_fetch_array($querybordName)){
			?>
            <option value="<?php echo $resultbordName["Result_ID"]; ?>"><?php echo $resultbordName["Result_Name"]; ?></option>
            <?php
				$num++;
			}
			if($num==0){
			?>
            <option value="0">ไม่พบข้อมูล</option>
            <?php
			}
			?>
                </select><br/><br/><br/>
             <?php
			 if($num!=0){
				 if(!isset($_GET["iddesesforview"])){
				 if(isset($_SESSION["userID"])){
					if($_SESSION["userID"]==""){
						?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
					}else{
						$DataUser = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."'";
						$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
						while($resultDataUser = mysql_fetch_array($queryDataUser)){	
							if($resultDataUser["state"]=='doctor'||$resultDataUser["state"]=='student'){
								$menuDoctor2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
								$queryMenuDoctor2 =  mysql_query($menuDoctor2) or die ("Error Query [".$menuDoctor2."]");
								while($resultMenuDoctor2 = mysql_fetch_array($queryMenuDoctor2)){
									if($resultMenuDoctor2["state_allow"]=='yes'){
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(1)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}else{
										?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}
								}
							}else if($resultDataUser["state"]=='admin'){
								if(isset($_GET["id"])){
									if($_GET["id"]==1){
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(1)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}else{
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}
								}else {
								?>
                                <font style="font-size:38px;">ข้อมูลไม่ถูกต้อง</font>
                                <?php
								}
							}else{
								?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                <?php
							}
						}
						
					}
				}else{
					?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
				}
				}else{
			 ?>
             <div id="newTopic" class="fontTopic" style="left:0px;" onClick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
             <?php
			 }
			 
			 }
              ?>  </div>
			<?php
			 
			}
			?><br/>	
            <div id="showdatadesese" style="width:800px;text-align:left">
            <?php
			if(isset($_GET["iddesesforview"])){				
	$result_name = "SELECT * FROM  result_disease INNER JOIN main_disease ON result_disease.Main_ID = main_disease.Main_ID 
	INNER JOIN description_result_user ON result_disease.Result_ID = description_result_user.Result_ID WHERE result_disease.Result_ID = '".$_GET["iddesesforview"]."'";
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
    
			}
			?>
            </div>
            </div>            
        </div>
        <br>
        <!-- ส่วนของท้ายเว็บ -->
        <div id="footer" style="margin-bottom:0px;">
<?php 
				include("blackEnd/main/footer.php");
?>
        </div>   
        <!-- End ส่วนของท้ายเว็บ -->  
    </div>
</center>
</body>
</html>
