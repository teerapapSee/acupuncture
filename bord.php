<html>
<head>
	<meta charset="utf-8">
	<title></title>
	<link href="css/main.css" rel="stylesheet" type="text/css" />
    <link href="css/brod.css" rel="stylesheet" type="text/css" />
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
if(!isset($_GET["brod"])){						
	header("location:"."index.php");
}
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
            	<?php 
					
						if(!isset($_GET["id"])){
							include("blackEnd/brod/findBrod.php");
						}else {
							include("blackEnd/brod/showBord.php");
						}
					
				?>
                
				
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
