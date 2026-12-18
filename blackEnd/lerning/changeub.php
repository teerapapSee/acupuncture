 <font style="font-size:48px">เลือกโรคย่อย</font>&nbsp;&nbsp;&nbsp;&nbsp;
                <select style="width:300px" id="subdeselected">
            <?php
            error_reporting( error_reporting() & ~E_NOTICE ); 
			@session_start(); 
			include("../main/connectdb.php");	
			conndb();
			
			$num = 0;
			$bordName = "SELECT * FROM  result_disease WHERE Main_ID = '".$_GET["idde"]."' AND noResult = '0'";
			$querybordName =  mysql_query($bordName) or die ("Error Query [".$bordName."]");
			while($resultbordName = mysql_fetch_array($querybordName)){
			?>
            <option value="<?php echo $resultbordName["Result_ID"]; ?>"><?php echo $resultbordName["Result_Name"]; ?></option>
            <?php
				$num++;
			}
			if($num==0){
			?>
            <option value="0">ไม่พบข้อมูล</option>
            <?php
			}
			?>
                </select>
            <br/><br/><br/>
              <?php
			 if($num!=0){
				 if(isset($_SESSION["userID"])){
					if($_SESSION["userID"]==""){
						?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
					}else{
						$DataUser = "SELECT * FROM user WHERE user_ID = '".$_SESSION["userID"]."'";
						$queryDataUser =  mysql_query($DataUser) or die ("Error Query [".$DataUser."]");
						while($resultDataUser = mysql_fetch_array($queryDataUser)){	
							if($resultDataUser["state"]=='doctor'||$resultDataUser["state"]=='student'){
								$menuDoctor2 = "SELECT * FROM  image_doctor_confirm WHERE userID = '".$_SESSION["userID"]."'";
								$queryMenuDoctor2 =  mysql_query($menuDoctor2) or die ("Error Query [".$menuDoctor2."]");
								while($resultMenuDoctor2 = mysql_fetch_array($queryMenuDoctor2)){
									if($resultMenuDoctor2["state_allow"]=='yes'){
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(1)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}else{
										?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}
								}
							}else if($resultDataUser["state"]=='admin'){
								if(isset($_GET["id"])){
									if($_GET["id"]==1){
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(1)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}else{
									?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
									}
								}else {
								?>
                                <font style="font-size:38px;">ข้อมูลไม่ถูกต้อง</font>
                                <?php
								}
							}else{
								?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                <?php
							}
						}
						
					}
				}else{
					?>
                                     <div id="newTopic" class="fontTopic" style="left:0px;" onclick="showresultde(2)">
                						<font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
               						 </div>
                                    <?php
				}
			 }
			?>