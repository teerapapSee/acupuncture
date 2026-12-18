<html>
<head>
	<meta charset="utf-8">
	<title></title>
	<link href="css/main.css" rel="stylesheet" type="text/css" />
    <link href="css/showdatapoit.css" rel="stylesheet" type="text/css" />
    <link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
    <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">     	
	<link rel="shortcut icon" href="images/logoWeb.ico">
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>
    <script src="blackEnd/brod/event.js"></script>
    <script src="js/hexagons.js"></script>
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
if(isset($_GET["id"])){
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
			<div id="bander"></div>
    	</div>
        <!-- End ส่วนหัว -->
        <!-- ส่วนเนื้อหา -->
        <div id="content">
        	<div id="showdata">
            
            	<div class="HotTopic">
      				<font style="font-size:60px"><?php 
					$poitname = "SELECT * FROM acupuncture WHERE AcupunctureID = '".$_GET["id"]."'";
					$querypoitname =  mysql_query($poitname) or die ("Error Query [".$poitname."]");
					while($resultpoitname = mysql_fetch_array($querypoitname)){	
						echo $resultpoitname["name"];
					}
					
					?></font>
   				</div> 
                <div style="width:800px;text-align:left">
                <?php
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
			</div>
            <br/><br/><br/>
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
