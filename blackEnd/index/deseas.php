<div id="contentDisease">
     <div class="HotTopic">
          <font style="font-size:48px;margin-top:50px">โรคทางอายุรกรรมกับศาสตร์ทางการแพทย์แผนจีน</font>
     </div>  
     <div id="deseasDiv">     
     	<div class="deseasTopic">
        	<font>โรคภัยน่ารู้</font>
        </div>
		<?php 
			$num = 0;
			$mainDe = "SELECT * FROM main_disease";
			$querymainDe =  mysql_query($mainDe) or die ("Error Query [".$mainDe."]");
			while($resultmainDe = mysql_fetch_array($querymainDe)){
				if($num%2==0){
		?>
     	<div class="deseasBe" onclick="callbackSub(<?php echo($resultmainDe["Main_ID"]); ?>);">
          	<font><?php echo($resultmainDe["Main_Name"]); ?></font>            
        </div>
		<?php
				}else{
		?>
        <div class="deseasLast" onclick="callbackSub(<?php echo($resultmainDe["Main_ID"]); ?>);">
          	<font><?php echo($resultmainDe["Main_Name"]); ?></font>            
        </div>
		<?php	
				}
				$num++;
			}
		?>
     	 
     </div>
     <div id="arrow"><font>=></font></div>
     <div id="divContentDesease" class="scrollCssB">  
     	<div class="deseasTopic">
        	<font>กลุ่มโรคย่อย</font>
        </div>    
        <div id="subDe">   
        	<?php include("blackEnd/index/subDeseasw.php"); ?>  
        </div>           
        <div class="force-overflow"></div>        
     </div>
</div>>