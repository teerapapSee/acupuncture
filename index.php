<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>ระบบวิเคราะห์โรคตามทฤษฏีการแพทย์แผนจีน</title>
	<link href="css/main.css" rel="stylesheet" type="text/css" />
	<link href="css/TopMenu.css" rel="stylesheet" type="text/css" />  	    
    <link rel="stylesheet" type="text/css" media="all" href="css/imageslider.css">
    <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
    <link rel="shortcut icon" href="images/logoWeb.ico"> 
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">    
	<script src="js/jquery-3.0.0.min.js"></script>
  	<script src="js/jquery.glide.min.js"></script>
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>   
    <script src="blackEnd/index/ajex.js"></script> 
    <script src="js/hexagons.js"></script>
</head>
<body>
<?php 
	error_reporting( error_reporting() & ~E_NOTICE ); 
	session_start();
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
        	<!-- ข่าวสารน่าสนใจ แบบ สไลด์ -->        	
<?php 
				include("blackEnd/index/News.php");
?>
            <!-- End ข่าวสารน่าสนใจ แบบ สไลด์ -->
            <br>
            <!-- ส่วนแสดงหัวข้อล่าสุดของแต่ละห้องสนทนา -->
<?php 
				include("blackEnd/index/Bord.php");
?>
            <!-- End ส่วนแสดงหัวข้อล่าสุดของแต่ละห้องสนทนา -->
            <br>
            <!-- รวมข้อมูลของโรคในบอร์ด หรือโรคอื่นๆที่จะเพิ่มเข้ามา -->
<?php 
				include("blackEnd/index/deseas.php");
?>
            <!-- End รวมข้อมูลของโรคในบอร์ด หรือโรคอื่นๆที่จะเพิ่มเข้ามา -->
            <br>
            <!-- ข่าวสารจากผู้ดูแลระบบ -->
<?php 
				include("blackEnd/index/NewsAdmin.php");
?>    
			<!-- End ข่าวสารจากผู้ดูแลระบบ -->   
           
           
			  
        </div>
        <!-- End ส่วนเนื้อหา -->	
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
