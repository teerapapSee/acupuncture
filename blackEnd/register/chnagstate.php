<?php 
if($_GET["id"]==1){
?>
 <font style="font-size:36px;margin-left:50px;position:relative;top:0px">บัตรประชาชน</font> 
               <div style="margin-left:310px;position:relative;top:-70px">
    	<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn2" type="file" class="upload" onChange="chang2()" name="toppicnewsimmage2"/>
		</div>
        </div><br/><font style="font-size:36px;margin-left:50px;position:relative;top:-70px">ใบประกอบโรคศิลป์</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn3" type="file" class="upload" onChange="chang3()" name="toppicnewsimmage3"/>
		</div>
        </div>
         <div id="newTopic" class="fontTopic" style="position:relative;top:-100px;left:310px" 
                onclick="senddata()">
                	<font style="font-size:30px;position:relative;top:10px;">สมัครสมาชิก</font>
                </div>
			</div>
<?php
}else if($_GET["id"]==2){
?>
 <font style="font-size:36px;margin-left:50px;position:relative;top:0px">บัตรประชาชน</font> 
               <div style="margin-left:310px;position:relative;top:-70px">
    	<input id="uploadFile2" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn2" type="file" class="upload" onChange="chang2()" name="toppicnewsimmage2"/>
		</div>
        </div><br/><font style="font-size:36px;margin-left:50px;position:relative;top:-70px">บัตรนักศึกษา</font> 
               <div style="margin-left:310px;position:relative;top:-140px">
    	<input id="uploadFile3" placeholder="Choose File" disabled="disabled" style="width:200px"/>
		<div class="fileUpload">
    		<span>เลือก</span>
    		<input id="uploadBtn3" type="file" class="upload" onChange="chang3()" name="toppicnewsimmage3"/>
		</div>
        </div>
         <div id="newTopic" class="fontTopic" style="position:relative;top:-100px;left:310px" 
                onclick="senddata()">
                	<font style="font-size:30px;position:relative;top:10px;">สมัครสมาชิก</font>
                </div>
			</div>
<?php
}else{
?>
<div id="newTopic" class="fontTopic" style="position:relative;top:0px;left:310px" 
                onclick="senddata()">
                	<font style="font-size:30px;position:relative;top:10px;">สมัครสมาชิก</font>
                </div>
			</div>
<?php
}
?>