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
    <script src="js/hexagons.js"></script>
    
    
    <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
        	
	<link rel="shortcut icon" href="images/icon.ico">
  
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>
   
</head>
<body>
<?php error_reporting( error_reporting() & ~E_NOTICE ); 
	session_start();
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
            <div id="findTopic" class="fontTopic" style="left:0px;">
                	<font style="font-size:30px;position:relative;top:10px;"><a href="คู่มือสมบูรณ์.pdf" style="text-decoration:none">
                    คู่มือการใช้งานโปรแกรม</a></font>
                </div>
             <br/><br/>
				<iframe src="loadmodel.php" width="1000" height="800" scrolling="no"></iframe>
                      <div style="width:800px;word-wrap:break-word;margin-left:0px;text-align:left">
                      <font style="margin-left:100px;font-size:36px;">***หมายเหตุ มีจุดฝังเข็มบางจุดที่ไม่สามารถแสดงบนแบบจำลองได้เพราะเนื่องจากเป็นจุดซ้อนเร้นและอยู่มุมอับซึ่งจะแสดงข้อมูลในรูปแบบภาพแทน โดยมีรายชื่อจุดดังนี้</font><br/>
                      <font style="margin-left:250px;font-size:36px">Ren.1&nbsp;&nbsp;Hui Yin&nbsp;&nbsp;(ฮุ่ยอิน)</font><br/>
                       <font style="margin-left:250px;font-size:36px">Du.28&nbsp;&nbsp;Yin Jiao&nbsp;&nbsp;(อินเจียว)</font><br/>
                       <font style="margin-left:250px;font-size:36px">K.1&nbsp;&nbsp;Yong quan&nbsp;&nbsp;(หย่งเฉวียน)</font><br/>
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
