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
                	<font style="font-size:30px;position:relative;top:10px;"><a href="" style="text-decoration:none">
                    คู่มือการใช้งานโปรแกรม</a></font>
                </div>
             <br/><br/>
				<iframe src="loadmodel.php" width="1000" height="800" scrolling="no"></iframe>            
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
