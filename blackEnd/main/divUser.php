<script type="text/javascript">
var name = "#ShowUser"; 
var locateY= null;  
$(function(){
locateY=parseInt($(name).css("top").replace("px",""));
$(window).scroll(function(){
	offset=locateY+$(document).scrollTop()+"px";
	$(name).animate({top:offset},{duration:1000,queue:false});
	});
});
</script>
<?php
if(isset($_SESSION["userID"])){
	if($_SESSION["userID"]!=""){
		if($_SESSION["success"]==0){
			$_SESSION["success"]=2;
?>
<script src="blackEnd/main/seccesslogin.js"></script>
<?php 
		}else if($_SESSION["success"]==1){	
			$_SESSION["success"]=2;		
?>
<script src="blackEnd/mian/error.js"></script>
<?php 
		}
?>
		<div id="ShowUser">
			<div class="divImmageUser" >
    			<?php
        			$ImageUser = "SELECT * FROM user_image WHERE userID = '".$_SESSION["userID"]."'";
					$queryImageUser =  mysql_query($ImageUser) or die ("Error Query [".$ImageUser."]");
					while($resultImageUser = mysql_fetch_array($queryImageUser)){			
				?>
    					<a href="showdatauser.php?id=<?php echo($resultImageUser["userID"]); ?>">
                        <img src="imagesUser/<?php echo($resultImageUser["imageName"]); ?>" width="100px" height="100px" ></a>
        		<?php 
					}
				?>
    		</div>
    		<br>
    		<font style="font-size:28px;">ยินดีต้อนรับ</font>
    		<br>
    		<?php 
				$DataUser = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."'";
				$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
				while($resultDataUser = mysql_fetch_array($queryDataUser)){	
			?>
    				<font style="font-size:20px;">คุณ <?php echo($resultDataUser["name"]); ?></font>
    				<br>
    		<?php 
					if($resultDataUser["state"]=='user'){			
			?>
     					<font style="font-size:20px;">>>ผู้ใช้ทั่วไป<<</font>
     					<br>
    		<?php
     				}else if($resultDataUser["state"]=='doctor'||$resultDataUser["state"]=='student'){
						$DataUser2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
						$queryDataUser2 =  mysql_query($DataUser2) or die ("Error Query [".$DataUser2."]");
						while($resultDataUser2 = mysql_fetch_array($queryDataUser2)){
							if($resultDataUser["state"]=='doctor'&&$resultDataUser2["state_allow"]=='yes'){
	 		?>
     					<font style="font-size:20px;">>>แพทย์จีน<<</font>
     					<br>
                        <font style="font-size:20px;">>>ยืนยันแล้ว<<</font>
                        <br />
                        
     		<?php
							}else if($resultDataUser["state"]=='student'&&$resultDataUser2["state_allow"]=='yes'){
			?>
            			<font style="font-size:20px;">>>นักศึกษาแพทย์จีน<<</font>
     					<br>
                        <font style="font-size:20px;">>>ยืนยันแล้ว<<</font>
                        <br />
            <?php
							}else if($resultDataUser["state"]=='doctor'&&$resultDataUser2["state_allow"]=='no'){
			?>
            			<font style="font-size:20px;">>>แพทย์จีน<<</font>
     					<br>
                        <font style="font-size:20px;">>>ยังไม่ยืนยัน<<</font>
                        <br />
            <?php
							}else if($resultDataUser["state"]=='student'&&$resultDataUser2["state_allow"]=='no'){
			?>
            			<font style="font-size:20px;">>>นักศึกษาแพทย์จีน<<</font>
     					<br>
                        <font style="font-size:20px;">>>ยังไม่ยืนยัน<<</font>
                        <br />
            <?php
							}
						}
     				}else if($resultDataUser["state"]=='admin'){
	 		?>
     					<font style="font-size:20px;">>>ผู้ดูแลระบบ<<</font>
     					<br>
    		<?php
     				}
				}
	 		?>
     		<form action="blackEnd/main/logout.php" name="logoutUser">
     			<div id="logout" onClick="submitlogoutform()">
     				<font style="font-size:40px;top:5px;position:relative;">LOGOUT</font>
     			</div>
     		</form>     
		</div>
<?php
	}else if($_SESSION["userID"]==""){
		if($_SESSION["success"]==1){	
			$_SESSION["success"]=2;		
?>
			<script src="blackEnd/main/error.js"></script>
<?php 
		}
	}
}
?>