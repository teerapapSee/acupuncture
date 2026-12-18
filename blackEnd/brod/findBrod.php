 				<script type="text/javascript">
				function change(){
					var urltop = window.location+"";
					var urltop = urltop.substr(urltop.indexOf("brod=")+5);
					window.open("newbord.php?brod="+urltop,'_self',false);
				}
                </script>
				<?php
						$bordName = "SELECT * FROM  main_brod WHERE main_brodID = '".$_GET["brod"]."'";
						$querybordName =  mysql_query($bordName) or die ("Error Query [".$bordName."]");
						while($resultbordName = mysql_fetch_array($querybordName)){
							if(strlen($resultbordName["main_brod_Name"]."")>100){
				?>
                <div class="HotTopic">
                	<font style="font-size:48px;"><?php echo($resultbordName["main_brod_Name"]); ?></font>
                </div> 
                <?php 
							}else{
				?>
                <div class="HotTopic">
                	<font><?php echo($resultbordName["main_brod_Name"]); ?></font>
                </div> 
                <?php			
							}				
						}
				?>
						<br>
               
                <div class="fontTopic">
                	<font style="font-size:30px;">ค้นหาหัวข้อจาก</font>
                </div>
                <br>
                <form method="post" action="blackEnd/brod/topicBrod.php" name="findbord" target="iframe_brod">
                <div>
                	
                    	<input type="radio" id="allBord" class="data_item" checked name="search" value="allBord">
                        <font style="margin-right:100px;font-size:28px;">หัวข้อทั้งหมด</font>
                        <input type="radio" id="keyWord" class="data_item" name="search" value="keyWord">
                        <font style="margin-right:100px;font-size:28px;">คำสำคัญ</font>
                    	<input type="radio" id="byID" class="data_item" name="search" value="byID">
                        <font style="font-size:28px;">รหัสกระทู้</font>
                </div>
                <br>
                <div style="width:300px;margin-left:190px;display:none" id="keyWodeText">                	
                    	<input type="text" name="textKeyWord" id="textKeyWord" placeholder="กรอก คำสำคัญที่ต้องการ">                    
                </div>
                 <div style="width:250px;margin-left:650px;display:none" id="byIDText">                	
                    	<input type="text" name="textByID" id="textByID" placeholder="กรอก รหัสกระทู้ที่ต้องการ">                    
                </div>
                <br>
                		<input type="radio" id="byAuthor" class="data_item" name="search" value="byAuthor">
                        <font style="margin-right:100px;font-size:28px;">ชื่อผู้ตั้งกระทู้</font>
                <br>
                <br>
                <div style="width:300px;margin-left:-380px;display:none" id="byAuthorText">                	
                    	<input type="text" name="textbyAuthor" placeholder="กรอก ชื่อผู้แต่งที่ต้องการ">                    
                </div>
                <br>
                <br>
                <div class="fontTopic" style="left:-355px;">
                	<font style="font-size:30px;">จัดเรียงโดย</font>
                </div>
                <br>
                	<input type="radio" class="sort" checked name="Sort" value="SortDate" style="margin-left:55px"><font style="margin-right:105px;font-size:28px;">วันที่และเวลา</font>
                    <input type="radio" class="sort" name="Sort" value="SortName"><font style="margin-right:150px;font-size:28px;">ชื่อ</font>
                    					
               		<input type="hidden" name="mainBrod" value="<?php echo($_GET["brod"]); ?>">
                <br>
                <br>
                
				<?php 
					if(isset($_SESSION["userID"])){
						if($_SESSION["userID"]!=""){
				?>
                <br>
                <br>
                <div id="findTopic" class="fontTopic" style="left:-300px;" 
                onClick="subfindFrom();document.findbord.submit();">
                	<font style="font-size:30px;position:relative;top:10px;">ค้นหา</font>
                </div>
                <div id="newTopic" class="fontTopic" style="left:-270px;" 
                onclick="change()">
                	<font style="font-size:30px;position:relative;top:10px;">ตั้ั้งกระทู้ใหม่</font>
                </div>
				<?php
						}else if($_SESSION["userID"]==""){
				?>
                <br>
                <br>
                <div id="findTopic" class="fontTopic" style="left:-350px;" 
                onClick="subfindFrom();document.findbord.submit();">
                	<font style="font-size:30px;position:relative;top:10px;">ค้นหา</font>
                </div>
                <?php
						}
					}else {
				?>
                <br>
                <br>
                <div id="findTopic" class="fontTopic" style="left:-350px;" 
                onClick="subfindFrom();document.findbord.submit();">
                	<font style="font-size:30px;position:relative;top:10px;">ค้นหา</font>
                </div>
                <?php
					}
				?>
                </form>
                
               	<br>
                <div id="topicResult" style="width:1000px;margin-left:-15px">     
                	 <iframe src="blackEnd/brod/topicBrodAll.php?brod=<?php echo($_GET["brod"]); ?>" width="1010px" height="750px;" scrolling="no"></iframe> 	                   
                </div>