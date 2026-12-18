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
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>
    <script src="js/hexagons.js"></script>
    <?php
	error_reporting( error_reporting() & ~E_NOTICE ); 
@session_start(); 

include("blackEnd/lerning/lern.php");	
	?>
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
			<div id="bander"></div>
    	</div>
        <!-- End ส่วนหัว -->
        <!-- ส่วนเนื้อหา -->
        <div id="content">
        	<div id="contentBord">
            	<div class="HotTopic">
                	<font style="font-size:58px;">จุดฝังเข็มน่ารู้</font>
                </div>
               

<div class="HotTopic"  style="margin-left:250px;">
    <font style="font-size:48px;">เลือกการค้นหาข้อมูล</font>
</div>
<select style="width:300px;" id="changelist" onChange="changelistfinddata(this.value)">
<option value="1">รายชื่อจุดทั้งหมด</option>
<option value="2">ค้นหาจากรหัสจุด</option>
<option value="3">ค้นหาจากชื่อภาษาไทย</option>
<option value="4">ค้นหาจากพินอิน</option>
</select><br/>
<div id="changinlist" >
    <div class="HotTopic" style="margin-left:250px;">
        <font style="font-size:48px;">เลือกข้อมูล</font>
    </div>
    <div id="changinlist2">
        <select style="width:300px;" id="acupuntrue">
        <?php 
        $bord = "SELECT * FROM `acupuncture`";
        $querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
        while($resultBord = mysql_fetch_array($querybord)){
        ?>
        <option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
        <?php		
        }
        ?>
        </select>
     <br/>
    <div id="newTopic" class="fontTopic" style="left:0px;" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
    </div>
	
</div>

                <div id="showdatadesese" style="width:800px;text-align:left">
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
