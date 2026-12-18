<?php
if($_GET["id"]==1){
?>

 <div class="HotTopic" style="margin-left:250px;">
        <font style="font-size:48px;">เลือกข้อมูล</font>
    </div>
    <div id="changinlist2">
        <select style="width:300px;" id="acupuntrue">
        <?php 
		include("../main/connectdb.php");	
		conndb();
        $bord = "SELECT * FROM `acupuncture`";
        $querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
        while($resultBord = mysql_fetch_array($querybord)){
        ?>
        <option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
        <?php		
        }
        ?>
        </select>
        <br/>
    <div id="newTopic" class="fontTopic" style="left:0px;" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
    </div>
	
<?php
}else if($_GET["id"]==2){
?>
<br/><br/>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:0px;" placeholder="ใส้่รหัสของจุด" 
name="editbordtext"/><br/>
<div id="newTopic" class="fontTopic" style="left:0px;top:-50px" onClick="finddatainput(2)">
    <font style="font-size:30px;position:relative;top:10px;">ค้นหาข้อมูล</font>
    </div>
 <div class="HotTopic" style="margin-left:250px;position:relative;top:-50px">
        <font style="font-size:48px;">เลือกข้อมูล</font>
    </div>
    <div id="changinlist2" style="position:relative;top:-50px">
        <select style="width:300px;" id="acupuntrue">
        <?php 
		include("../main/connectdb.php");	
		conndb();
        $bord = "SELECT * FROM `acupuncture`";
        $querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
        while($resultBord = mysql_fetch_array($querybord)){
        ?>
        <option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
        <?php		
        }
        ?>
        </select>
        <br/>
    <div id="newTopic" class="fontTopic" style="left:0px;" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
    </div>
	
<?php
}else if($_GET["id"]==3){
?>
<br/><br/>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:0px;" placeholder="ใส่ชื่อภาษาไทย" name="editbordtext"/><br/>
<div id="newTopic" class="fontTopic" style="left:0px;top:-50px" onClick="finddatainput(3)">
    <font style="font-size:30px;position:relative;top:10px;">ค้นหาข้อมูล</font>
    </div>
 <div class="HotTopic" style="margin-left:250px;position:relative;top:-50px">
        <font style="font-size:48px;">เลือกข้อมูล</font>
    </div>
    <div id="changinlist2" style="position:relative;top:-50px">
        <select style="width:300px;" id="acupuntrue">
        <?php 
		include("../main/connectdb.php");	
		conndb();
        $bord = "SELECT * FROM `acupuncture`";
        $querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
        while($resultBord = mysql_fetch_array($querybord)){
        ?>
        <option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
        <?php		
        }
        ?>
        </select>
        <br/>
    <div id="newTopic" class="fontTopic" style="left:0px;" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
    </div>
	
<?php
}else if($_GET["id"]==4){
?>
<br/><br/>
<input type="text"  style="width:300px;position:relative;top:-40px;display:block;margin-left:0px;" placeholder="ใส้่ชื่อภาษาอังกฤษ" name="editbordtext"/><br/>
<div id="newTopic" class="fontTopic" style="left:0px;top:-50px" onClick="finddatainput(4)">
    <font style="font-size:30px;position:relative;top:10px;">ค้นหาข้อมูล</font>
    </div>
 <div class="HotTopic" style="margin-left:250px;position:relative;top:-50px">
        <font style="font-size:48px;">เลือกข้อมูล</font>
    </div>
    <div id="changinlist2" style="position:relative;top:-50px">
        <select style="width:300px;" id="acupuntrue">
        <?php 
		include("../main/connectdb.php");	
		conndb();
        $bord = "SELECT * FROM `acupuncture`";
        $querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
        while($resultBord = mysql_fetch_array($querybord)){
        ?>
        <option value="<?php echo $resultBord["AcupunctureID"];  ?>"><?php echo ($resultBord["PassName"]."&nbsp;&nbsp;&nbsp;".$resultBord["EngName"]."&nbsp;&nbsp;&nbsp;(".$resultBord["name"].")"); ?></option>
        <?php		
        }
        ?>
        </select>
        <br/>
    <div id="newTopic" class="fontTopic" style="left:0px;" onClick="acudata()">
    <font style="font-size:30px;position:relative;top:10px;">ศึกษาข้อมูล</font>
    </div>
    </div>
	
<?php
} 
?>
