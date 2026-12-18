<?php 
if(!isset($_GET["user"])){
	$numfrist = 0;
	$useridbup;
	$Admin2 = "SELECT * FROM user INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.state = 'admin' OR user.state = 'doctor' ORDER BY user.user_ID";
	$queryAdmin2 =  mysql_query($Admin2) or die ("Error Query [".$Admin2."]");
	while($resultAdmin2 = mysql_fetch_array($queryAdmin2)){
		if($numfrist==0){
			if($resultAdmin2["state"]=='admin'){
				$useridbup=$resultAdmin2["user_ID"];  
?>
	<div class="BordName">
<?php
				echo("ADMIN");
?>
	&nbsp;
<?php
				echo($resultAdmin2["name"]);
?>
&nbsp;(
<?php
				echo($resultAdmin2["Nickname"]);
?>)
	</div>
<?php
			}else if($resultAdmin2["state"]=='doctor'){
				$useridbup=$resultAdmin2["user_ID"]; 
				$DataUser2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$resultAdmin2["user_ID"]."'";
				$queryDataUser2 =  mysql_query($DataUser2) or die ("Error Query [".$DataUser2."]");
				while($resultDataUser2 = mysql_fetch_array($queryDataUser2)){
					if($resultDataUser2["state_allow"]=='yes'){
?>
	<div class="BordName">
<?php
						echo("แพทย์จีน");
?>
	&nbsp;
<?php
						echo($resultAdmin2["name"]);
?>
&nbsp;(หมอ
<?php
						echo($resultAdmin2["Nickname"]);
?>)
	</div>
<?php
					}
				}
		 	} 
			break;
		}
	}
			$num2 = 0;
			$bord2 = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.user_ID = '".$useridbup."' ORDER BY brod.date DESC";
			$querybord2 =  mysql_query($bord2) or die (mysql_error());
			while(($resultbord2 = mysql_fetch_array($querybord2))&&($num2<10)){
				if($num2%2==0){
?>				<div class="ToppicBordChild" onClick="window.top.open('bord.php?brod=<?php echo($resultbord2["mainBrodID"]); ?>&id=<?php echo($resultbord2["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord2["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord2["topicName"])>200){
									echo(substr($resultbord2["topicName"],0,200)."..."); 
								}else {
									echo($resultbord2["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord2["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord2["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord2["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord2["time"]); ?> 
                            </font>                            
                        </div>
				  </div>                    
<?php
				}else{
?>				<div class="ToppicBordChild2" onClick="window.top.open('bord.php?brod=<?php echo($resultbord2["mainBrodID"]); ?>&id=<?php echo($resultbord2["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord2["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                        	<font >
<?php 
								if(strlen($resultbord2["topicName"])>200){
									echo(substr($resultbord2["topicName"],0,200)."..."); 
								}else {
									echo($resultbord2["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                        	<img src="imagesUser/<?php echo($resultbord2["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord2["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord2["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord2["time"]); ?> 
                            </font>
                        </div>
				  </div>        		       
<?php
				}
				$num2++;
			}
?>       
<div class="force-overflow"></div>
<?php
}else if(isset($_GET["user"])){
	include("../main/connectdb.php");	
	conndb();
	$Admin2 = "SELECT * FROM user INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.user_ID = '".$_GET["user"]."'";
	$queryAdmin2 =  mysql_query($Admin2) or die ("Error Query [".$Admin2."]");
	while($resultAdmin2 = mysql_fetch_array($queryAdmin2)){
		if($resultAdmin2["state"]=='admin'){
				$useridbup=$resultAdmin2["user_ID"];  
?>
	<div class="BordName">
<?php
				echo("ADMIN");
?>
	&nbsp;
<?php
				echo($resultAdmin2["name"]);
?>
&nbsp;(
<?php
				echo($resultAdmin2["Nickname"]);
?>)
	</div>
<?php
			}else if($resultAdmin2["state"]=='doctor'){
				$useridbup=$resultAdmin2["user_ID"]; 
				$DataUser2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$resultAdmin2["user_ID"]."'";
				$queryDataUser2 =  mysql_query($DataUser2) or die ("Error Query [".$DataUser2."]");
				while($resultDataUser2 = mysql_fetch_array($queryDataUser2)){
					if($resultDataUser2["state_allow"]=='yes'){
?>
	<div class="BordName">
<?php
						echo("แพทย์จีน");
?>
	&nbsp;
<?php
						echo($resultAdmin2["name"]);
?>
&nbsp;(หมอ
<?php
						echo($resultAdmin2["Nickname"]);
?>)
	</div>
<?php
					}
				}
		 	}
	}
			$num2 = 0;
			$bord2 = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE user.user_ID = '".$_GET["user"]."' ORDER BY brod.date DESC";
			$querybord2 =  mysql_query($bord2) or die (mysql_error());
			while(($resultbord2 = mysql_fetch_array($querybord2))&&($num2<10)){
				if($num2%2==0){
?>				<div class="ToppicBordChild" onClick="window.top.open('bord.php?brod=<?php echo($resultbord2["mainBrodID"]); ?>&id=<?php echo($resultbord2["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord2["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                            <font >
<?php 
								if(strlen($resultbord2["topicName"])>200){
									echo(substr($resultbord2["topicName"],0,200)."..."); 
								}else {
									echo($resultbord2["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                            <img src="imagesUser/<?php echo($resultbord2["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord2["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord2["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord2["time"]); ?> 
                            </font>                            
                        </div>
				  </div>                    
<?php
				}else{
?>				<div class="ToppicBordChild2" onClick="window.top.open('bord.php?brod=<?php echo($resultbord2["mainBrodID"]); ?>&id=<?php echo($resultbord2["brodID"]); ?>','_self',false);">
						<br />
						<font class="idToppic">
                        	รหัสกระทู้&nbsp;<?php echo($resultbord2["brodID"]); ?>
                        </font>
                        <br />
                        <div class="ToPPiCNamE">
                        	<font >
<?php 
								if(strlen($resultbord2["topicName"])>200){
									echo(substr($resultbord2["topicName"],0,200)."..."); 
								}else {
									echo($resultbord2["topicName"]); 
								}
?>
           			 		</font>
                        </div>
                        <br />
                        <div class="AuTor">
                        	<img src="imagesUser/<?php echo($resultbord2["imageName"]); ?>" 
                            width="40px" height="40px"  class="ImUseTopPic" >
                            <font  class="UseAuTorTopPic" >
                            	ผู้เขียน&nbsp;<?php echo($resultbord2["name"]); ?>&nbsp;&nbsp;เขียนเมื่อวันที่&nbsp;<?php echo($resultbord2["date"]); ?>&nbsp;&nbsp;เวลา&nbsp;<?php echo($resultbord2["time"]); ?> 
                            </font>
                        </div>
				  </div>        		       
<?php
				}
				$num2++;
			}
?>       
 <div class="force-overflow"></div>
<?php
}
?>
