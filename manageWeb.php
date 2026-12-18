<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
<link href="css/main.css" rel="stylesheet" type="text/css" />
<link href="css/TopMenu.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="css/font-awesome.css">
<link rel="stylesheet" type="text/css" href="css/hexagons.min.css">   
<link rel="stylesheet" type="text/css" href="css/managepage.css">  
<link href="css/jquery.alerts.css" rel="stylesheet" type="text/css" media="screen" /> 
<link rel="shortcut icon" href="images/logoWeb.ico"> 
<script src="js/jquery.js"></script>
<script src="blackEnd/manageWeb/jquery.ui.draggable.js" type="text/javascript"></script>    
<script src="blackEnd/manageWeb/jquery.alerts.js" type="text/javascript"></script>
<script src="js/jquery.glide.min.js"></script>
<script src="js/hexagons.js"></script>
<script src="blackEnd/manageWeb/managejs.js"></script>
</head>
<body>
<?php 
	error_reporting( error_reporting() & ~E_NOTICE ); 
	session_start();
	include("blackEnd/main/connectdb.php");	
	conndb();
	if(isset($_SESSION["userID"])){
		if($_SESSION["userID"]==""){
			header("location:"."index.php");
		}else{
			$bord = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."' AND visitable = '0'";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			while($resultBord = mysql_fetch_array($querybord)){
				if($resultBord["state"]=='admin'){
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
        	<div id="manage">
            	<div class="HotTopic">
      				<font>จัดการเว็บไซต์</font>
    			</div>  
            	<div id="LefeDiv">
                	<div class="seletor"  style="display:block">
                    	<div class="selectCircle" id="m1" onClick="m1()">-</div>
                        <div class="nameselect">ข่าวที่น่าสนใจ</div>
                    </div>
                    <div id="subm1" style="display:block">                    	
                    	<div class="subselect" id="insubm11">
                    		จัดการหัวข้อข่าว
                    	</div>                        
                    </div>                    
                    <div class="seletor"  style="display:block">
                    	<div class="selectCircle" id="m2" onClick="m2()">+</div>
                        <div class="nameselect">เว็บบอร์ด</div>
                    </div>
                    <div id="subm2" style="display:none">
                    	<div class="subselect" id="insubm21">
                    		จัดการห้องสนทนา
                    	</div>
                        <div class="subselect" id="insubm22">
                    		จัดการสิ่งที่ไม่เหมาะสม
                    	</div>                         
                    </div>       
                    <div class="seletor"  style="display:block">
                    	<div class="selectCircle" id="m3" onClick="m3()">+</div>
                        <div class="nameselect">ทบทวนความรู้</div>
                    </div>
                    <div id="subm3" style="display:none">
                    	<div class="subselect" id="insubm33">
                    		เพิ่มข้อมูล
                    	</div>
                    	<div class="subselect" id="insubm31">
                    		แก้ไขข้อมูล
                    	</div>   
                        <div class="subselect" id="insubm32">
                    		ลบข้อมูล
                    	</div>                                                                
                    </div>  
                    
                    
                    <div class="seletor"  style="display:block">
                    	<div class="selectCircle" id="m4" onClick="m4()">+</div>
                        <div class="nameselect">ข้อมูลจุดฝังเข็ม</div>
                    </div>
                     <div id="subm4" style="display:none">
                    	
                    	<div class="subselect" id="insubm4">
                    		แก้ไขข้อมูล
                    	</div>   
                                                                                   
                    </div>
                    <div class="seletor"  style="display:block">
                    	<div class="selectCircle" id="m5" onClick="m5()">+</div>
                        <div class="nameselect">ผู้ใช้ระบบ</div>
                    </div>
                    <div id="subm5" style="display:none">
                    	
                    	<div class="subselect" id="insubm51">
                    		บล็อคการใช้งาน
                    	</div> 
                       <div class="subselect" id="insubm52">
                    		แก้ไขข้อมูลผู้ใช้
                    	</div>   
                        <div class="subselect" id="insubm53">
                    		อนุมัติการใช้งานแบบจำลอง
                    	</div>                                                         
                    </div>
                </div>
                <div id="RightDiv">		
                		<?php include("blackEnd/manageWeb/ToppivNewsButton.php"); ?>                    
                </div>
            </div>            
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