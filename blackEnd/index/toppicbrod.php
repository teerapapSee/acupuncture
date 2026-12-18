<?php
if(isset($_GET["All"])){
	if($_GET["All"]=="no"){
?>
	<div  id="contentToppicBrodIndex" class="scrollCss">
		<div>
<?php
			include("../main/connectdb.php");	
			conndb();
			$bordName = "SELECT * FROM main_brod WHERE  main_brodID = '".$_GET["brod"]."'";
			$querybordName =  mysql_query($bordName) or die ("Error Query [".$bordName."]");
			while($resultbordName = mysql_fetch_array($querybordName)){
?>
				<div class="BordName"><?php echo($resultbordName["main_brod_Name"]); ?></div>
<?php
			}
			$num = 0;
			$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  mainBrodID = '".$_GET["brod"]."' ORDER BY brod.date DESC";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			while(($resultbord = mysql_fetch_array($querybord))&&($num<10)){
				if($num%2==0){
?>				<div class="ToppicBordChild" onClick="window.top.open('bord.php?brod=<?php echo($_GET["brod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>                            
                        </div>
				  </div>                    
<?php
				}else{
?>				<div class="ToppicBordChild2" onClick="window.top.open('bord.php?brod=<?php echo($_GET["brod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                        	<font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                        	<img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>
                        </div>
				  </div>        		       
<?php
				}
				$num++;
			}
?>       
        </div>
    	<div class="force-overflow">
        </div>
	</div>
<?php
	}else{
		?>
	<div  id="contentToppicBrodIndex" class="scrollCss">
		<div>
			<div class="BordName">หัวข้อล่าสุดทั้งหมด</div>
<?php
			include("../main/connectdb.php");	
			conndb();
			$num = 0;
			$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID  ORDER BY brod.date DESC";
			$querybord =  mysql_query($bord) or die (mysql_error());
			while(($resultbord = mysql_fetch_array($querybord))&&($num<10)){
				if($num%2==0){
?>				 <div class="ToppicBordChild" onClick="window.top.open('bord.php?brod=<?php echo("1"); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
				   		<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>                            
                        </div>
		</div>
                   
<?php
				}else{
?>				 <div class="ToppicBordChild2" onClick="window.top.open('bord.php?brod=<?php echo("1"); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>
                        </div>
				   </div>
<?php

				}
				$num++;
			}
?>                                          
		</div>
    	<div class="force-overflow">
        </div>
	</div>
<?php
	}
}else{
?>
	<div  id="contentToppicBrodIndex" class="scrollCss">
		<div>
			<div class="BordName">หัวข้อล่าสุดทั้งหมด</div>
<?php
			$num = 0;
			$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID  ORDER BY brod.date DESC";
			$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
			while(($resultbord = mysql_fetch_array($querybord))&&($num<10)){
				if($num%2==0){
?>				 <div class="ToppicBordChild" onClick="window.top.open('bord.php?brod=<?php echo("1"); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
				   		<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>                            
                        </div>
		</div>
                   
<?php
				}else{
?>				 <div class="ToppicBordChild2" onClick="window.top.open('bord.php?brod=<?php echo("1"); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord["topicName"])>99){
									echo(substr($resultbord["topicName"],0,90)."..."); 
								}else {
									echo($resultbord["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord["time"]); ?> 
                            </font>
                        </div>
				   </div>
<?php

				}
				$num++;
			}
?>                                          
		</div>
    	<div class="force-overflow">
        </div>
	</div>
<?php
}
?>