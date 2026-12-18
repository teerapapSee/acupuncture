
<?php
include("../main/connectdb.php");	
conndb();
if($_GET["choice"]=='0'){
	$sql = "SELECT * FROM  symptom_tree WHERE Main_ID = '".$_GET["id"]."'";
	$query =  mysql_query($sql) or die ("Error Query [".$sql."]");
	while($result = mysql_fetch_array($query)){
		if($result["Before_Node"]==''){
?>		<font class="questionTopic">	<?php echo($result["Symptom_Name"].""); ?> </font>
<br><br />				
<?php			$sql2 = "SELECT * FROM choice_tree WHERE  Symptom_Tree_ID = '".$result["Symptom_ID"]."'";
			$query2 =  mysql_query($sql2) or die ("Error Query [".$sql2."]");
			$state = 0;
			while($result2 = mysql_fetch_array($query2)){
				$sql3 = "SELECT * FROM symptom_tree_like WHERE Symptom_Tree_ID = '".$result["Symptom_ID"]."'";
				$query3 =  mysql_query($sql3) or die ("Error Query [".$sql3."]");
				$num=mysql_num_rows($query3); 
				if($num!=0&&$state==0){
					while($result3 = mysql_fetch_array($query3)){
						if($_GET["symptomed"]!='0'){
							$symptomed = $_GET["symptomed"].$result3["Symptom_ID"].",";
						}else {
							$symptomed = $result3["Symptom_ID"].",";
						}
?>
<div  class="questionSelect" style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>' ,'<?php echo($result2["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($symptomed); ?>')" ><img src="images/ckIcon.png" width="50px" height="50px"/> </div>
					<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer">	<?php echo($result2["Choice_Name"].""); ?></font></div>	<br /><br />	<br /><br /><br /><br />		
<?php					}
					$state = 1;
				}else if($num==0&&$state==0){
					$sql4 = "SELECT * FROM `choice_like` WHERE Choice_ID = '".$result2["Choice_ID"]."'";
					$query4 =  mysql_query($sql4) or die ("Error Query [".$sql4."]");
					$num2=mysql_num_rows($query4);
				    if($num2!=0){
					 	while($result4 = mysql_fetch_array($query4)){
							if($_GET["choiced"]!='0'){
								$symptomed2 = $_GET["choiced"].$result4["Symptom_ID"].",";
							}else {
								$symptomed2 = $result4["Symptom_ID"].",";
							}
?>
<div  class="questionSelect" style="display:inline-block"  onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result2["Choice_ID"]); ?>','<?php echo($symptomed2); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
						<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result2["Choice_Name"]."");?></font></div>	<br /><br />	<br /><br /><br /><br />		
<?php						}
					}else {
?>
<div  class="questionSelect" style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result2["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>  
						<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result2["Choice_Name"].""); ?></font></div>		<br /><br />	<br /><br /><br /><br />
<?php					}
				}else if($num!=0&&$state==1){
					$sql4 = "SELECT * FROM `choice_like` WHERE Choice_ID = '".$result2["Choice_ID"]."'";
					$query4 =  mysql_query($sql4) or die ("Error Query [".$sql4."]");
					$num2=mysql_num_rows($query4);
				    if($num2!=0){
					 	while($result4 = mysql_fetch_array($query4)){
							if($_GET["choiced"]!='0'){
								$symptomed2 = $_GET["choiced"].$result4["Symptom_ID"].",";
							}else {
								$symptomed2 = $result4["Symptom_ID"].",";
							}
?>
<div  class="questionSelect" style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result2["Choice_ID"]); ?>','<?php echo($symptomed2); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
							<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result2["Choice_Name"]."");?></font></div>		<br /><br />	<br /><br /><br /><br />	
<?php						}
			        }else {
?>
<div  class="questionSelect" style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result2["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
						<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php  echo($result2["Choice_Name"]."");?></font></div>		<br /><br />		<br /><br /><br /><br />
<?php					}
					$state = 1;
				}
			}
		}
	}
}else {
	$sql = "SELECT * FROM choice_tree WHERE  Choice_ID = '".$_GET["choice"]."'";
	$query =  mysql_query($sql) or die ("Error Query [".$sql."]");
	while($result = mysql_fetch_array($query)){
		if($result["Next_Node"]==''&&$result["Aswer"]!=''){
			$sql2 = "SELECT * FROM `result_disease` WHERE Result_ID = '".$result["Aswer"]."'";
			$query2 =  mysql_query($sql2) or die ("Error Query [".$sql2."]");
			while($result2 = mysql_fetch_array($query2)){
				if($_GET["symptomed"]!='0'){
					if($_GET["choiced"]!='0'){
						$sym = $_GET["symptomed"];
						$symaray = explode(",",$sym); 
						$stringaray="";
						$i=0;
						while($i<count($symaray)-1){
							$stringaray .= "'".$symaray[$i]."',";
							$i++;
						}
						$newsub =  substr($stringaray,0,strlen($stringaray)-1);
						$choice = $_GET["choiced"];
						$choicearay = explode(",",$choice); 
						$stringaray2="";
						$i=0;
						while($i<count($choicearay)-1){
							$stringaray2 .= "".$choicearay[$i].",";
							$i++;
						}
						$newsub2 =  substr($stringaray2,0,strlen($stringaray2)-1);
						$sumstring = $newsub.",".$newsub2;
?>
<font class="questionTopic">คุณมีอาการเหล่านี้หรือไม่ เลือกได้มากกว่า 1 อาการ</font><br><br><br><br>
<?php   				 $sql3 = "SELECT * FROM `symptom` WHERE Result_ID = '".$result["Aswer"]."' AND extra = '0' AND Symptom_ID NOT IN (".$sumstring.");";
					   $query3 =  mysql_query($sql3) or die ("Error Query [".$sql3."]");
?>						<form action="blackEnd/analize2/resultDesease.php" target="iframe_target" method="post" name="analizefrom">
<?php				   while($result3 = mysql_fetch_array($query3)){
?>		                      <input class="inputCk" style="display:inline-block" type="checkbox" name="ck[]" value="<?php echo $result3["Symptom_ID"]; ?>" >
								<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo $result3["Symptom_Name"];?></font></div>
<br /><br />
<?php		           }
?>						  
                        	 <input type="hidden"  name="Main_ID" value="<?php echo($result2["Main_ID"]); ?>" />
                             <input type="hidden"  name="Aswer" value="<?php echo($result["Aswer"]); ?>" />
                             <input type="hidden"  name="sumstring" value="<?php echo($sumstring); ?>" />       	
                            <br /><br />
                            <div class="questionSelect" onClick="result();submitform();" style="margin-left:200px"><font>ยืนยัน</font> </div>
					
                         </form>
<?php				}else {
						$sym = $_GET["symptomed"];
						$symaray = explode(",",$sym); 
						$stringaray="";
						$i=0;
						while($i<count($symaray)-1){
							$stringaray .= "".$symaray[$i].",";
							$i++;
						}
						$newsub =  substr($stringaray,0,strlen($stringaray)-1);
?>									
<font class="questionTopic">คุณมีอาการเหล่านี้หรือไม่ เลือกได้มากกว่า 1 อาการ</font><br><br>
<?php				    $sql3 = "SELECT * FROM `symptom` WHERE Result_ID = '".$result["Aswer"]."' AND extra = '0' AND Symptom_ID NOT IN (".$newsub.");";
						$query3 =  mysql_query($sql3) or die ("Error Query [".$sql3."]");
?>
						<form action="blackEnd/analize2/resultDesease.php" target="iframe_target"  method="post" name="analizefrom">
<?php				 	while($result3 = mysql_fetch_array($query3)){
?>    					 		  <input class="inputCk" style="display:inline-block" type="checkbox" name="ck[]" value="<?php echo $result3["Symptom_ID"]; ?>" >
                                    <div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo $result3["Symptom_Name"]; ?></font></div><br /><br />
<?php	
						}
						
?>						 
                           	
							 <input type="hidden"  name="Main_ID" value="<?php echo($result2["Main_ID"]); ?>" />
                             <input type="hidden"  name="Aswer" value="<?php echo($result["Aswer"]); ?>" />
                             <input type="hidden"  name="sumstring" value="<?php echo($newsub); ?>" />                               				
                             <div class="questionSelect" onClick="result();submitform();" style="margin-left:200px"><font>ยืนยัน</font> </div>
                        </form>
<?php				}
				}else {
					if($_GET["choiced"]=='0'){
?><!-- ส่วนของที่ระบบไม่สามารถตรวจพบว่าเป็นโรคอะไรให้แสดงข้อมูล ไม่ตรงกับโรคใดๆในกลุ่มนี้-->
<?php					
							
							
							
					}else {
							$choice = $_GET["choiced"];
							$choicearay = explode(",",$choice); 
							$stringaray2="";
							$i=0;
							while($i<count($choicearay)-1){
								$stringaray2 .= "".$choicearay[$i].",";
								$i++;
							}
							$newsub2 =  substr($stringaray2,0,strlen($stringaray2)-1);
?>		
<font class="questionTopic">คุณมีอาการเหล่านี้หรือไม่ เลือกได้มากกว่า 1 อาการ</font><br><br>
<?php					    $sql3 = "SELECT * FROM `symptom` WHERE Result_ID = '".$result["Aswer"]."' AND extra = '0' AND Symptom_ID NOT IN (".$newsub2.");";
							$query3 =  mysql_query($sql3) or die ("Error Query [".$sql3."]");
?>						  <form action="blackEnd/analize2/resultDesease.php" target="iframe_target"  method="post" name="analizefrom">
<?php						 while($result3 = mysql_fetch_array($query3)){
?>							  		 <input class="inputCk" style="display:inline-block" type="checkbox" name="ck[]" value="<?php echo $result3["Symptom_ID"]; ?>" >
                                    	<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo $result3["Symptom_Name"];?></font></div><br /><br />
<?php			       	     }
?>
                             <input type="hidden"  name="Main_ID" value="<?php echo($result2["Main_ID"]); ?>" />
                             <input type="hidden"  name="Aswer" value="<?php echo($result["Aswer"]); ?>" />
                             <input type="hidden"  name="sumstring" value="<?php echo($newsub2); ?>" />    
                             <div class="questionSelect" onClick="result();submitform();" style="margin-left:200px"><font>ยืนยัน</font> </div>
                            </form>
<?php				}
				}
			}
	    }else if($result["Next_Node"]!=''&&$result["Aswer"]==''){
				$sql2 = "SELECT * FROM `symptom_tree` WHERE Symptom_ID = '".$result["Next_Node"]."'";
				$query2 =  mysql_query($sql2) or die ("Error Query [".$sql2."]");
				while($result2 = mysql_fetch_array($query2)){
?>					<font class="questionTopic"><?php echo($result2["Symptom_Name"].""); ?></font><br /><br />
<?php					$sql3 = "SELECT * FROM choice_tree WHERE  Symptom_Tree_ID = '".$result2["Symptom_ID"]."'";
					$query3 =  mysql_query($sql3) or die ("Error Query [".$sql3."]");
					$state = 0;
					while($result3 = mysql_fetch_array($query3)){
						$sql4 = "SELECT * FROM symptom_tree_like WHERE Symptom_Tree_ID = '".$result2["Symptom_ID"]."'";
						$query4 =  mysql_query($sql4) or die ("Error Query [".$sql4."]");
						$num=mysql_num_rows($query4); 
						if($num!=0&&$state==0){
							while($result4 = mysql_fetch_array($query4)){
								if($_GET["symptomed"]!='0'){
									$symptomed = $_GET["symptomed"].$result4["Symptom_ID"].",";
								}else {
									$symptomed = $result4["Symptom_ID"].",";
								}
?>
<div  class="questionSelect" style="display:inline-block"  onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result3["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($symptomed); ?>')" ><img src="images/ckIcon.png" width="50px" height="50px"/></div>
								<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php  echo($result3["Choice_Name"]."");?></font></div><br /><br /><br /><br /><br /><br />			
<?php							}
							$state=1;
						}else if($num!=0&&$state==1){
							$sql5 = "SELECT * FROM `choice_like` WHERE Choice_ID = '".$result3["Choice_ID"]."'";
							$query5 =  mysql_query($sql5) or die ("Error Query [".$sql5."]");
							$num2=mysql_num_rows($query5);
							if($num2!=0){
								 while($result5 = mysql_fetch_array($query5)){
									if($_GET["choiced"]!='0'){
										$symptomed2 = $_GET["choiced"].$result5["Symptom_ID"].",";
									}else {
										$symptomed2 = $result5["Symptom_ID"].",";
									}
?>
<div  class="questionSelect" style="display:inline-block"  onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result3["Choice_ID"]); ?>','<?php echo($symptomed2); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
							<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result3["Choice_Name"]."");?></font></div>		<br /><br />		<br /><br /><br /><br />
<?php								 }
							}else {
?>
<div  class="questionSelect" style="display:inline-block"  onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result3["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
							<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result3["Choice_Name"]."");?>	</font></div>	<br /><br />	<br /><br /><br /><br />	
<?php						 	}
							$state=1;
						}else if($num==0&&$state==0){
							$sql5 = "SELECT * FROM `choice_like` WHERE Choice_ID = '".$result3["Choice_ID"]."'";
							$query5 =  mysql_query($sql5) or die ("Error Query [".$sql5."]");
							$num2=mysql_num_rows($query5);
							if($num2!=0){
								 while($result5 = mysql_fetch_array($query5)){
									if($_GET["choiced"]!='0'){
										$symptomed2 = $_GET["choiced"].$result5["Symptom_ID"].",";
									}else {
										$symptomed2 = $result5["Symptom_ID"].",";
									}
?>
<div  class="questionSelect"  style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result3["Choice_ID"]); ?>','<?php echo($symptomed2); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
								<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result3["Choice_Name"]."");?></font></div>	<br /><br /><br /><br /><br /><br />			
<?php								 }
							}else {
?>
<div  class="questionSelect" style="display:inline-block" onClick="callblack('<?php echo($_GET["id"]); ?>','<?php echo($result3["Choice_ID"]); ?>','<?php echo($_GET["choiced"]); ?>','<?php echo($_GET["symptomed"]); ?>')"><img src="images/ckIcon.png" width="50px" height="50px"/></div>
							<div style="width:300px;height:auto;word-wrap:break-word;display:inline-block"><font class="aswer" ><?php echo($result3["Choice_Name"]."");?></font></div><br /><br /><br /><br /><br /><br />				
<?php						    }
						}
					}
				}
		}
	}
}
		