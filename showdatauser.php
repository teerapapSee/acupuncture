<html>
<head>
	<meta charset="utf-8">
	<title></title>
	
    <link href="css/main.css" rel="stylesheet" type="text/css" />
<link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
  
<link href="css/showdatapoit.css" rel="stylesheet" type="text/css" />
<link href="css/jquery.alerts.css" rel="stylesheet" type="text/css" media="screen" /> 
<link rel="shortcut icon" href="images/icon.ico"> 
<script src="js/jquery.js"></script>
<script src="blackEnd/manageWeb/jquery.ui.draggable.js" type="text/javascript"></script>    
<script src="blackEnd/manageWeb/jquery.alerts.js" type="text/javascript"></script>
 <script src="blackEnd/register/register.js"></script>
  <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
   <link rel="shortcut icon" href="images/logoWeb.ico"> 
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">    
	<script src="js/jquery-3.0.0.min.js"></script>
  	<script src="js/jquery.glide.min.js"></script>
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>   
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
	session_start();
	include("blackEnd/main/connectdb.php");	
	conndb();
	include("blackEnd/main/divUser.php");
	if(!isset($_GET["id"])){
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
      				<font style="font-size:60px">ข้อมูลส่วนตัว</font>
   				</div>
               
            <form  method="post" name="formsenddata" enctype="multipart/form-data"> 
            <div style="width:800px;text-align:left">
            
            <?php
			$DataUser = "SELECT * FROM `user` INNER JOIN user_image ON user.user_ID = user_image.userID INNER JOIN login ON user.user_ID = login.user_ID WHERE user.user_ID = '".$_GET["id"]."'";
			$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
			while($resultDataUser = mysql_fetch_array($queryDataUser)){	
			
			?>
            	
            	 <div>
                <img src="imagesUser/<?php echo $resultDataUser["imageName"]; ?>" style="max-width:300px;max-height:300px">
                </div>
               <font style="font-size:36px;margin-left:50px;">ชื่อผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:185px"  placeholder="กรุณากรอกชื่อจริง" name="nameuser" disabled
                value="<?php echo $resultDataUser["name"]; ?>"/><br/>
                <font style="font-size:36px;margin-left:50px;">นามสกุลผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:130px"  placeholder="กรุณากรอกนามสกุลจริง" name="lastnameuser" disabled
                value="<?php echo $resultDataUser["last_names"]; ?>"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">ชื่อเล่นผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:150px"  placeholder="กรุณากรอกชื่อจริง" name="nickname" disabled
                value="<?php echo $resultDataUser["Nickname"]; ?>"/>
               <br/>             
                <font style="font-size:36px;margin-left:50px;">วันเกิด</font>
               <input type="date" style="width:300px;margin-left:190px" name="dateuser" id="dateuser" disabled
                value="<?php echo $resultDataUser["Bday"]; ?>"/>
               <br/>               
           <?php
			}
		  ?>    
       		</form>
            <br/><br/><br/>
            </div>            
        </div>
        <br/>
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
