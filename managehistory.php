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
	if(isset($_SESSION["userID"])){
		if($_SESSION["userID"]==""){
			header("location:"."index.php");
		}else{
			include("blackEnd/main/divUser.php");			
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
      				<font style="font-size:60px">แก้ไขประวัติส่วนตัว</font>
   				</div>
            <form action="blackEnd/register/registerdatabaseupdate.php" method="post" name="formsenddata" enctype="multipart/form-data"> 
            <div style="width:800px;text-align:left">
            <?php
			$DataUser = "SELECT * FROM `user` INNER JOIN user_image ON user.user_ID = user_image.userID INNER JOIN login ON user.user_ID = login.user_ID WHERE user.user_ID = '".$_SESSION["userID"]."'";
			$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
			while($resultDataUser = mysql_fetch_array($queryDataUser)){	
			
			?>
            	<input type="hidden" value="<?php echo $resultDataUser["user_ID"]; ?>" name="id" />
            	<input type="hidden" value="<?php echo $resultDataUser["state"]; ?>" name="state" />
            	<font style="font-size:36px;margin-left:50px;">UERNAME ใช้ในการเข้าสู่ระบบ</font><br/>
               <input type="text" style="width:300px;margin-left:307px"  placeholder="username" name="username" id="username"
               value="<?php echo $resultDataUser["username"]; ?>"
               /><br/>
               <font style="font-size:36px;margin-left:50px;">PASSWORD ใช้ในการเข้าสู่ระบบ</font><br/>
               <input type="password" style="width:300px;margin-left:307px"  placeholder="password" name="password" id="password"
                value="<?php echo $resultDataUser["password"]; ?>"/><br/>
               <font style="font-size:36px;margin-left:50px;">ชื่อผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:185px"  placeholder="กรุณากรอกชื่อจริง" name="nameuser"
                value="<?php echo $resultDataUser["name"]; ?>"/><br/>
                <font style="font-size:36px;margin-left:50px;">นามสกุลผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:130px"  placeholder="กรุณากรอกนามสกุลจริง" name="lastnameuser"
                value="<?php echo $resultDataUser["last_names"]; ?>"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">ชื่อเล่นผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:150px"  placeholder="กรุณากรอกชื่อจริง" name="nickname"
                value="<?php echo $resultDataUser["Nickname"]; ?>"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">รหัสบัตรประชาชน</font>
               <input type="text" style="width:300px;margin-left:70px"  placeholder="กรุณากรอกความจริง" name="idcard" id="idcard" 
                value="<?php echo $resultDataUser["ID_card"]; ?>" onKeyPress="changidcarddown()"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">วันเกิด</font>
               <input type="date" style="width:300px;margin-left:190px" name="dateuser" id="dateuser"
                value="<?php echo $resultDataUser["Bday"]; ?>"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">เบอร์ติดต่อ</font>
               <input type="text" style="width:300px;margin-left:143px" placeholder="กรุณากรอกเบอร์โทร" name="tel" id="tel" onKeyPress="changteldown()"
                value="<?php echo $resultDataUser["Tel"]; ?>"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;position:relative;top:-50px">ที่่อยู่</font>
               <textarea style="width:300px;margin-left:210px;height:100px" placeholder="กรุณากรอกที่อยู่" name="address"
                ><?php echo $resultDataUser["Address"]; ?></textarea> 
               <br/><br/><br/><br/><br/><br/>
               <font style="font-size:36px;margin-left:50px;position:relative;top:-70px">รูปภาพแสดงตน</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile" placeholder="Choose File" disabled="disabled" style="width:200px" value="<?php echo $resultDataUser["imageName"]; ?>"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn" type="file" class="upload" onChange="chang212()" name="toppicnewsimmage"/>
		</div>
        </div><br/>
         <?php
		 if($resultDataUser["state"]=='doctor'){
			 $DataUser2 = "SELECT * FROM `image_doctor_confirm` WHERE userID = '".$_SESSION["userID"]."'";
			$queryDataUser2 =  mysql_query($DataUser2) or die ("Error Query [".$DataUser2."]");
			while($resultDataUser2 = mysql_fetch_array($queryDataUser2)){	
		?>
         <div style="position:relative;top:-130px" id="changfollowselect">
         <font style="font-size:36px;margin-left:50px;position:relative;top:0px">บัตรประชาชน</font> 
               <div style="margin-left:310px;position:relative;top:-70px">
    	<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px" value="<?php echo $resultDataUser2["Im_IDcrad_name"]; ?>"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn2" type="file" class="upload" onChange="chang22()" name="toppicnewsimmage2"/>
		</div>
        </div><br/><font style="font-size:36px;margin-left:50px;position:relative;top:-70px">ใบประกอบโรคศิลป์</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px" value="<?php echo $resultDataUser2["Im_confirm_name"]; ?>"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn3" type="file" class="upload" onChange="chang32()" name="toppicnewsimmage3"/>
		</div>
        </div>
         <div id="newTopic" class="fontTopic" style="position:relative;top:-100px;left:310px" 
                onclick="senddata3()">
                	<font style="font-size:30px;position:relative;top:10px;">แก้ไขข้อมูล</font>
                </div>
			</div>
         
         </div>
        <?php 
			}
		 }else  if($resultDataUser["state"]=='student'){
		 $DataUser2 = "SELECT * FROM `image_doctor_confirm` WHERE userID = '".$_SESSION["userID"]."'";
			$queryDataUser2 =  mysql_query($DataUser2) or die ("Error Query [".$DataUser2."]");
			while($resultDataUser2 = mysql_fetch_array($queryDataUser2)){	
		?>
         <div style="position:relative;top:-130px" id="changfollowselect">
         <font style="font-size:36px;margin-left:50px;position:relative;top:0px">บัตรประชาชน</font> 
               <div style="margin-left:310px;position:relative;top:-70px">
    	<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px" value="<?php echo $resultDataUser2["Im_IDcrad_name"]; ?>"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn2" type="file" class="upload" onChange="chang22()" name="toppicnewsimmage2"/>
		</div>
        </div><br/><font style="font-size:36px;margin-left:50px;position:relative;top:-70px">บัตรนักศึกษา</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px" value="<?php echo $resultDataUser2["Im_confirm_name"]; ?>"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn3" type="file" class="upload" onChange="chang32()" name="toppicnewsimmage3"/>
		</div>
        </div>
         <div id="newTopic" class="fontTopic" style="position:relative;top:-100px;left:310px" 
                onclick="senddata3()">
                	<font style="font-size:30px;position:relative;top:10px;">แก้ไขข้อมูล</font>
                </div>
			</div>
         
         </div>
        <?php 
			}
		 }else{
		 ?>
         <div style="position:relative;top:-130px" id="changfollowselect">
         <div id="newTopic" class="fontTopic" style="position:relative;top:0px;left:310px" 
                onclick="senddata2()">
                	<font style="font-size:30px;position:relative;top:10px;">แก้ไขข้อมูล</font>
                </div>
			</div>
         
         </div>
         <?php
		 }
		 ?>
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
