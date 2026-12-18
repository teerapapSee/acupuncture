<div id='TopMenu'>
	<ul>
		<li id="home"><a href='index.php'><span>หน้าหลัก</span></a></li>
<?php
			if(isset($_SESSION["userID"])){
				if($_SESSION["userID"]==""){
?>
					<li id="analyzeTop"><a href='analyze2.php'><span>ระบบวิเคราะห์โรค</span></a></li>
                    <li  id="lerning" class='has-sub'><a href='lerndesese.php'><span>ทบทวนความรู้</span></a></li>
<?php 
				}else{
					$DataUser = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."'";
					$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
					while($resultDataUser = mysql_fetch_array($queryDataUser)){	
						if($resultDataUser["state"]=="doctor"||$resultDataUser["state"]=="student"){
							$menuDoctor2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
							$queryMenuDoctor2 =  mysql_query($menuDoctor2) or die ("Error Query [".$menuDoctor2."]");
							while($resultMenuDoctor2 = mysql_fetch_array($queryMenuDoctor2)){
								if($resultMenuDoctor2["state_allow"]=="yes"){
?>
        					<li id="analyzeTop"><a href='analyze.php'><span>ระบบวิเคราะห์โรค</span></a></li>
                            <li id="lerning" class='has-sub' style="cursor:default"><a><span>ทบทวนความรู้</span></a>
                            <ul>
									<li class='has-sub'><a href='lerndesese.php'><span>โรคภัยน่ารู้</span></a></li>
									<li class='has-sub'><a href='lernacupuntrue.php'><span>จุดฝังเข็ม</span></a></li>

      							</ul>
                            </li>
                           	
<?php			
								}else {
?>
							<li id="analyzeTop"><a href='analyze2.php'><span>ระบบวิเคราะห์โรค</span></a></li>
                            <li id="lerning" class='has-sub'><a href='lerndesese.php'><span>ทบทวนความรู้</span></a></li>
<?php
								}
							}
						}else if($resultDataUser["state"]=="user"){
?>
	    					<li id="analyzeTop"><a href='analyze2.php'><span>ระบบวิเคราะห์โรค</span></a></li>
                            <li id="lerning" class='has-sub'><a href='lerndesese.php'><span>ทบทวนความรู้</span></a></li>
<?php
						}else if($resultDataUser["state"]=="admin"){
?>
							<li id="analyzeTop" class='has-sub' style="cursor:default"><a><span>ระบบวิเคราะห์โรค</span></a>
                            	<ul>
									<li class='has-sub'><a href='analyze.php'><span>มุมมองแพทย์</span></a></li>
                                    <li class='has-sub'><a href='analyze2.php'><span>มุมมองผู้ใช้ทั่วไป</span></a></li>							

      							</ul>
                            </li>
                            <li id="lerning" class='has-sub' style="cursor:default"><a><span>ทบทวนความรู้</span></a>
                            <ul>
									<li class='has-sub'><a href='lerndesese.php?id=1'><span>มุมมองแพทย์</span></a></li>
                                    <li class='has-sub'><a href='lerndesese.php?id=2'><span>มุมมองผู้ใช้ทั่วไป</span></a></li>
									<li class='has-sub'><a href='lernacupuntrue.php'><span>จุดฝังเข็ม</span></a></li>

      							</ul>
                            </li>
                           	
                            
<?php
						}
					}
				}
			}else{
?>
	              <li id="analyzeTop"><a href='analyze2.php'><span>ระบบวิเคราะห์โรค</span></a></li>
                  <li id="lerning" class='has-sub'><a href='lerndesese.php'><span>ทบทวนความรู้</span></a></li>
<?php
			}
?>
			<li id="webbord" class='has-sub' style="cursor:default"><a><span>เว็บบอร์ดสุขภาพ</span></a>
	 			<ul>
<?php
					$bord = "SELECT * FROM  main_brod WHERE visitable = '0'";
					$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
					while($resultBord = mysql_fetch_array($querybord)){
?>
         				<li class='has-sub'><a href='bord.php?brod=<?php echo($resultBord["main_brodID"]); ?>'><span><?php echo($resultBord["main_brod_Name"]); ?></span></a></li>
<?php
					}
?>
         				
      			</ul>
    		</li>
<?php
				if(isset($_SESSION["userID"])){
					if($_SESSION["userID"]==""){
?>
                    	<li id="register"><a href='register.php'><span>สมัครสมาชิก</span></a></li>
                   		<li class='has-sub' style="cursor:default">
                        	<a><span>เข้าสู่ระบบ</span></a>
                    		<ul>
                        		<li class='has-sub'><a style="width:320px;text-align:left"><span >
                            		<form action="blackEnd/main/ckLogin.php" name="login" method="post">
                                		<font class="fontLogin" style="margin-right:37px">ชื่อผู้ใช้</font>
                                    	<input type="text" style="font-size:28px;padding:5px 5px;width:200px" name="username"
                                    value=""><br>
                                    	<font class="fontLogin">รหัสผ่าน</font>
                                    	<input type="password" style="font-size:28px;padding:5px 5px;width:200px" name="password"
                                    value=""><br> 	                                    	
                                    	<div id="divlogin" style="width:60px;height:60px;" onClick="submitloginform()">
                                    		<font class="fontLogin" style="position:relative;top:-15px;left:9px">LOGIN</font>
                                    	</div>
                                	</form></span></a>                            	
                                </li>
                       		</ul>
                   		</li>
<?php
					}else{
						$menuDoctor = "SELECT * FROM  user WHERE user_ID = '".$_SESSION["userID"]."'";
						$queryMenuDoctor =  mysql_query($menuDoctor) or die ("Error Query [".$menuDoctor."]");
						while($resultMenuDoctor = mysql_fetch_array($queryMenuDoctor)){
							if($resultMenuDoctor["state"]=="doctor"||$resultMenuDoctor["state"]=="student"){
								$menuDoctor2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
								$queryMenuDoctor2 =  mysql_query($menuDoctor2) or die ("Error Query [".$menuDoctor2."]");
								while($resultMenuDoctor2 = mysql_fetch_array($queryMenuDoctor2)){
									if($resultMenuDoctor2["state_allow"]=="yes"){
?>
                    			<li id="modell"><a href='showmodel.php'><span>แบบจำลองจุดฝังเข็ม</span></a></li>
                                <li id="permenage"><a href='managehistory.php'><span>จัดการข้อมูลส่วนตัว</span></a></li>
<?php
									}else{
?>
								<li id="permenage"><a href='managehistory.php'><span>จัดการข้อมูลส่วนตัว</span></a></li>
<?php
									}
								}
							}else if($resultMenuDoctor["state"]=="admin"){
?>
                    			<li id="modell"><a href='showmodel.php'><span>แบบจำลองจุดฝังเข็ม</span></a></li>
                    			<li id="permenage"><a href='managehistory.php'><span>จัดการข้อมูลส่วนตัว</span></a></li>
                                <li id="webmenage"><a href='manageWeb.php'><span>จัดการเว็บไซต์</span></a></li>
<?php
							}else {
?>
								<li id="permenage"><a href='managehistory.php'><span>จัดการข้อมูลส่วนตัว</span></a></li>
<?php
							}
						}
					}
				}else{
?>
                    <li id="register"><a href='register.php'><span>สมัครสมาชิก</span></a></li>
                    <li class='has-sub' style="cursor:default"><a><span>เข้าสู่ระบบ</span></a>
                    	<ul>
                        	<li class='has-sub'><a style="width:320px;text-align:left"><span >
                            	<form action="blackEnd/main/ckLogin.php" name="login" method="post">
                                	<font class="fontLogin" style="margin-right:37px">ชื่อผู้ใช้</font>
                                    <input type="text" style="font-size:28px;padding:5px 5px;width:200px" name="username"
                                    value=""><br>
                                    <font class="fontLogin">รหัสผ่าน</font>
                                    <input type="password" style="font-size:28px;padding:5px 5px;width:200px" name="password"
                                    value=""><br> 		
                                    <div id="divlogin"  style="width:60px;height:60px;" onClick="submitloginform()">
                                    	<font class="fontLogin" style="position:relative;top:-15px;left:9px">LOGIN</font>
                                    </div>
                                </form>
                            </span></a></li>
                        </ul>
                   </li>
<?php
				}
?>
	</ul>
</div>
<script type="text/x-javascript">
var currentLocation = window.location+"";
if(currentLocation.indexOf("index")!=-1){
	home.className = "active";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	register.className = "has-sub";
	model.className = "has-sub";
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("analyze")!=-1){
	analyzeTop.className = "has-sub active";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	register.className = "has-sub";
	model.className = "has-sub";
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
	home.className = "has-sub";
}else if(currentLocation.indexOf("lerndesese")!=-1||currentLocation.indexOf("lernacupuntrue")!=-1||currentLocation.indexOf("showdatapoit")!=-1){
	lerning.className = "has-sub active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	
	webbord.className = "has-sub";
	register.className = "has-sub";
	model.className = "has-sub";
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("brod")!=-1){
	webbord.className = "has-sub active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	
	register.className = "has-sub";
	model.className = "has-sub";
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("register")!=-1){
	register.className = "has-sub active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	
	model.className = "has-sub";
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("showmodel")!=-1){
	modell.className = "active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	register.className = "has-sub";
	
	permenage.className = "has-sub";
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("managehistory")!=-1){
	permenage.className = "has-sub active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	register.className = "has-sub";
	model.className = "has-sub";
	
	webmenage.className = "has-sub";
}else if(currentLocation.indexOf("manageWeb")!=-1){
	webmenage.className = "has-sub active";
	home.className = "has-sub";
	analyzeTop.className = "has-sub";
	lerning.className = "has-sub";
	webbord.className = "has-sub";
	register.className = "has-sub";
	model.className = "has-sub";
	permenage.className = "has-sub";
	
}
</script>