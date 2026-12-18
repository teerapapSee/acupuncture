<div id="contentAdmin">
     <div class="HotTopic">
          <font style="font-size:48px;margin-top:50px">ข่าวสารจากผู้ดูแลระบบและคุณหมอ</font>
     </div>  
     <div id="divnameForadmin" style="overflow-y:scroll;overflow-x:hidden;text-align:center">
     	<?php
			$Admin = "SELECT * FROM user INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.state = 'admin' or user.state = 'doctor'";
			$queryAdmin =  mysql_query($Admin) or die ("Error Query [".$Admin."]");
			while($resultAdmin = mysql_fetch_array($queryAdmin)){
		?>
          <div class="nameForadmin" onclick="callbackContentAdmin(<?php echo($resultAdmin["user_ID"]); ?>)">
          <img src="imagesUser/<?php echo($resultAdmin["imageName"]); ?>" />
          </div>
          <br />    
          <font style="font-size:28px;" >
          <?php
		  	if($resultAdmin["state"]=='admin'){
		  ?>
          >>ผู้ดูแลระบบ<<
          <?php
			}else if($resultAdmin["state"]=='doctor'){
		  ?>
          >>แพทย์จีน<<
          <?php
			}
		  ?>
          </font>  <br />
          <font style="font-size:28px;" >คุณ<?php echo($resultAdmin["name"]) ?></font> <br />  
        <?php
			}
		?>           
             
                                                   
     </div>
     <div id="divTopicAdmin" class="scrollCss">
     	<?php include("blackEnd/index/contentNewsAdmin.php"); ?>
     </div> 
</div>
