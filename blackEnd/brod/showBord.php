<?php
	$bord = "SELECT * FROM brod INNER JOIN main_brod ON brod.mainBrodID = main_brod.main_brodID WHERE brod.brodID = '".$_GET["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultbord = mysql_fetch_array($querybord)){
?>
		<div id="hirachyBord">
        <a name="hirachyBord"></a>
        <?php 
			if(strlen($resultbord["main_brod_Name"])>60){
				
				if(strlen($resultbord["topicName"])>60){
		?>
        <div class="fontTop" >
		<font ><?php echo(substr($resultbord["main_brod_Name"],0,51)."...");  ?></font>
    	</div>
        <div>
        <font style="position:relative;top:-10px;">=></font>
    	</div>
        <div class="fontTop">
        <font><?php echo(substr($resultbord["topicName"],0,51)."..."); ?></font>
		</div>
		<?php
								
				}else {
		?>
        <div class="fontTop" >
		<font class="fontTop"><?php echo(substr($resultbord["main_brod_Name"],0,51)."...");  ?></font>
        </div>
        <div>
    		<font  style="position:relative;top:-10px;">=></font>
            </div>
            <div class="fontTop">
    		<font class="fontTop"><?php echo($resultbord["topicName"]); ?></font>
            </div>
		<?php
					 
				}
			}else {
				
				if(strlen($resultbord["topicName"])>60){
					?>
                    <div class="fontTop" >
		<font class="fontTop"><?php echo($resultbord["main_brod_Name"]);   ?></font>
        </div>
        <div>
    		<font  style="position:relative;top:-10px;">=></font>
            </div>
            <div class="fontTop">
    		<font class="fontTop"><?php echo(substr($resultbord["topicName"],0,51)."..."); ?></font>
            </div>
		<?php
								
				}else {
						?>
                        <div class="fontTop" >
		<font class="fontTop"><?php echo($resultbord["main_brod_Name"]);   ?></font>
        </div>
        <div>
    		<font  style="position:relative;top:-10px;">=></font>
            </div>
            <div class="fontTop">
    		<font class="fontTop"><?php echo($resultbord["topicName"]);  ?></font>
            </div>
		<?php
					
				}
			}
		?>
			
		</div>
<?php		
	}	
?>
	<br />
	<br />
<?php
	$bordContent = "SELECT * FROM brod  INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE brod.brodID = '".$_GET["id"]."'";
	$querybordContent =  mysql_query($bordContent) or die ("Error Query [".$bordContent."]");
	while($resultbordContent = mysql_fetch_array($querybordContent)){
?>
<script type="text/javascript">
function showIm(){
	Im.style.display = "inline-block";
	Data.style.display = "none";
}
function showData(){
	Im.style.display = "none";
	Data.style.display = "inline-block";
}
</script>
	<div class="bordContent">
		<div class="imUse" id="Im" onmouseover="showData();">
        <img src="./imagesUser/<?php echo($resultbordContent["imageName"]); ?>" width="100px" height="100px"/>
        </div>
        <div class="dimUse" id="Data" onmouseout="showIm();" onClick="window.top.open('./showdatauser.php?id=<?php echo($resultbordContent["userID"]); ?>','_self',false);">
        	<font>ดูโปรไฟล์</font>
        </div>
		<div class="autor">
    		<font>เขียนโดย&nbsp;:&nbsp;คุณ
				<?php echo($resultbordContent["name"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php echo($resultbordContent["last_names"]); ?>
        	</font>
        	<br />
        	<font>เขียนเมื่อวันที่&nbsp;:&nbsp;
				<?php echo($resultbordContent["date"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;เวลา&nbsp;:&nbsp;<?php echo($resultbordContent["time"]); ?>
            </font>
            <br />
        	<font>สถานะ&nbsp;:&nbsp;
			<?php 
				if($resultbordContent["state"]=="admin"){
					echo("ผู้ดูแลระบบ");
				}else if($resultbordContent["state"]=="doctor"){
					echo("แพทย์จีน");
				}else if($resultbordContent["state"]=="student"){
					echo("นักศึกษาแพทย์จีน");
				}else if($resultbordContent["state"]=="user"){
					echo("ผู้ใช้ทั่วไป");
				}
			?></font>
            <?php
            if($resultbordContent["state"]=="doctor"||$resultbordContent["state"]=="student"){
					$menuDoctor21 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$resultbordContent["userID"]."'";
					$queryMenuDoctor21 =  mysql_query($menuDoctor21) or die ("Error Query [".$menuDoctor21."]");
					while($resultMenuDoctor21 = mysql_fetch_array($queryMenuDoctor21)){
						if($resultMenuDoctor21["state_allow"]=='yes'){
			?>
            <br />
        	<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยืนยันแล้ว
            </font>
            <?php
						}else{
			?>
             <br />
        	<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยังไม่ยืนยัน
            </font>
            <?php
						}
					}
			
			}
			?>
		</div>
    	<br />    	
        <div class="contentTopic">
    		<font>รหัสกระทู้&nbsp;:&nbsp;
				<?php echo($resultbordContent["brodID"]); ?>
            </font>
    	</div>
        <div class="contentTopic">
    		<font>หัวข้อ&nbsp;:&nbsp;
				<?php echo($resultbordContent["topicName"]); ?>
            </font>
    	</div>
   	 	<br />
    	<div class="contentOfBrod">
    		<font>
				<?php echo($resultbordContent["content"]); ?>
            </font>
    	</div>
    	<br />
     <?php 
		$bordImC="SELECT COUNT(imageID) FROM  brod_image  WHERE brodID = '".$resultbordContent["brodID"]."'";
		$querybordImC =  mysql_query($bordImC) or die ("Error Query [".$bordImC."]");
		while($resultbordImC = mysql_fetch_array($querybordImC)){	
			if($resultbordImC["COUNT(imageID)"]!=0){
	?>
     			<font style="font-size:48px;">รูปภาพที่แนบมา&nbsp;:&nbsp;</font><br /><br />
    			<div style="text-align:center">
    <?php 
					$bordIm="SELECT * FROM  brod_image  WHERE brodID = '".$resultbordContent["brodID"]."'";
					$querybordIm =  mysql_query($bordIm) or die ("Error Query [".$bordIm."]");
					while($resultbordIm = mysql_fetch_array($querybordIm)){							
	?>
    					<div class="imBord">
    						<img src="./images/<?php echo($resultbordIm["imageName"]); ?>" width="240px"/><br /><br />
        					<font><?php echo($resultbordIm["description"]); ?></font>               
   						</div> 	
	<?php
					}
	?>
   				</div>
    <?php
			}
		}
	?>
   </div>			

<?php		
	}
?>
<br />
<br />
<?php 
					if(isset($_SESSION["userID"])){
						if($_SESSION["userID"]!=""){
				?>
                <script type="text/javascript">
                	function changetocomment(){
						var urltop = window.location+"";
						var urltop = urltop.substr(urltop.indexOf("id=")+3);
						window.top.open('newcomment.php?id='+urltop,'_self',false);
					}
                </script>
                <div id="newTopic" class="fontTopic" style="left:280px;width:200px;" 
                onclick="changetocomment()">
                	<font style="font-size:30px;position:relative;top:10px;">แสดงความคิดเห็น</font>
                </div>
				<?php
						}
					}					
				?>
<!-- Comment -->

<div>
	<div id="comment">
    	<?php
			include("blackEnd/brod/comment.php");
		?>
	</div>
	<?php
		$CountPage = 0;
    	$commentCountPage = "SELECT * FROM `comment_bord` WHERE brodID = '".$_GET["id"]."' AND visitable = '0' GROUP BY page ORDER BY page";
		$querycommentCountPage =  mysql_query($commentCountPage) or die ("Error Query [".$commentCountPage."]");
		while($resultcommentCountPage = mysql_fetch_array($querycommentCountPage)){
			$CountPage++;
		}
		if($CountPage!=0){
		
	?>
    <font style="display:inline-block;font-size:28px">หน้าที่&nbsp;</font>
    <div id="page" style="display:inline-block">    	
        	<?php
				include("blackEnd/brod/pageNum.php");
			?>              
	</div>
    <?php
    	}
	?>
</div>
 <!-- End Comment -->   
    
    
   
    	
    
    

