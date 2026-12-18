<html>
<head>
	<meta charset="utf-8">
	<title></title>
	
    <link href="css/main.css" rel="stylesheet" type="text/css" />
<link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
  
<link href="css/showdatapoit.css" rel="stylesheet" type="text/css" />
<link href="css/jquery.alerts.css" rel="stylesheet" type="text/css" media="screen" /> 
<link rel="shortcut icon" href="images/logoWeb.ico"> 
<script src="js/jquery.js"></script>
<script src="blackEnd/manageWeb/jquery.ui.draggable.js" type="text/javascript"></script>    
<script src="blackEnd/manageWeb/jquery.alerts.js" type="text/javascript"></script>
 <script src="blackEnd/register/register.js"></script>
  <link href="css/lobibox.min.css" rel="stylesheet" type="text/css" /> 
    <link rel="shortcut icon" href="images/icon.ico"> 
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
			<div id="bander"></div>
    	</div>
        <!-- End ส่วนหัว -->
        <!-- ส่วนเนื้อหา -->
        <div id="content">
        	<div id="showdata">
            
            	<div class="HotTopic">
      				<font style="font-size:60px">สมัครสมาชิก</font>
   				</div>
            <form action="blackEnd/register/registerdatabase.php" method="post" name="formsenddata" enctype="multipart/form-data"> 
            <div style="width:800px;text-align:left">
            	<font style="font-size:36px;margin-left:50px;">UERNAME ใช้ในการเข้าสู่ระบบ</font><br/>
               <input type="text" style="width:300px;margin-left:307px"  placeholder="username" name="username" id="username"/><br/>
               <font style="font-size:36px;margin-left:50px;">PASSWORD ใช้ในการเข้าสู่ระบบ</font><br/>
               <input type="password" style="width:300px;margin-left:307px"  placeholder="password" name="password" id="password"/><br/>
               <font style="font-size:36px;margin-left:50px;">ชื่อผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:185px"  placeholder="กรุณากรอกชื่อจริง" name="nameuser"/><br/>
                <font style="font-size:36px;margin-left:50px;">นามสกุลผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:130px"  placeholder="กรุณากรอกนามสกุลจริง" name="lastnameuser"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">ชื่อเล่นผู้ใช้</font>
               <input type="text" style="width:300px;margin-left:150px"  placeholder="กรุณากรอกชื่อจริง" name="nickname"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">รหัสบัตรประชาชน</font>
               <input type="text" style="width:300px;margin-left:70px"  placeholder="กรุณากรอกความจริง" name="idcard" id="idcard" onKeyPress="changidcarddown()"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">วันเกิด</font>
               <input type="date" style="width:300px;margin-left:190px" name="dateuser" id="dateuser"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;">เบอร์ติดต่อ</font>
               <input type="text" style="width:300px;margin-left:143px" placeholder="กรุณากรอกเบอร์โทร" name="tel" id="tel" onKeyPress="changteldown()"/>
               <br/>
                <font style="font-size:36px;margin-left:50px;position:relative;top:-50px">ที่่อยู่</font>
               <textarea style="width:300px;margin-left:210px;height:100px" placeholder="กรุณากรอกที่อยู่" name="address"></textarea> 
               <br/><br/><br/><br/><br/><br/>
               <font style="font-size:36px;margin-left:50px;position:relative;top:-70px">รูปภาพแสดงตน</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn" type="file" class="upload" onChange="chang()" name="toppicnewsimmage"/>
		</div>
        </div><br/>
         <font style="font-size:36px;margin-left:50px;position:relative;top:-150px">สถานะการใช้งาน</font>
         <select style="width:300px;margin-left:90px;position:relative;top:-150px" onChange="changselected(this.value)" name="stateuse" id="stateuse">
         <option value="1">แพทย์จีน</option>
         <option value="2">นักศึกษาแพทย์จีน</option>
         <option value="3" selected>ผู้ใช้ทั่วไป</option>
         </select>
         <div style="position:relative;top:-130px" id="changfollowselect">
         <div id="newTopic" class="fontTopic" style="position:relative;top:0px;left:310px" 
                onclick="senddata()">
                	<font style="font-size:30px;position:relative;top:10px;">สมัครสมาชิก</font>
                </div>
			</div>
         
         </div>
         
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
