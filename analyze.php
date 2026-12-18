<html>
<head>
	<meta charset="utf-8">
	<title></title>
	<link href="css/main.css" rel="stylesheet" type="text/css" />
    <link href="css/analyze.css" rel="stylesheet" type="text/css" />
	<link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">   	
	<link rel="shortcut icon" href="images/logoWeb.ico">
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="blackEnd/analize/Onchange.js"></script>
    
    <script src="js/hexagons.js"></script>
<?php 
error_reporting( error_reporting() & ~E_NOTICE ); 
	session_start();
 ?> 
</head>
<body>
<?php 
	
	include("blackEnd/main/connectdb.php");	
	conndb();
	if(isset($_SESSION["userID"])){
		if($_SESSION["userID"]==""){
			header("location:"."index.php");
		}else{
			$DataUser = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."'";
			$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
			while($resultDataUser = mysql_fetch_array($queryDataUser)){	
				if($resultDataUser["state"]=='doctor'||$resultDataUser["state"]=='student'){
					$menuDoctor2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
					$queryMenuDoctor2 =  mysql_query($menuDoctor2) or die ("Error Query [".$menuDoctor2."]");
					while($resultMenuDoctor2 = mysql_fetch_array($queryMenuDoctor2)){
						if($resultMenuDoctor2["state_allow"]=='yes'){
							include("blackEnd/main/divUser.php");
						}else{
							header("location:"."index.php");
						}
					}
				}else if($resultDataUser["state"]=='admin'){
					include("blackEnd/main/divUser.php");
				}else{
					header("location:"."index.php");
				}
			}
			
		}
	}else{
		header("location:"."index.php");
	}
	include("blackEnd/analize/ajex.php");
?>
<center>
	<div id="allContent">
    	<!-- ส่วนหัว -->
    	<div id="header">
			<?php 
				include("blackEnd/main/divTopMenu.php");
			?>
			<div id="bander">
            </div>
    	</div>
        <!-- End ส่วนหัว -->
        <!-- ส่วนเนื้อหา -->
        <div id="content">
        	<div id="showSuggest">
            	<div class="HotTopic">
                	<font>การใช้งานระบบวิเคราะห์โรค</font>
                </div> 
                <br>
                   <img src="images/2.png">
                <br/><br/><br/>
                <div style="text-align:left;width:800px">
                 <font style="margin-left:200px;font-size:36px">ขั้นตอนการใช้งานมีดังนี้</font>  <br/>
                  <font style="margin-left:200px;font-size:36px">1. เลือกกลุ่มโรคใหญ่ กลุ่มโรคใหญ่หมายถึงกลุ่มของโรคที่อยู่เฉพาะส่วนใดส่วนหนึ่งของร่างกายหรือมีลักษณะที่เหมือนกันและจัดเข้าพวกเดียวกัน</font>  <br/>
                  <font style="margin-left:200px;font-size:36px">2. เลือกกลุ่มโรคหลัก กลุ่มโรคหลักหมายถึงโรคที่ทางศาสตร์ทางการแพทย์แผนจีนได้ให้นิยามไว้และประกอบด้วยโรคย่อยอื่กๆอีกที่แบ่งมาจากโรคหลัก เช่นโรคไข้หวัดแพทย์แผนปัจจุบันจะไม่ได้จำแนกลึกมากมาย แต่ศาสตร์การแพทย์แผนจีนนี้ได้จำแนกออกถึง 5 ประเภทด้วยกัน ระบบวิเคราะห์โรคคือระบบที่ใช้จำแนกอาการของผู้ป่วยเพื่อระบุถึงโรคย่อยที่ตรงกัน</font>
		<font style="margin-left:200px;font-size:36px">3. ตัวเลือกของอาการของโรค ให้ทำการเลือกตัวเลือกที่ตรงกับคำถาม ซึ่งเลือกได้เพียง 1 ตัวเลือก และจะมีคำถามต่อไปทำเช่นนี้ไปเรื่อยๆ จนเข้าสู่หน้าระบุอาการที่เหลือ</font>                
</div>
<br/><br/>
                <img src="images/4.png">
 <br/><br/><br/>
                <div style="text-align:left;width:800px">
                 <font style="margin-left:200px;font-size:36px">4. เลือกอาการที่ตนเองมีอาการ โดยยังไม่ได้ตอบคำถามก่อนหน้าที่ผ่านมา โดยสามารถเลือกได้มากกว่า 1 รายการ</font>  <br/>
<font style="margin-left:200px;font-size:36px">5. เมื่อกรอกข้อมูลเรียบร้อยกดยืนยันเพื่อตรวจสอบข้อมูลที่ตรงกัน</font>
                              
</div>                        
                
                <div id="divOkButton" onClick="showAnalize();">
                	<font style="font-size:28px">รับทราบวิธีการใช้งาน</font>
                </div>                 
            </div>            
        </div><div id="showContentAnlze">
            	<div class="HotTopic">
                	<font style="font-size:48px;margin-top:50px">ระบบวิเคราะห์โรคตามทฤษฏีการแพทย์แผนจีน</font>
                </div> 
                <div id="formInput">
                	<div id="formName">
                    	<font>เลือกกลุ่มอาการของโรคที่ต้องการ</font>
                        <br><br>
                        <font>เลือกกลุ่มโรคที่ต้องการ</font>
                    </div>
                	<div id="formSelect">
                    	<form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF'])?>">
                    		<span id="MainGroup">
                            	<select id="MainGroupSelect">
                        			<option>>>เลือกกลุ่มอาการ<<</option>
                        		</select>
                            </span>
                        	<br><br>
                            <span id="Desease">
                        		<select id="DeseaseSelect">
                        			<option>>>เลือกกลุ่มโรค<<</option>
                        		</select>
                            </span>
                    	</form>                        
                    </div>                	
                </div>
                <br><br>
                <div id="divQuestion">
                	<div id="videoIntro">
                    	<img src="images/vdoIntro.png">
                    </div>                     
                   <div id="question">
                        <script src="blackEnd/analize/select.js"></script>                                                        							
                   </div>
                   <div id="showResult"> 
                   		   <iframe id="iframe_target" name="iframe_target" width="800px" height="800" scrolling="no"></iframe>
                   </div>
                   <div id="notResult" style="display:none">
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
