<!doctype html>  
<html>
	<head>
    	<meta charset="utf-8">
        <title>Model Acupuncture points</title>
		<link href="css/model.css" rel="stylesheet" type="text/css" />
		
		<script src="js/three.min.js"></script>
		<script src="js/OBJLoader.js"></script>
        <script src="js/jquery-3.0.0.min.js"></script>
		<script src="js/jquery.mousewheel.js"></script>
        <?php include("blackEnd/main/connectdb.php"); 
		conndb(); ?>
		<?php include("js/scrollEvent.php"); ?>		
        <?php include("js/creatdiv.php"); ?>
		  <?php include("js/poitposition.php"); ?> 
        <?php include("js/eventlistener.php"); ?>     
	</head>
	<body>
    
    	<?php
		include("js/render.php") ?>
         <div class="switch-field" id="groupselectzoom" style="margin-left:520px;margin-top:-700px;">
      <div class="switch-title">ซูมอัตโนมัติ</div>
      <form id="zoomform">
      <input type="radio" id="switch_left" name="switch2" value="yes" checked/>
      <label for="switch_left">ใช่</label>
      <input type="radio" id="switch_right" name="switch2" value="no" />
      <label for="switch_right">ไม่ใช่</label>
      </form>
    </div>
      <div class="switch-field" id="groupchange" style="margin-left:400px;margin-top:-700px">
      <div class="switch-title">คลิกแล้วเปลี่ยนไปหน้าข้อมูล</div>
      <form id="changepageform">
      <input type="radio" id="switch_left2" name="switch3" value="yes" checked/>
      <label for="switch_left2">ใช่</label>
      <input type="radio" id="switch_right2" name="switch3" value="no" />
      <label for="switch_right2">ไม่ใช่</label>
      </form>
    </div>
    <div id="headTop" onMouseDown="onupdown()">มุมมองด้านบน</div>
    <div id="headUs" onMouseDown="ondowndown()">มุมมองปกติ</div>
    <div id="du28" onClick="showdu28()">Du.28 Yin Jiao</div>
    <div id="du282"><img src="model/Du-28-Gum-Intersection-YINJIAO-Acupuncture-Points-1.jpg" style="max-width:300px;max-height:300px"></div>
     <div id="exitdu28" onClick="notshowextrapoit()">X</div>
    <div id="ren1" onMouseDown="showren1()">Ren.1 Hui Yin</div>
    <div id="ren12"><img src="model/78c0e925-5e2a-48ca-a4a9-89b58196fa3b.jpg" style="max-width:300px;max-height:300px"></div>
     <div id="exitren12" onClick="notshowextrapoit()">X</div>
    <div id="k1" onMouseDown="showk1()">K.1 Yong Quan</div>
     <div id="k12"><img src="model/k1.jpg" style="max-width:300px;max-height:300px"></div>
     <div id="exitk12" onClick="notshowextrapoit()">X</div>
    <div id="armandfootdiv">
    <div class="armandfootcon" id="armandfootconon" onMouseDown="armandfootconupdown()"></div>
    <div class="armandfootcon" id="armandfootcondown" onMouseDown="armandfootcondowndown()"></div><br/>
    <div class="armandfootcon" id="armandfootconleft" onMouseDown="armandfootconleftdown()">ด้านซ้าย</div>
    <div class="armandfootcon" id="armandfootconright" onMouseDown="armandfootconrightdown()">ด้านขวา</div>
    </div>
    <a id="handleft" class="controlbutton" style="display:none;top:20px;left:810px" onMouseDown="leftarmdown();" onMouseUp="leftarmup();"><img src="images/left.png" width="20" height="20"></a>
    <a id="handright" class="controlbutton" style="display:none;top:20px;left:890px" onMouseDown="rightarmdown();" onMouseUp="rightarmup();"><img src="images/right.png" width="20" height="20"></a>
	</body>
</html>




