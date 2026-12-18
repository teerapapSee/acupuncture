<?php
if(isset($_GET["page"])){
include("../main/connectdb.php");	
conndb();
	$commentContent = "SELECT * FROM comment_bord  INNER JOIN user ON comment_bord.userID = user.user_ID WHERE comment_bord.brodID = '".$_GET["id"]."' AND page = '".$_GET["page"]."' AND comment_bord.visitable = '0' ORDER BY comment_bord.date DESC,comment_bord.time DESC";
	$querycommentContent =  mysql_query($commentContent) or die ("Error Query [".$commentContent."]");
	while($resultcommentContent = mysql_fetch_array($querycommentContent)){
		$commentUser = "SELECT * FROM user INNER JOIN user_image ON  user.user_ID = user_image.userID WHERE user.user_ID = '".	$resultcommentContent["userID"]."'";
		$querycommentUser =  mysql_query($commentUser) or die ("Error Query [".$commentUser."]");
		while($resultcommentUser = mysql_fetch_array($querycommentUser)){
?>
			<script type="text/javascript">
				function showIm<?php echo($resultcommentContent["commentID"]); ?>(){
					Im<?php echo($resultcommentContent["commentID"]); ?>.style.display = "inline-block";
					Data<?php echo($resultcommentContent["commentID"]); ?>.style.display = "none";

				}
				function showData<?php echo($resultcommentContent["commentID"]); ?>(){
					Im<?php echo($resultcommentContent["commentID"]); ?>.style.display = "none";
					Data<?php echo($resultcommentContent["commentID"]); ?>.style.display = "inline-block";

				}

			</script>
            <div style="display:inline-block;float:left;margin-left:50px;">
            <div class="imUse" id="Im<?php echo($resultcommentContent["commentID"]); ?>" onmouseover="showData<?php echo($resultcommentContent["commentID"]); ?>();">
                	<a href="showdatauser.php?id=<?php echo($resultcommentContent["userID"]); ?>"><img src="./imagesUser/<?php echo($resultcommentUser["imageName"]); ?>" width="100px" height="100px"/></a>
                </div>
                <div class="dimUse" id="Data<?php echo($resultcommentContent["commentID"]); ?>" onmouseout="showIm<?php echo($resultcommentContent["commentID"]); ?>();" onClick="window.top.open('./showdatauser.php?id=<?php echo($resultcommentContent["userID"]); ?>','_self',false);">
        			<font style="font-size:30px;position:relative;top:25px;margin-left:4px">ดูโปรไฟล์</font>
        		</div>
                </div>
			<div class="bordContent" style="display:inline-block">
				
				<div class="autor">
    				<font>เขียนโดย&nbsp;:&nbsp;คุณ
						<?php echo($resultcommentUser["name"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;
						<?php echo($resultcommentUser["last_names"]); ?>
                    </font><br />
        			<font>เขียนเมื่อวันที่&nbsp;:&nbsp;
						<?php echo($resultcommentContent["date"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;เวลา&nbsp;:&nbsp;
						<?php echo($resultcommentContent["time"]); ?>
                    </font><br />
        			<font>สถานะ&nbsp;:&nbsp;
						<?php 
							if($resultcommentUser["state"]=="admin"){
								echo("ผู้ดูแลระบบ");
							}else if($resultcommentUser["state"]=="doctor"){
								echo("แพทย์จีน");
							}else if($resultcommentUser["state"]=="student"){
								echo("นักศึกษาแพทย์จีน");
							}else if($resultcommentUser["state"]=="user"){
								echo("ผู้ใช้ทั่วไป");
							}
							?>
                    </font><br />
              <?php
            		if($resultcommentUser["state"]=="doctor"||$resultcommentUser["state"]=="student"){
						$menuDoctor21 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$resultcommentUser["userID"]."'";
						$queryMenuDoctor21 =  mysql_query($menuDoctor21) or die ("Error Query [".$menuDoctor21."]");
						while($resultMenuDoctor21 = mysql_fetch_array($queryMenuDoctor21)){
							if($resultMenuDoctor21["state_allow"]=='yes'){
								?>
								
								<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยืนยันแล้ว
								</font><br />
								<?php
							}else{
								?>
								
								<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยังไม่ยืนยัน
								</font> <br />
								<?php
							}
						}
							
					}
				?>
        			<font>รหัสคอมเม้นท์&nbsp;:&nbsp;
						<?php echo$resultcommentContent["commentID"]; ?>
                    </font>
				</div>
    			<br />
    			<div class="contentOfBrod">
    				<font>
						<?php echo($resultcommentContent["content"]); ?>
                    </font>
    			</div>
    			<br />
   				<?php 
					$commentImC="SELECT COUNT(imageID) FROM comment_bord_image  WHERE commentID = '".$resultcommentContent["commentID"]."'";
					$querycommentImC =  mysql_query($commentImC) or die ("Error Query [".$commentImC."]");
					while($resultcommentImC = mysql_fetch_array($querycommentImC)){	
						if($resultcommentImC["COUNT(imageID)"]!=0){
				?> 
    						<font style="font-size:48px;">รูปภาพที่แนบมา&nbsp;:&nbsp;
                            </font>
                            <br />
                            <br />
    						<div style="text-align:center">
								<?php 
									$commentIm="SELECT * FROM comment_bord_image  WHERE commentID = '".$resultcommentContent["commentID"]."'";
									$querycommentIm =  mysql_query($commentIm) or die ("Error Query [".$commentIm."]");
									while($resultcommentIm = mysql_fetch_array($querycommentIm)){							
								?>
    									<div class="imBord">
    										<img src="./images/<?php echo($resultcommentIm["imageName"]); ?>" width="240px"/>
                                        	<br /><br />
        									<font><?php echo($resultcommentIm["description"]); ?>
                                            </font>               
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
    		<br /><br />
<?php
		}
?> 	
<?php		
	}
}else if(!isset($_GET["page"])){
	$numID = 0;
	$commentPage = "SELECT COUNT(commentID) FROM comment_bord WHERE brodID = '".$_GET["id"]."' AND visitable = '0'";
	$querycommentPage =  mysql_query($commentPage) or die ("Error Query [".$commentPage."]");
	while($resultcommentPage = mysql_fetch_array($querycommentPage)){
		$numID = $resultcommentPage["COUNT(commentID)"];
	}
	if($numID>0){
		$commentContent = "SELECT * FROM comment_bord  INNER JOIN user ON comment_bord.userID = user.user_ID WHERE comment_bord.brodID = '".$_GET["id"]."' AND page = '1' AND comment_bord.visitable = '0' ORDER BY comment_bord.date DESC,comment_bord.time DESC";
		$querycommentContent =  mysql_query($commentContent) or die ("Error Query [".$commentContent."]");
		while($resultcommentContent = mysql_fetch_array($querycommentContent)){
			$commentUser = "SELECT * FROM user INNER JOIN user_image ON  user.user_ID = user_image.userID WHERE user.user_ID = '".$resultcommentContent["userID"]."' ";
			$querycommentUser =  mysql_query($commentUser) or die ("Error Query [".$commentUser."]");
			while($resultcommentUser = mysql_fetch_array($querycommentUser)){
?>
				<script type="text/javascript">
					function showIm<?php echo($resultcommentContent["commentID"]); ?>(){
						Im<?php echo($resultcommentContent["commentID"]); ?>.style.display = "inline-block";
						Data<?php echo($resultcommentContent["commentID"]); ?>.style.display = "none";
					}
					function showData<?php echo($resultcommentContent["commentID"]); ?>(){
						Im<?php echo($resultcommentContent["commentID"]); ?>.style.display = "none";
						Data<?php echo($resultcommentContent["commentID"]); ?>.style.display = "inline-block";
					}
				</script>
                <div style="display:inline-block;float:left;margin-left:50px;">
                <div class="imUse" id="Im<?php echo($resultcommentContent["commentID"]); ?>" onmouseover="showData<?php echo($resultcommentContent["commentID"]); ?>();">
                		<img src="./imagesUser/<?php echo($resultcommentUser["imageName"]); ?>" width="100px" height="100px"/>
                	</div>
                	<div class="dimUse" id="Data<?php echo($resultcommentContent["commentID"]); ?>" onmouseout="showIm<?php echo($resultcommentContent["commentID"]); ?>();" onClick="window.top.open('./showdatauser.php?id=<?php echo($resultcommentContent["userID"]); ?>','_self',false);">
        				<font style="font-size:30px;position:relative;top:25px;margin-left:4px">ดูโปรไฟล์</font>
        			</div>
                    </div>
				<div class="bordContent" style="display:inline-block">
					
					<div class="autor">
    					<font>เขียนโดย&nbsp;:&nbsp;คุณ
							<?php echo($resultcommentUser["name"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;
							<?php echo($resultcommentUser["last_names"]); ?>
                    	</font><br />
        				<font>เขียนเมื่อวันที่&nbsp;:&nbsp;
							<?php echo($resultcommentContent["date"]); ?>&nbsp;&nbsp;&nbsp;&nbsp;เวลา&nbsp;:&nbsp;
							<?php echo($resultcommentContent["time"]); ?>
                    	</font><br />
        				<font>สถานะ&nbsp;:&nbsp;
							<?php 
									if($resultcommentUser["state"]=="admin"){
										echo("ผู้ดูแลระบบ");
									}else if($resultcommentUser["state"]=="doctor"){
										echo("แพทย์จีน");
									}else if($resultcommentUser["state"]=="student"){
										echo("นักศึกษาแพทย์จีน");
									}else if($resultcommentUser["state"]=="user"){
										echo("ผู้ใช้ทั่วไป");
									}
								?>
                    	</font><br />
                        <?php
            		if($resultcommentUser["state"]=="doctor"||$resultcommentUser["state"]=="student"){
						$menuDoctor21 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$resultcommentUser["userID"]."'";
						$queryMenuDoctor21 =  mysql_query($menuDoctor21) or die ("Error Query [".$menuDoctor21."]");
						while($resultMenuDoctor21 = mysql_fetch_array($queryMenuDoctor21)){
							if($resultMenuDoctor21["state_allow"]=='yes'){
								?>
								
								<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยืนยันแล้ว
								</font><br />
								<?php
							}else{
								?>
								
								<font>การรับรอง&nbsp;&nbsp;:&nbsp;&nbsp;ยังไม่ยืนยัน
								</font> <br />
								<?php
							}
						}
							
					}
				?>
                        <font>รหัสคอมเม้นท์&nbsp;:&nbsp;
                            <?php echo $resultcommentContent["commentID"]; ?>
                        </font>
					</div>
    				<br />
    				<div class="contentOfBrod">
    					<font>
							<?php echo($resultcommentContent["content"]); ?>
                    	</font>
    				</div>
    				<br />
   				 	<?php 
						$commentImC="SELECT COUNT(imageID) FROM comment_bord_image  WHERE commentID = '".$resultcommentContent["commentID"]."'";
						$querycommentImC =  mysql_query($commentImC) or die ("Error Query [".$commentImC."]");
						while($resultcommentImC = mysql_fetch_array($querycommentImC)){	
							if($resultcommentImC["COUNT(imageID)"]!=0){
				?> 
    							<font style="font-size:48px;">รูปภาพที่แนบมา&nbsp;:&nbsp;
                           	 	</font>
                            	<br />
                            	<br />
    							<div style="text-align:center">
								<?php 
										$commentIm="SELECT * FROM comment_bord_image  WHERE commentID = '".$resultcommentContent["commentID"]."'";
										$querycommentIm =  mysql_query($commentIm) or die ("Error Query [".$commentIm."]");
										while($resultcommentIm = mysql_fetch_array($querycommentIm)){							
								?>
    										<div class="imBord">
    											<img src="./images/<?php echo($resultcommentIm["imageName"]); ?>" width="240px"/>
                                        		<br /><br />
        										<font><?php echo($resultcommentIm["description"]); ?>
                                            	</font>               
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
    			<br /><br />
<?php
			}
?> 	
<?php		
		}
	}
}
?>
<br /><br />