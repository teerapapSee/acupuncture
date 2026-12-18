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
    <link rel="stylesheet" type="text/css" href="css/jodit.min.css">  	
    <link href='http://fonts.googleapis.com/css?family=Lato:100,300,400,700,100italic,300italic,400italic,700italic' rel='stylesheet' type='text/css'>  	
	<link rel="shortcut icon" href="images/logoWeb.ico">
    <script src="js/jquery-3.0.0.min.js"></script>
    <script src="js/lobibox.js"></script>
    <script src="js/warm.js"></script>
    <script src="blackEnd/brod/event.js"></script>
    <script src="js/hexagons.js"></script>
    <script src="blackEnd/brod/jodit.min.js"></script>
   
    <script>
			
			var ckchang1 = true;
			var ckchang2 = true;
			var ckchang3 = true;
			function chang() {
				var partCut = uploadBtn.value.substring(uploadBtn.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang1 = true;
				 		uploadFile.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang1 = false;
						uploadFile.value = "";
					}
			   
			}
			function chang2() {
				var partCut = uploadBtn2.value.substring(uploadBtn2.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
			    var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang2 = true;
				 		uploadFile2.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang2 = false;
						uploadFile2.value = "";
					}
				
			}
			function chang3() {
				var partCut = uploadBtn3.value.substring(uploadBtn3.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang3 = true;
				 		uploadFile3.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang3 = false;
						uploadFile3.value = "";
					}
				
			}
			function submitaddtoppic(){
				contentbordinput.value = jodit.value;
				if(ckchang1&&ckchang2&&ckchang3){
					if(inputnamebord.value!=""){
						if(jodit.value!=""){
							document.addtoppic.submit();
						}else {
							alert("ตรวจสอบการเพิ่มข้อมูลเนื้อหา");
						}					
					}else {
						alert("ตรวจสอบการเพิ่มหัวข้อ");
					}
					
				}else {
					alert("ตรวจสอบไฟล์รูปภาพก่อนอัพโหลด");
				}
				
			}
	</script>
   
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
	if(isset($_SESSION["userID"])){
		if($_SESSION["userID"]==""){
			header("location:"."index.php");
		}
	}else{
		header("location:"."index.php");
	}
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
        	<div id="contentBord">
            <div class="HotTopic">
                	<font style="font-size:48px;">ตั้งกระทู้ใหม่</font>
             </div>
            <form action="blackEnd/brod/uploadnewtioppic.php" method="post" name="addtoppic" enctype="multipart/form-data">
            
            <div class="HotTopic" style="margin-top:-50px;">
                	<font style="font-size:36px;">เลือกห้องสนทนา</font>
             </div>
           		<select style="width:300px;margin-top:-120px" id="topppic" name="selecttoppic">
<?php
                    	$bord = "SELECT * FROM main_brod";
						$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
						while($resultbord = mysql_fetch_array($querybord)){
							if($resultbord["main_brodID"]==$_GET["brod"]){
?>
					<option selected value="<?php echo $resultbord["main_brodID"]; ?>"><?php echo $resultbord["main_brod_Name"]; ?></option>
<?php
							}else{
?>
					<option value="<?php echo $resultbord["main_brodID"]; ?>"><?php echo $resultbord["main_brod_Name"]; ?></option>
<?php
							}
						}
?>
                </select> 
            <div class="HotTopic"  style="margin-top:-50px;">
                	<font style="font-size:36px;">ชื่อกระทู้</font>
            </div>
            	<input type="text" style="width:300px;margin-top:-120px" placeholder="พิมชื่อกระทู้ที่ต้องการ" name="inputnamebord" id="inputnamebord"/>
             <div class="HotTopic"  style="margin-top:-50px;">
                	<font style="font-size:36px;">เนื้อหา</font>               
            </div>
            	<textarea name="jodit" id="jodit" style="width:800px;height:300px"></textarea>
               <script type="text/javascript">
               new Jodit('#jodit', {
        uploader: {
            url: 'jodit-connectors/newcomment.php?action=upload'
        },
        filebrowser: {
            ajax: {
                url: 'jodit-connectors/newcomment.php'
            },
        }
    });
               </script>
               
               <input type="hidden" name="contentbordinput" id="contentbordinput">
                <div class="HotTopic"  style="margin-top:0px;">
                	<font style="font-size:36px;">รูปภาพที่แนบมา</font>               
            	</div>
                
                	<div class="HotTopic"  style="margin-left:200px;margin-top:-150px;">
                		<font style="font-size:36px;">1.</font>               
            		</div>
                	<div style="margin-top:-125px;margin-left:0px">
                		<input id="uploadFile" placeholder="Choose File" disabled="disabled" style="width:200px"/>
						<div class="fileUpload">
    						<span>เลือก</span>
    						<input id="uploadBtn" type="file" class="upload" onChange="chang()" name="fileinput1"/>
						</div>
                	</div>
                	<input type="text" style="width:300px;margin-top:0px" placeholder="เพิ่มคำอธิบาย" name="inputdescrip1"/>
                    
                	<div class="HotTopic"  style="margin-left:200px;margin-top:0px;">
                		<font style="font-size:36px;">2.</font>               
            		</div>
                	<div style="margin-top:-125px;margin-left:0px">
                		<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px"/>
						<div class="fileUpload">
    						<span>เลือก</span>
    						<input id="uploadBtn2" type="file" class="upload" onChange="chang2()" name="fileinput2"/>
						</div>
                	</div>
                	<input type="text" style="width:300px;margin-top:0px" placeholder="เพิ่มคำอธิบาย" name="inputdescrip2"/>
                	<div class="HotTopic"  style="margin-left:200px;margin-top:0px;">
                		<font style="font-size:36px;">3.</font>               
            		</div>
                	<div style="margin-top:-125px;margin-left:0px">
                		<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px"/>
						<div class="fileUpload">
    						<span>เลือก</span>
    						<input id="uploadBtn3" type="file" class="upload" onChange="chang3()" name="fileinput3"/>
						</div>
                	</div>
                    <input type="text" style="width:300px;margin-top:0px" placeholder="เพิ่มคำอธิบาย" name="inputdescrip3" />
                <br/><br/><br/>
                
                <div id="newTopic" class="fontTopic" style="left:-270px;width:200px;height:60px" onClick="submitaddtoppic()">
                	<font style="font-size:40px;position:relative;top:10px;">เพิ่มข้อมูล</font>
                </div>
            
            </form>
           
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
