<div id="showNewBord">
    <div class="HotTopic">
         <font>หัวข้อล่าสุด</font>
    </div>  
    <div style="position:relative">
         <div id="allTopic">
         	    <div class="divTopPicBrod" onclick="callblackToppic('yes','0');">
                	<font style="font-size:20px;">หัวข้อล่าสุดทั้งหมด</font> 
                </div>
                
<?php
					$sqlToppic = "SELECT * FROM main_brod";
					$QurySqlToppic = mysql_query($sqlToppic) or die(error());
					while($resultSqlToppic = mysql_fetch_array($QurySqlToppic)){ 
?>
            			<div class="divTopPicBrod" onclick="callblackToppic('no','<?php echo($resultSqlToppic["main_brodID"]); ?>')">
                    	
<?php
							if(strlen($resultSqlToppic["main_brod_Name"])>48){
?>
                        		<font style="font-size:16px;position:relative;top:-15px">
<?php
									echo($resultSqlToppic["main_brod_Name"]);
?>
                       			</font>
<?php
							}else{
?>
                        		<font style="font-size:20px;">
<?php
									echo($resultSqlToppic["main_brod_Name"]);
?>
                        		</font>
<?php	
							}
						
?>                 					 
                    	</div>
<?php
					}
?>                         		
           
         </div>                
         <div id="NewToppicBord">
<?php
			include("blackEnd/index/toppicbrod.php");
?>
         </div>
     </div>
</div>