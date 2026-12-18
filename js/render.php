<script type="text/javascript">
	var ckleftarm = false;
	var ckrightarm = false;
	
	/*ส่วนแสดงผล หน้าจอการโหลดข้อมูลและส่วนบรรจุองค์ประกอบทั้งหมด*/
	var loading,imloading,padding,all,processload;
	/*สร้างตัวแปรเพื่อจัดการเรื่องการเรนเดอภาพสามมิติและการจัดมุมกล้อง*/
	var camera, renderer, scene;
	/*ตัวแปรกำหนดสปีดความเร็วของการซูม*/
	var camerayspeed = 5;
	var camerazspeed = 5;
	/*ตัวแปรกำหนดความกว้างและความยาวของส่วนเรนเดอที่แสดงภาพสามมิติ*/
	var W = 800;
	var H = 700;
	/*ตัวแปร ครึ่งนึงของความกว้างและความยาวใช้ในการกำหนดพิกัดในไลบรารี three.js*/
	var HW = W/2;
	var HH = H/2;
	/*ตัวแปรที่จัดการเรื่องของการตรวจจับเปอเซ็นการดาว์โหลดโมเดล*/
	var manager = new THREE.LoadingManager();
	/*ตัวแปรที่เรียกใช้ OBJLoader เพื่อใช้ในการโหลด 3d เข้าสู้เว็บไซต์*/
	var loader = new THREE.OBJLoader();
	/*ตัวแปรนับจำนวนโมเดลว่าโหลดเข้ามาครบทุกตัวหรือยัง*/
	var cmodel_count = 0;
	/*ตัวแปรเอเรย์เก็บรายชื่อไฟล์โมเดลและพื้นผิวเพื่อเตรียมโหลดเข้าสู่เว็บไซต์*/
	var obj_txfiles = ["model/bodyman.bmp","model/arm.bmp","model/head.bmp","model/leg.bmp"];
	var obj_files = ["model/manbody.obj","model/arm.obj","model/head.obj","model/leg.obj"];
	/*ตัวแปรตัวสอบความพร้อมของการแสดงแบบจำลอง*/
	var ready = false;
	/*ตัวแปรจัดกลุ่มของโมเดลและจุดฝังเข็ม*/
	var object = new THREE.Object3D();
	var objecthand = new THREE.Object3D();
	var objecthead = new THREE.Object3D();
	var objectleg = new THREE.Object3D();
	/*ตัวแปรเรียกใช้เรย์แคสเตอร์ ตรวจจับการชนกันของวัตุหรือเมาส์*/
	var ray = new THREE.Raycaster();
	/*ตรวจแปรเก็บค่ารหัส จุดฝังเข็มด้านซ้ายหรือด้านขวา ณ ขณะชน*/
	var indexleft = -1;
	var indexright = -1;
	/*ตัวแปรกำหนดแสง มี อยู่ 4 ตำแหน่งแหล่งกำเนิดแสง*/
	var light1,light2,light3,light4;
	/*ตัวแปรเก็บวัตถุ 2d ที่เป็นจุดฝังเข็มจำนวน 361 จุดต่อด้าน ด้านซ้าย,ด้านขวา*/
	var poitleft = new Array(361);
	var poitright = new Array(361);
	/*ตัวแปรจัดเก็บตำแหน่งเมาส์ x และ y */
	var mouse = new THREE.Vector2();
	/*ตัวแปรจัดการเรื่องการหมุนของกลุ่มโมเดล*/
	var targetRotation = 0;
	var targetRotationOnMouseDown = 0;
	var mouseX = 0;
	var mouseXOnMouseDown = 0;
	/*ตัวแปรตรวจสอบสถานะการหมุนของโมเดล*/
	var ckbodymove = false;
	/*ตัวแปรตรวจสอบสถานะการแสดงส่วนของโมเดล ลำตัว หัว แขน ขา*/
	var ckbody = true;
	var ckhand = false;
	var ckhead = false;
	var ckleg = false;
	/*ตัวแปรตรวจสถานะของการกดปุ่มดูจุดฝังเข็มในเมนูมุมมองโมเดล ลำตัว หัว แขน ขา*/
	var ckallac = true;
	var ckbody2 = false;
	var ckhand2 = false;
	var ckhead2 = false;
	var ckleg2 = false;
	/*ตัวแปรตรวจสอบสถานะของเมาส์ ว่าอยู่จุดเดิมหรือไม่เพื่อทำการสลับเปลี่ยนสีของจุดฝังเข็มที่เลือก เพื่อเข้าสู่ สีดำ คือ ปกติ สีแดง คือถูกเลือก*/
	var beforemousex,beforemousey;
	/*ตัวแปรเก็บค่ามุมมองของส่วนโมเดล ณ ขณะนั้น โดยใช้กับ แขน และ ขา ซึ่งไม่สามารถหมุนโมเดลได้*/
	var ckviewhead = 1;
	var ckviewleg = 1;
	/*ตัวแปรตัวสอบสถานะการซุมของแต่ละมุมมองของโมเดลแขน ระยะการซุมจะไม่เท่ากัน*/
	var ckarm = 1;
	/*ตัวแปร div เมนูหลัก มุมมองโมเดล*/
	var hiddinselectdiv;
	/*ตัวแปร div กรอบใหญ่ของ มุมมองโมเดล*/
	var selectdiv;
	/*ตัวแปร ปุ่มกลับไปยังปุ่มเมนูหลักมุมมองโมเดล*/
	var selectdivback,selectdivbackpic;
	/*ตัวแปร เมนูย่อย มุมมองโมเดลเพื่อเข้าสู่ตัวเลือกส่วนแสดงโมเดล*/
	var selectOne;
	/*กรอบของ เมนูย่อย มุมมองโมเดล*/
	var inSelectOne;
	/*ตัวแปรจัดการเรื่องคำอธิบายใต้ปุ่มเลือกดูมุมมองของส่วนของโมเดล*/
	var allInoneSelect,selectontTopname,inallInoneSelect,underSelect;
	/*ปุ่มย้อนกลับเมนูมุมมองโมเดล*/
	var inSelectOneToSelectBlack;
	var inSelectOneToSelectBlackpic;
	/*ปุ่มเลือกแสดงส่วนลำตัว*/
	var inSelectOneToSelectBody;
	var inSelectOneToSelectBodypic;
	/*ตัวแปรตรวจสอบสถานะการซูมเข้าแสดงจุดฝังเข็ฒอัตนโนมัต ส่วนลำตัว*/
	var ckzoompoitbody = false;
	/*ปุ่มเลือกแสดงส่วนหัว*/
	var inSelectOneToSelectHead;
	var inSelectOneToSelectHeadpic;
	/*ปุ่มเลือกแสดงส่วนแขน*/
	var inSelectOneToSelectArm ;
	var inSelectOneToSelectArmpic;
	/*ปุ่มเลือกแสดงส่วนขา*/
	var inSelectOneToSelectLeg ;	
	var inSelectOneToSelectLegpic ;
	/*กรอบแสดงรายชื่อจุดฝังเข็มของส่วนที่เลือก*/
	var divToppicmodelview,divToppicmodelviewHTML,viewALL,viewALLPic,divacviewModelAll;
	/*ปุ่มแสดงรายชื่อจุดฝังเข็ม*/
	var divacupuncture = Array();
	/*ตัวแปรจัดเก็บรายชื่อจุดฝังเข็ม ส่วนลำตัว*/
	var selectpoitbodyac = Array();
	/*ตัวแปรจัดเก็บรายชื่อจุดฝังเข็ม ส่วนหัว*/
	var selectpoitheadac = Array();
	/*ตัวแปรจัดเก็บรายชื่อจุดฝังเข็ม ส่วนลำแขน*/
	var selectpoitarmac= Array();
	/*ตัวแปรจัดเก็บรายชื่อจุดฝังเข็ม ส่วนเท้า*/
	var selectpoitfootac= Array();
<?php					
	$acupuncture = "SELECT * FROM acupuncture_body";
	$queryacupuncture =  mysql_query($acupuncture) or die ("Error Query [".$acupuncture."]");
	$numbodyacupuncture = 0;
	$numheadacupuncture = 0;
	$numarmacupuncture = 0;
	$numfootacupuncture = 0;
	while($resultacupuncture = mysql_fetch_array($queryacupuncture)){
		if($resultacupuncture["secment"]=="body"){
?>
	/*จัดเก็บ ข้อมูลจุดฝังเข็มส่วนลำตัว*/
	selectpoitbodyac[<?php echo $numbodyacupuncture; ?>]=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>;
<?php
			$numbodyacupuncture++;
		}else if($resultacupuncture["secment"]=="head"){
?>
	/*จัดเก็บ ข้อมูลจุดฝังเข็มส่วนลำหัว*/
	selectpoitheadac[<?php echo $numheadacupuncture; ?>]=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>;
<?php
			$numheadacupuncture++;				
		}else if($resultacupuncture["secment"]=="arm"){
?>
	/*จัดเก็บ ข้อมูลจุดฝังเข็มส่วนลำแขน*/
	selectpoitarmac[<?php echo $numarmacupuncture; ?>]=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>;
<?php
			$numarmacupuncture++;				
		}else if($resultacupuncture["secment"]=="foot"){
?>
	/*จัดเก็บ ข้อมูลจุดฝังเข็มส่วนขา*/
	selectpoitfootac[<?php echo $numfootacupuncture; ?>]=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>;;
<?php
			$numfootacupuncture++;				
		}
	}
?>
	/*ตัวแปร เมนูย่อย มุมมองเส้นลมปราณเพื่อแสดง จุดผังเข็ม ณ เส้นลมปราณนั้นๆ เมนูย่อยของมุมมองโมเดล*/
	var selectTwo;
	/*กรอบของเมนูย่อย มุมมองเส้นลมปราณ*/
	var inSelectTwo;
	/*ปุ่มย้อนกลับของ มุมมองเส้นลมปราณ*/
	var buttonInSelectTwoBlack,buttonInSelectTwoBlackPic;	
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
	/*ปุ่มเลือกเส้นลมปราณแต่ละเส้น*/
	var buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>,ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML;
	/*กรอบแสดงเมนูย่อยของตัวเลือกเส้นลมปราณแต่ละเส้น*/
	var ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut;
	/*ปุ่มย้อนกลับและแสดงชื่อเส้นลมปราณ*/
	var buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On;
	/*ปุ่มแสดงตัวเลือกของส่วนโมเดล ลำตัว แขน ขา หัว ที่เส้นลมปราณนั้นๆ ผ่าน*/
	var allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>,allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>,allacmer<?php echo $resultmeridian["meridianID"]; ?>,allacmerHTML<?php echo $resultmeridian["meridianID"]; ?>,bodyacmer<?php echo $resultmeridian["meridianID"]; ?>,bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>,headacmer<?php echo $resultmeridian["meridianID"]; ?>,headacmerpic<?php echo $resultmeridian["meridianID"]; ?>,armacmer<?php echo $resultmeridian["meridianID"]; ?>,armacmerpic<?php echo $resultmeridian["meridianID"]; ?>,footacmer<?php echo $resultmeridian["meridianID"]; ?>,footacmerpic<?php echo $resultmeridian["meridianID"]; ?>;
	/*แถบแสดงสถานะว่า ณ ขณะนี้รายชื่อจุดฝังเข็ม ณ เส้นลมปราณที่แสดงนั้นอยู่ส่วนใดของโมเดล*/
	var statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>;
	/*กรอบ แสดงรายชื่อจุดฝังเข็มของแต่ละเส้นลมปราณ*/
	var allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>;	
	/*ปุ่มแสดงรายชื่อจุดฝังเข็มของแต่ละเส้นลมปราณ*/
	var divMeridian<?php echo $resultmeridian["meridianID"]; ?> = Array();
	/*ตัวแปรอ้างอิงตำแหน่งว่า ปุ่มแสดงจุดฝังเข็มนี้รหัสจุดเป็นอะไร*/
	var referentMer<?php echo $resultmeridian["meridianID"]; ?> = Array();
	/*เก็บรายชื่อจุดฝังเข็ม*/
	var acMeridian<?php echo $resultmeridian["meridianID"]; ?> = Array();
	/*ตัวแปรตรวจสอบว่า ณ ขณะนี้เมนูเส้นลมปราณได้ถูกกดแล้วให้ทำการเปลี่ยนจุดฝังเข็มที่เส้นลมปราณนั้นๆผ่านเป็นสีแดง*/	
	var ckmeridian<?php echo $resultmeridian["meridianID"]; ?> = false;	
<?php 	
		$meridian2 = "SELECT * FROM acupuncture WHERE meridianID = '".$resultmeridian["meridianID"]."'";
		$querymeridian2 =  mysql_query($meridian2) or die ("Error Query [".$meridian2."]");
		$nummeridian2 = 0;
		while($resultmeridian2 = mysql_fetch_array($querymeridian2)){
?>
	/*จัดเก็บรายชื่อจุดฝังเข็มของแต่ละเส้นลมปราณ*/
	acMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>] = <?php echo ($resultmeridian2["AcupunctureID"]-1); ?>;
	
<?php 
			$nummeridian2++;
		}
	}
?>
	/*ตัวแปรตรวจสอบสถานะการซุมจุดฝังเข็มของเส้นลมปราณว่าซุมต่อไปหรือกลับเข้าสู่สถานะปกติ*/
	var ckselectmeridian = false;
	/*ตัวแปร เมนูย่อย มุมมองของโรค เมนูย่อยของมุมมองโมเดล*/
	var selectThree;
	/*ตัวแปรกรอบของเมนูย่อยในมุมมองโรค*/
	var inSelectThree;	
	/*ปุ่มย้อนกลับของเมนูมุมมองโรค*/
	var backdisease,backdiseasepic;
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
			
?>
	/*ตัวแปรจัดเก็บข้อมูลจุดฝังเข็มของแต่ละโรค โดย โรคย่อยจะใช้จุดฝังเข็มของโรคหลักเดียวกันทำให้ต้องมีการสร้างตัวแปรขึ้นมาสำรองข้อมูลและพักข้อมูลไว้ มีการจัดเก็บข้อมูล 2 ครั้ง*/
	var deseasac<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var backupd<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var sumdeac<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	/*ตัวแปรตรวจสอบสถานะว่าปุ่มตัวเลือกของแต่ละโรคถูกกดเพื่อแสดงจุดฝังเข็มที่โรคนั้นใช้เป็นสีแดง*/
	var ckdeseas<?php echo $resultdisease2["Result_ID"]; ?> = false;
<?php			
		}		
	}
?>
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
			$disease3 = "SELECT * FROM disease_acupuncture WHERE Main_ID = '".$resultdisease["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;			
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
?>
	/*รับข้อมูลจุดฝังเข็ม กลุ่มโรคหลัก */
	deseasac<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = <?php echo ($resultdisease3["AcupunctureID"]-1); ?>;
<?php
				$numdisease3++;
			}
		}		
	}
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
			$disease3 = "SELECT * FROM sup_disease_acupuncture WHERE Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;			
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
?>
	/*รับข้อมูลจุดฝังเข็ม กลุ่มโรคย่อย*/
	backupd<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = <?php echo ($resultdisease3["AcupunctureID"]-1); ?>;
<?php
				$numdisease3++;
			}
		}		
	}
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
	/*รวมข้อมูลจุดฝังเข็มของโรคหลัก หมายถึงโรคย่อยของโรคหลักนี้ใช้จุดเดียวกัน มาไว้ที่ตัวแปรเดียวกันกับโรคย่อย*/
	for(var i =0;i<deseasac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
		sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.push(deseasac<?php echo $resultdisease2["Result_ID"]; ?>[i]);
	}
	/*รวมข้อมูลจุดฝังเข็มของโรคย่อย ซึ่งโรคย่อยแต่ละโรคย่อยจะแตกต่างกัน มาไว้ที่ตัวแปรเดียวกันกับโรคหลัก*/
	for(var i =0;i<backupd<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
		sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.push(backupd<?php echo $resultdisease2["Result_ID"]; ?>[i]);
	}
<?php
		}		
	}
	$numquerydisease2 = 0;
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
?>
	/*ปุ่มเลือกกลุ่มโรคหลัก*/
	var maindisease<?php echo $resultdisease["Main_ID"]; ?>,maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>;
	/*กรอบของเมนูเลือกกลุ่มโรคหลัก*/
	var maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>;
	/*ปุ่มย้อนกลับ ของกลุ่มโรคหลัก*/
	var maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>,maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>;
<?php 	
		
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
	/*ปุ่มเลือกโรคย่อย*/
	var subdisease<?php echo $resultdisease2["Result_ID"]; ?>,subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML;
	/*กรอบของเมนูโรคย่อย*/
	var subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out;	
	/*ปุ่มย้อนกลับของโรคย่อยและแสดงชื่อโรคย่อย*/
	var subdisease<?php echo $resultdisease2["Result_ID"]; ?>On;
	/*ปุ่มแสดงเลือกส่วนต่างๆของโมเดล ลำตัว แขน ขา แขน ที่จุดฝังเข็มอยู่ ที่โรคย่อยนั้นๆใช้*/	
	var subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบแสดงสถานะว่า ณ ตอนนี้เลือกดูจุดฝังเข็มของโรคย่อยส่วนใด*/
	var subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบบอกว่าจุดฝังเข็มกลุ่มนี้คือจุดหลัก*/
	var subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบบบอกว่าจุดฝังเข็มกลุ่มนี้คือ จุดเสริม*/
	var subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>;
	/*กรอบ บรรจุ รายชื่อจุดฝังเข็มของโรคย่อยนั้นๆ*/	
	var allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button;
	/*ปุ่ม จุดฝังเข็มที่โรคย่อยนั้นๆใช้*/
	var divsubdisease<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	
	
	
	/*ปุ่มเลือกโรคย่อย*/
	var subdiseasetwo<?php echo $numquerydisease2; ?>;
	var subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML;
	/*กรอบของเมนูโรคย่อย*/
	var subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out;	
	/*ปุ่มย้อนกลับของโรคย่อยและแสดงชื่อโรคย่อย*/
	var subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On;
	/*ปุ่มแสดงเลือกส่วนต่างๆของโมเดล ลำตัว แขน ขา แขน ที่จุดฝังเข็มอยู่ ที่โรคย่อยนั้นๆใช้*/	
	var subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบแสดงสถานะว่า ณ ตอนนี้เลือกดูจุดฝังเข็มของโรคย่อยส่วนใด*/
	var subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบบอกว่าจุดฝังเข็มกลุ่มนี้คือจุดหลัก*/
	var subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>;
	/*แถบบบอกว่าจุดฝังเข็มกลุ่มนี้คือ จุดเสริม*/
	var subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>;
	/*กรอบ บรรจุ รายชื่อจุดฝังเข็มของโรคย่อยนั้นๆ*/	
	var allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>;
	var subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button;
	/*ปุ่ม จุดฝังเข็มที่โรคย่อยนั้นๆใช้*/
	var divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	/*ตัวแปรจัดเก็บรายชื่อจุดฝังเข็มแยกตามส่วนของโมเดล ณ โรคย่อยนั้นๆ แบ่งเป็นจุดหลักและจุดเสริม*/	
	var submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var submainpoithead<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?> = Array();
	var subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?> = Array();
<?php
			$numquerydisease2++;
		}
	}
?>
	
	
	var nameofdisesefind= Array();
	
	/*ตัวแปรตรวจสอบสถานะการซุมจุดฝังเข็มของโรคย่อยว่าซุมต่อไปหรือกลับเข้าสู่สถานะปกติ*/
	var ckselectdeseas = false;
	/*เมนูหลัก ค้นหาจุดฝังเข็ม*/
	var hiddinselectpoitdiv;
	/*กรอบ เมนูค้นหาจุดฝังเข็ม*/
	var selectpoitdiv;
	/*ปุ่มย้อนกลับ เมนูจุดฝังเข็ม*/
	var selectpoitdivback,selectpoitdivbackpic;
	/*ส่วนของตรวจสอบสถานะการกดปุ่มดูเฉพาะจุด*/
	var indextoshow = -1;
	var ckselectpoittoshow = false;
	/*กรอบสีฟ้า เมนูค้นหาจุดฝังเข็ม*/	
	/*ส่วนการค้นหาจุดฝังเข็ม*/
	var selectpoitall,selectpoitallinnerHTML,selectpoitallOut,selectpoitallOutback,selectpoitallOutbackpic;	
	var selectpoitallalldiv,selectpoitallfinddiv;
	var selectqfinddiv;
	var selectqfindout;
	var findidpoitq;
	var findnamepoitq;
	var findnamengpoitq;
	var findtextqfinddiv;
	var findtextq;
	var findpoitallshowdivout;
	var findpoitallshowdiv = Array();
	var acpasssend = Array();
	var acpasssmallsend = Array();
	var acnamesend = Array();
	var acnameengsend = Array();
	var acnameengsmallsend = Array();
	var acidsend = Array();
	var groupfindnow = Array();
	var ckgroupfindnow = false;	
	/*ส่วนค้นหาโรค*/
	var selectpoitdesese,selectpoitdeseseinnerHTML,selectpoitdeseseOut,selectpoitdeseseOutback,selectpoitdeseseOutbackpic;
	var selectpoitdesesealldiv,selectpoitdesesefinddiv;
	var selectpoitdeseseqfinddiv;
	var selectpoitdesesefindtextq;
	var selectpoitdesesefindpoitallshowdivout; 
	/*ปุ่มควบคุมการเคลื่อนที่ของโมเดล ซูม ย่อ ขึ้น ลง ซ้าย ขวา*/
	var control,zoomin,zoominimage,zoomout,zoomoutimage,up,upimage,down,downimage;
	var ckzoomin = false;
	var ckzoomout = false;
	var ckup = false;
	var ckdown = false;
	/*สถานะตัวสอบการกดปุ่มเลือก ซูมอัตโนมัติ คลิกแล้วเปลี่ยนหน้า*/
	var ckzoominandout = true;
	var ckclicktochange = true;
	/*กล่องข้อความแสดงเมื่อเมาส์ไปอยู่เหนือจุดฝังเข็ม*/
	var showdatapoit;
	var passac = Array();
	/*การตรวจสอบการส่งค่า get มาจากระบบวิเคราะห์โรค*/
	var urltop = window.top.location+"";
	if(urltop.indexOf("poit=")!=-1){
		var statesendpoiturl = true;
		ckselectdeseas = true;
		var urlsecment = urltop.split ( "," );
		var maindesend = urlsecment[0]+"";
		var subdesend = urlsecment[1]+"";
		var mainacsendbackup = urlsecment[2]+"";
		var subacsendbackup = urlsecment[3]+"";
		var mainacsendbackup2 = mainacsendbackup.substr(1,mainacsendbackup.length-3);
		var sumpoitsend = Array();
		var sumpoitsendi=0;
		if(mainacsendbackup2!=""){
			var mainacsend = mainacsendbackup2.split ( "|" );
			mainacsend = mainacsend.sort(function (a, b) {  return a - b;  });
			for(var i = 0;i<mainacsend.length;i++){
				sumpoitsend[sumpoitsendi] = mainacsend[i];
				sumpoitsendi++;
			}
			var toppicmainpoitsend;
			var showdescliptionpoitacmain = Array();
		}
		var subacsendbackup2 = subacsendbackup.substr(1,subacsendbackup.length-3);
		if(subacsendbackup2!=""){
			var subacsend = subacsendbackup2.split ( "|" );
			subacsend = subacsend.sort(function (a, b) {  return a - b;  });
			for(var i = 0;i<subacsend.length;i++){
				sumpoitsend[sumpoitsendi] = subacsend[i];
				sumpoitsendi++;
			}
			var toppicsubpoitsend;		
			var showdescliptionpoitacsub = Array();
		}
		
		
		
		
		
		
		var showdescliptionpoit,showdescliptionpoitToppic;
		
		
		var ckdesesesendid = Array();
		var ckdesesesend = Array();
<?php
	$disease2 = "SELECT * FROM result_disease WHERE noResult = '0'";
	$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
	$numdisease2 = 0;
	while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
		ckdesesesendid[<?php echo $numdisease2; ?>] = <?php echo $resultdisease2["Result_ID"]; ?>;
		ckdesesesend[<?php echo $numdisease2; ?>] = "<?php echo $resultdisease2["Result_Name"]; ?>";
<?php
		$numdisease2++;
	}
?>
	
		
		var divacsendgroup;
	
	}
	var showhelpscrolldiv,showhelpscrollimg;
			
	init();
	render();
	/*ฟังก์กำหนดค่าเริ่มต้น*/			
	function init(){
		/*การสร้าง div ส่วนต่างๆของโปรแกรม*/	
		creatLoadingDiv();
		creatDivOfContent();
		creatdivselectpoit();
		creatDivOfSelector();			
		creatDivOfControls();				
		/*สร้างตัวแปรกล้อง ตัวแปรฉาก ตัวแปรการดำเนินกิจกรรม แสง*/
		camera = new THREE.PerspectiveCamera(45,W/H,1,10000);
		scene = new THREE.Scene();
		renderer = new THREE.WebGLRenderer({ alpha: true });
		renderer.setSize(W, H);
		cameraView();				
		positionLight();
		/*นำส่วนของ ตัวแปรการดำเนินกิจกรรม ลงใน html ในรูปของ text canvas*/
		divrender1.appendChild(renderer.domElement);	
		divrender1.style.zIndex="20";	
		/*ทำการโหลดโมเดลเข้าสู่ฉาก*/				
		for(var i=0;i<obj_files.length;i++){
			console.log("loading .. "+obj_files[i]);
			obj_Loader(obj_files[i],obj_txfiles[i]);
		}
		/*ตัวแปรที่เก็บค่าจุดฝังเข็มในรูปแบบของเอเรย์*/
		createpoit();
		/*เริ่มต้นโปรแกรม จะมีการโหลดโมเดลร่างกายเข้ามาอันดับแรกจึงเรียกใช้ค่าตำแหน่งจุดฝังเข็มที่อยู่ร่างกายก่อน*/				
		positionpoitbody();
		/*ดักจับเหตุการณ์ต่างๆ*/
		addListener();
		/*การตรวจสอบว่ามีการส่งค่า GET มาที่ url หรือไม่หากใช่ให้ทำการเซตค่าจุดที่ส่งมาเป็นสีแดง*/
		/*ทำการดึงข้อมูลข้อมูลจุดฝังจากฐานข้อมูลมาเก็บไว้ในตัวแปรเอเรย์จุดฝังเข็ม*/
	}
	/*ฟังก์ชันกำหนดตำแหน่งของกล้อง*/
	function cameraView(){
		/*ตั้งค่ามุมกล้องในการฉายมาที่โมเดล*/
		camera.position.x = 0;
		camera.position.y = 300;
		camera.position.z = 800;
	}
	/*ฟังก์การสร้างแสงและตำแหน่งของแสง*/
	function positionLight(){
		/*สร้างแหล่งกำเนิดแสงตัวที่ 1,2,3,4 ตามลำดับ*/
		light1 = new THREE.PointLight( 0xffffff, 1, 2000 );
		scene.add(light1);
		light2 = new THREE.PointLight( 0xffffff, 1, 2000 );
		scene.add(light2);
		light3 = new THREE.PointLight( 0xffffff, 1, 2000 );
		scene.add(light3);
		light4 = new THREE.PointLight( 0xffffff, 1, 2000 );
		scene.add(light4);
		light1.position.x = 0;
		light1.position.y = 200;
		light1.position.z = 500;
		light2.position.x = 700;
		light2.position.y = -200;
		light2.position.z = 0;
		light3.position.x = -700;
		light3.position.y = -200;
		light3.position.z = 0;
		light4.position.x = 0;
		light4.position.y = 1000;
		light4.position.z = 500;				
	}
	/*สร้างจุดฝังเข็ม*/
	function createpoit(){				
		for(var i = 0;i<poitleft.length;i++){
			var mat = new THREE.MeshBasicMaterial({ color:0x000000 });
			var geo = new THREE.CircleGeometry(1.5,20);
			poitleft[i] = new THREE.Mesh(geo,mat);
			poitright[i] = new THREE.Mesh(geo,mat);
		}
	}
	/*การคำนวน % ของการโหลดข้อมูลโมเดล*/
	var onProgress = function ( xhr ) {
		if ( xhr.lengthComputable ) {
			var percentComplete = xhr.loaded / xhr.total * 100;
			processload.innerHTML = "กำลังโหลดข้อมูล<br/>"+Math.round(percentComplete, 2) + '%';
		}
	};
	/*ฟังก์การตรวจสอบการเออเรอของโปรแกรม*/
	var onError = function ( xhr ) {
	};
	/*ทำงานโหลดโมเดลจากเซฟเวอร์มาสู่เว็บเบาว์เซอร์*/
	function obj_Loader(obfile,imfile){
		var texture = new THREE.Texture();
		var imloader = new THREE.ImageLoader( manager );
		imloader.load(imfile, function ( image ) {
		texture.image = image;
		texture.needsUpdate = true;
		loader.load( obfile, function ( OBJ ) {
			OBJ.traverse( function ( child ) {
				if ( child instanceof THREE.Mesh ) {
					child.material.map = texture;
				}						
			});	
			/*กำหนดตำแหน่ง ขนาดในกรณีโหลดโมเดลร่างกายเข้ามา*/
			if(obfile.includes("manbody.obj")){
				OBJ.position.set(0,0,0);
				OBJ.scale.x = OBJ.scale.y = OBJ.scale.z = 3;
				object.add(OBJ);
				cmodel_count++;	
			/*กำหนดตำแหน่ง ขนาดในกรณีโหลดโมเดลแขนเข้ามา*/							
			}else if(obfile.includes("arm.obj")){
				OBJ.position.set(0,280,400);
				OBJ.scale.x = OBJ.scale.y = OBJ.scale.z = 3;
				objecthand.add(OBJ);
				cmodel_count++;
			/*กำหนดตำแหน่ง ขนาดในกรณีโหลดโมเดลแขนเข้ามา*/
			}else if(obfile.includes("head.obj")){
				OBJ.position.set(0,0,0);
				OBJ.scale.x = OBJ.scale.y = OBJ.scale.z = 3;
				objecthead.add(OBJ);
				cmodel_count++;
			/*กำหนดตำแหน่ง ขนาดในกรณีโหลดโมเดลขามา*/
			}else if(obfile.includes("leg.obj")){
				OBJ.position.set(0,0,0);
				OBJ.scale.x = OBJ.scale.y = OBJ.scale.z = 3;
				objectleg.add(OBJ);
				cmodel_count++;	
			}			
			/*เมื่อโหลดโมเดลครบทุกตัว ให้สั่งทำงานได้*/					
			if(cmodel_count==obj_files.length){
				ready = true;
			}
			/*	if(cmodel_count==1){
			ready = true;
			}*/
		},onProgress,onError)});
	}			
	/*ทำการประมวลตลอดเวลา คิดเป็นเฟรมต่อวินาที เช่น 60/1วินาที*/
	function render(){		
		requestAnimationFrame(render);
		/*เมื่อโมเดลทุกตัวโหลดเสร็จ*/
		if(ready){					
			/*สั่งให้โชว์โมเดลได้*/
			
			loading.style.display = "none";
			all.style.display = "block";
			groupselectzoom.style.display = "block";
			groupchange.style.display = "block";
			/*ตรวจสอบสถานะการกดปุ่ม ซูมอัตโนมัติ*/
			if($('#zoomform').find('input[name=switch2]:checked').val()=="yes"){
				ckzoominandout = true;
			}else if($('#zoomform').find('input[name=switch2]:checked').val()=="no"){
				ckzoominandout = false;
			}
			/*ตรวจสอบสถานะการกดปุ่ม คลิกแล้วเปลี่ยนไปหน้าข้อมูล*/
			if($('#changepageform').find('input[name=switch3]:checked').val()=="yes"){
				ckclicktochange = true;
			}else if($('#changepageform').find('input[name=switch3]:checked').val()=="no"){
				ckclicktochange = false;
			}
			/*ถ้าอยู่ในมุมมองของร่างกาย*/
			if(ckbody){
				
				du28.style.display = "block";
				ren1.style.display = "block";
				ren1.style.marginTop="-620";
				ren1.style.marginLeft="750";
				k1.style.display = "none";
				up.style.display = "block";
				down.style.display = "block";
				headUs.style.display = "none";
				headTop.style.display = "none";
				armandfootdiv.style.display = "none";
				handleft.style.display = "none";
				handright.style.display = "none";
				/*ให้ทำการโหลดจุดฝังเข็มที่จะโชว์ขึ้นมาแสดง*/
				for(var i = 0;i<poitleft.length;i++){
					if((i>=0&&i<=1)||(i>=25&&i<=28)
					||(i>=39&&i<=60)||(i>=87&&i<=96)
					||(i>=114&&i<=121)||(i>=134&&i<=159)
					||(i>=165&&i<=178)||(i>=202&&i<=219)
					||(i>=241&&i<=243)||(i>=270&&i<=280)
					||(i>=304&&i<=308)){									
						object.add(poitleft[i]);	
						object.add(poitright[i]);															
					}else {
						if((i>=309&&i<=324)||(i>=338&&i<=359)){
							object.add(poitleft[i]);										
						}
					}							
				}
				/*เพิ่มโมเดลร่างกายเข้าซีน และลบโมเดลอื่นๆออกไปก่อน*/
				scene.add(object);
				scene.remove(objectleg);
				scene.remove(objecthead);
				scene.remove(objecthand);
				/*เมื่อมีการแดรกเมาส์พร้อมกับเคลื่อนย้ายเมาส์*/							
				if(ckbodymove){
					object.rotation.y += ( targetRotation - object.rotation.y ) * 0.05;
				}		
				/*เมื่อมีการใช้ปุ่มคอนโทลในฟังก์ชันต่างๆ*/
				/*ซูมเข้า*/				
				if(ckzoomin){
					if(camera.position.z>250){
						camera.position.z -= camerazspeed;
					}
											
				}
				/*ซูมออก*/
				if(ckzoomout){
					if(camera.position.z<800){
						camera.position.z += camerazspeed;
					}
												
				}
				/*เลื่อนลง*/
				if(ckdown){
					if(camera.position.y<520){
						camera.position.y += camerayspeed;
					}						
				}
				/*เลื่อนขึ้น*/
				if(ckup){
					if(camera.position.y>10){
						camera.position.y -= camerayspeed;
					}						
				}
				/*เมื่อเลือก การซูมอัตโนมัติ ใช่*/
				if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if(indexleft==121||indexleft==28||indexleft==40||indexleft==359||indexleft==27
								||indexleft==41||indexleft==43||indexleft==42||indexleft==358||indexleft==1||indexleft==44
								||indexleft==218||indexleft==357||indexleft==0||indexleft==45||indexleft==217||indexleft==356
								||indexleft==95||indexleft==46||indexleft==216||indexleft==355||indexleft==94||indexleft==47
								||indexleft==215||indexleft==354||indexleft==93||indexleft==219||indexleft==48||indexleft==214
								||indexleft==353||indexleft==49||indexleft==213||indexleft==352||indexleft==308||indexleft==50
								||indexleft==212||indexleft==350||indexleft==351||indexleft==274||indexleft==51||indexleft==211
								||indexleft==349||indexleft==52||indexleft==210||indexleft==348||indexleft==91||indexleft==53
								||indexleft==209||indexleft==347||indexleft==307||indexleft==54||indexleft==208||indexleft==346
								||indexleft==55||indexleft==276||indexleft==90||indexleft==56||indexleft==207||indexleft==344
								||indexleft==89||indexleft==57||indexleft==206||indexleft==342||indexleft==343||indexleft==277
								||indexleft==58||indexleft==205||indexleft==341||indexleft==278||indexleft==59||indexleft==204
								||indexleft==340||indexleft==203||indexleft==339||indexleft==88||indexleft==279||indexleft==87
								||indexleft==60||indexleft==202||indexleft==338||indexleft==306||indexleft==305
								||indexleft==304||indexleft==345||indexleft==39){														
									var pindexlefty = poitleft[indexleft].position.y;
									var spy = pindexlefty.toFixed( 0 )%5;
									var npy = pindexlefty.toFixed( 0 )-spy;										
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;								
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} else if(indexleft==96||indexleft==272||indexleft==273||indexleft==92||indexleft==25
								||indexleft==243||indexleft==270||indexleft==324||indexleft==134||indexleft==323||indexleft==271
								||indexleft==26||indexleft==241||indexleft==242||indexleft==117||indexleft==115
								||indexleft==118||indexleft==119||indexleft==120||indexleft==135||indexleft==322
								||indexleft==115||indexleft==165||indexleft==136||indexleft==321||indexleft==114
								||indexleft==116||indexleft==166||indexleft==137||indexleft==320||indexleft==167
								||indexleft==138||indexleft==168||indexleft==139||indexleft==319||indexleft==169
								||indexleft==140||indexleft==318||indexleft==170||indexleft==141||indexleft==317
								||indexleft==171||indexleft==142||indexleft==316||indexleft==172||indexleft==143
								||indexleft==315||indexleft==173||indexleft==144||indexleft==314||indexleft==174
								||indexleft==145||indexleft==275||indexleft==175||indexleft==146||indexleft==313
								||indexleft==176||indexleft==147||indexleft==312||indexleft==148||indexleft==149
								||indexleft==311||indexleft==150||indexleft==151||indexleft==155||indexleft==177
								||indexleft==152||indexleft==156||indexleft==153||indexleft==157||indexleft==280
								||indexleft==178||indexleft==154||indexleft==158||indexleft==310||indexleft==159
								||indexleft==309){
									var pindexlefty = poitleft[indexleft].position.y;
									var spy = pindexlefty.toFixed( 0 )%5;
									var npy = pindexlefty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+250){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+250){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+250){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;								
										}							
									}									
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							} else if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if(indexright==121||indexright==28||indexright==40||indexright==359||indexright==27										
								||indexright==41||indexright==43||indexright==42||indexright==358||indexright==1
								||indexright==44||indexright==218||indexright==357||indexright==0||indexright==45
								||indexright==217||indexright==356||indexright==95||indexright==46||indexright==216
								||indexright==355||indexright==94||indexright==47||indexright==215||indexright==354
								||indexright==93||indexright==219||indexright==48||indexright==214||indexright==353
								||indexright==49||indexright==213||indexright==352||indexright==308||indexright==50
								||indexright==212||indexright==350||indexright==351||indexright==274||indexright==51
								||indexright==211||indexright==349||indexright==52||indexright==210||indexright==348
								||indexright==91||indexright==53||indexright==209||indexright==347||indexright==307
								||indexright==54||indexright==208||indexright==346||indexright==55||indexright==276
								||indexright==90||indexright==56||indexright==207||indexright==344||indexright==89
								||indexright==57||indexright==206||indexright==342||indexright==343||indexright==277								
								||indexright==58||indexright==205||indexright==341||indexright==278||indexright==59
								||indexright==204||indexright==340||indexright==203||indexright==339||indexright==88
								||indexright==279||indexright==87||indexright==60||indexright==202||indexright==338
								||indexright==61||indexright==306||indexright==305||indexright==304||indexright==345){	
									var pindexrighty = poitright[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;					
										}							
									}
									/*-------------ซูมด้านข้าง และด้านหลัง-----------------------	*/							
								}else if(indexright==96||indexright==272||indexright==273||indexright==92||indexright==25
								||indexright==243||indexright==270||indexright==324||indexright==134||indexright==323								
								||indexright==26||indexright==241||indexright==242||indexright==117||indexright==115
								||indexright==118||indexright==119||indexright==120||indexright==135||indexright==322
								||indexright==115||indexright==165||indexright==136||indexright==321||indexright==114
								||indexright==116||indexright==166||indexright==137||indexright==320||indexright==167
								||indexright==138||indexright==168||indexright==139||indexright==319||indexright==169
								||indexright==140||indexright==318||indexright==170||indexright==141||indexright==317
								||indexright==171||indexright==142||indexright==316||indexright==172||indexright==143
								||indexright==315||indexright==173||indexright==144||indexright==314||indexright==174
								||indexright==145||indexright==275||indexright==175||indexright==146||indexright==313
								||indexright==176||indexright==147||indexright==312||indexright==148||indexright==149
								||indexright==311||indexright==150||indexright==151||indexright==155||indexright==177
								||indexright==152||indexright==156||indexright==153||indexright==157||indexright==280
								||indexright==178||indexright==154||indexright==158||indexright==310||indexright==159
								||indexright==309||indexright==271){
									var pindexrighty = poitleft[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;								
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitleft[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+250){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+250){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+250){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;								
										}							
									}									
								}
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if(indextoshow==121||indextoshow==28||indextoshow==40||indextoshow==359||indextoshow==27
							||indextoshow==41||indextoshow==43||indextoshow==42||indextoshow==358||indextoshow==1||indextoshow==44
							||indextoshow==218||indextoshow==357||indextoshow==0||indextoshow==45||indextoshow==217||indextoshow==356
							||indextoshow==95||indextoshow==46||indextoshow==216||indextoshow==355||indextoshow==94||indextoshow==47
							||indextoshow==215||indextoshow==354||indextoshow==93||indextoshow==219||indextoshow==48||indextoshow==214
							||indextoshow==353||indextoshow==49||indextoshow==213||indextoshow==352||indextoshow==308||indextoshow==50
							||indextoshow==212||indextoshow==350||indextoshow==351||indextoshow==274||indextoshow==51||indextoshow==211
							||indextoshow==349||indextoshow==52||indextoshow==210||indextoshow==348||indextoshow==91||indextoshow==53
							||indextoshow==209||indextoshow==347||indextoshow==307||indextoshow==54||indextoshow==208||indextoshow==346
							||indextoshow==55||indextoshow==276||indextoshow==90||indextoshow==56||indextoshow==207||indextoshow==344
							||indextoshow==89||indextoshow==57||indextoshow==206||indextoshow==342||indextoshow==343||indextoshow==277
							||indextoshow==58||indextoshow==205||indextoshow==341||indextoshow==278||indextoshow==59||indextoshow==204
							||indextoshow==340||indextoshow==203||indextoshow==339||indextoshow==88||indextoshow==279||indextoshow==87
							||indextoshow==60||indextoshow==202||indextoshow==338||indextoshow==61||indextoshow==306||indextoshow==305
							||indextoshow==304||indextoshow==345||indextoshow==39){								
								var pindextoshowy = poitleft[indextoshow].position.y;
								var spy = pindextoshowy.toFixed( 0 )%5;
								var npy = pindextoshowy.toFixed( 0 )-spy;										
								if(camera.position.y>npy){
									camera.position.y -= 5;
								}else if(camera.position.y<npy){
									camera.position.y += 5;
								}
								var pindextoshowz = poitleft[indextoshow].position.z;
								var spz = pindextoshowz.toFixed( 0 )%5;
								var npz = pindextoshowz.toFixed( 0 )-spz;	
								if(camera.position.z>npz+150){
									camera.position.z -= 5;
								}else if(camera.position.z<npz+150){
									camera.position.z += 5;
								}
								if(camera.position.z==npz+150){								
									if(camera.position.y==npy){
										ckselectpoittoshow=false;
										indextoshow=-1;								
									}							
								}										
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if(indextoshow==96||indextoshow==272||indextoshow==273||indextoshow==92||indextoshow==25
							||indextoshow==243||indextoshow==270||indextoshow==324||indextoshow==134||indextoshow==323||indextoshow==271
							||indextoshow==26||indextoshow==241||indextoshow==242||indextoshow==117||indextoshow==115
							||indextoshow==118||indextoshow==119||indextoshow==120||indextoshow==135||indextoshow==322
							||indextoshow==115||indextoshow==165||indextoshow==136||indextoshow==321||indextoshow==114
							||indextoshow==116||indextoshow==166||indextoshow==137||indextoshow==320||indextoshow==167
							||indextoshow==138||indextoshow==168||indextoshow==139||indextoshow==319||indextoshow==169
							||indextoshow==140||indextoshow==318||indextoshow==170||indextoshow==141||indextoshow==317
							||indextoshow==171||indextoshow==142||indextoshow==316||indextoshow==172||indextoshow==143
							||indextoshow==315||indextoshow==173||indextoshow==144||indextoshow==314||indextoshow==174
							||indextoshow==145||indextoshow==275||indextoshow==175||indextoshow==146||indextoshow==313
							||indextoshow==176||indextoshow==147||indextoshow==312||indextoshow==148||indextoshow==149
							||indextoshow==311||indextoshow==150||indextoshow==151||indextoshow==155||indextoshow==177
							||indextoshow==152||indextoshow==156||indextoshow==153||indextoshow==157||indextoshow==280
							||indextoshow==178||indextoshow==154||indextoshow==158||indextoshow==310||indextoshow==159
							||indextoshow==309){
								var pindextoshowy = poitleft[indextoshow].position.y;
								var spy = pindextoshowy.toFixed( 0 )%5;
								var npy = pindextoshowy.toFixed( 0 )-spy;										
								if(camera.position.y>npy){
									camera.position.y -= 5;
								}else if(camera.position.y<npy){
									camera.position.y += 5;
								}
								var pindextoshowz = poitleft[indextoshow].position.z;
								var spz = pindextoshowz.toFixed( 0 )%5;
								var npz = pindextoshowz.toFixed( 0 )-spz;	
								if(camera.position.z>npz+250){
									camera.position.z -= 5;
								}else if(camera.position.z<npz+250){
									camera.position.z += 5;
								}
								if(camera.position.z==npz+250){								
									if(camera.position.y==npy){
										ckselectpoittoshow=false;
										indextoshow=-1;								
									}							
								}									
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						if(indextoshow==121||indextoshow==28||indextoshow==40||indextoshow==359||indextoshow==27
						||indextoshow==41||indextoshow==43||indextoshow==42||indextoshow==358||indextoshow==1||indextoshow==44
						||indextoshow==218||indextoshow==357||indextoshow==0||indextoshow==45||indextoshow==217||indextoshow==356
						||indextoshow==95||indextoshow==46||indextoshow==216||indextoshow==355||indextoshow==94||indextoshow==47
						||indextoshow==215||indextoshow==354||indextoshow==93||indextoshow==219||indextoshow==48||indextoshow==214
						||indextoshow==353||indextoshow==49||indextoshow==213||indextoshow==352||indextoshow==308||indextoshow==50
						||indextoshow==212||indextoshow==350||indextoshow==351||indextoshow==274||indextoshow==51||indextoshow==211
						||indextoshow==349||indextoshow==52||indextoshow==210||indextoshow==348||indextoshow==91||indextoshow==53
						||indextoshow==209||indextoshow==347||indextoshow==307||indextoshow==54||indextoshow==208||indextoshow==346
						||indextoshow==55||indextoshow==276||indextoshow==90||indextoshow==56||indextoshow==207||indextoshow==344
						||indextoshow==89||indextoshow==57||indextoshow==206||indextoshow==342||indextoshow==343||indextoshow==277
						||indextoshow==58||indextoshow==205||indextoshow==341||indextoshow==278||indextoshow==59||indextoshow==204
						||indextoshow==340||indextoshow==203||indextoshow==339||indextoshow==88||indextoshow==279||indextoshow==87
						||indextoshow==60||indextoshow==202||indextoshow==338||indextoshow==61||indextoshow==306||indextoshow==305
						||indextoshow==304||indextoshow==345||indextoshow==39){								
							var pindextoshowy = poitleft[indextoshow].position.y;
							var spy = pindextoshowy.toFixed( 0 )%5;
							var npy = pindextoshowy.toFixed( 0 )-spy;									
							if(camera.position.y>npy){
								camera.position.y -= 5;
							}else if(camera.position.y<npy){
								camera.position.y += 5;
							}
							var pindextoshowz = poitleft[indextoshow].position.z;
							var spz = pindextoshowz.toFixed( 0 )%5;
							var npz = pindextoshowz.toFixed( 0 )-spz;	
							if(camera.position.z>npz+150){
								camera.position.z -= 5;
							}else if(camera.position.z<npz+150){
								camera.position.z += 5;
							}
							if(camera.position.z==npz+150){								
								if(camera.position.y==npy){
									ckselectpoittoshow=false;
									indextoshow=-1;								
								}							
							}
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านข้างและหลัง*/
						}else if(indextoshow==96||indextoshow==272||indextoshow==273||indextoshow==92||indextoshow==25
						||indextoshow==243||indextoshow==270||indextoshow==324||indextoshow==134||indextoshow==323||indextoshow==271
						||indextoshow==26||indextoshow==241||indextoshow==242||indextoshow==117||indextoshow==115
						||indextoshow==118||indextoshow==119||indextoshow==120||indextoshow==135||indextoshow==322
						||indextoshow==115||indextoshow==165||indextoshow==136||indextoshow==321||indextoshow==114
						||indextoshow==116||indextoshow==166||indextoshow==137||indextoshow==320||indextoshow==167
						||indextoshow==138||indextoshow==168||indextoshow==139||indextoshow==319||indextoshow==169
						||indextoshow==140||indextoshow==318||indextoshow==170||indextoshow==141||indextoshow==317
						||indextoshow==171||indextoshow==142||indextoshow==316||indextoshow==172||indextoshow==143
						||indextoshow==315||indextoshow==173||indextoshow==144||indextoshow==314||indextoshow==174
						||indextoshow==145||indextoshow==275||indextoshow==175||indextoshow==146||indextoshow==313
						||indextoshow==176||indextoshow==147||indextoshow==312||indextoshow==148||indextoshow==149
						||indextoshow==311||indextoshow==150||indextoshow==151||indextoshow==155||indextoshow==177
						||indextoshow==152||indextoshow==156||indextoshow==153||indextoshow==157||indextoshow==280
						||indextoshow==178||indextoshow==154||indextoshow==158||indextoshow==310||indextoshow==159
						||indextoshow==309){
							var pindextoshowy = poitleft[indextoshow].position.y;
							var spy = pindextoshowy.toFixed( 0 )%5;
							var npy = pindextoshowy.toFixed( 0 )-spy;									
							if(camera.position.y>npy){
								camera.position.y -= 5;
							}else if(camera.position.y<npy){
								camera.position.y += 5;
							}
							var pindextoshowz = poitleft[indextoshow].position.z;
							var spz = pindextoshowz.toFixed( 0 )%5;
							var npz = pindextoshowz.toFixed( 0 )-spz;	
							if(camera.position.z>npz+250){
								camera.position.z -= 5;
							}else if(camera.position.z<npz+250){
								camera.position.z += 5;
							}
							if(camera.position.z==npz+250){								
								if(camera.position.y==npy){
									ckselectpoittoshow=false;
									indextoshow=-1;								
								}							
							}									
						}
					}
				}
			/*เมื่ออยู่ในมุมมองของโมเดลแขน*/
			}else if(ckhand){
				du28.style.display = "none";
				ren1.style.display = "none";
				k1.style.display = "none";
				up.style.display = "none";
				down.style.display = "none";
				headUs.style.display = "none";
				headTop.style.display = "none";
				handleft.style.display = "block";
				handright.style.display = "block";
				armandfootdiv.style.display = "block";
				armandfootdiv.style.marginTop = "-630px";
				armandfootdiv.style.marginLeft = "850px";
				armandfootconon.innerHTML = "&nbsp;ด้านบน";
				armandfootcondown.innerHTML = "ด้านล่าง";
				/*เพิ่มโมเดลแขนเข้ามาลบโมเดลอื่นๆออกไป*/
				scene.add(objecthand);
				scene.remove(objectleg);
				scene.remove(objecthead);
				scene.remove(object);
				/*เพิ่มจุดฝังเข็ม ของโมเดลแขน*/
				for(var i = 0;i<poitleft.length;i++){
					if((i>=2&&i<=24)||(i>=97&&i<=113)||(i>=220&&i<=240)){	
						objecthand.add(poitleft[i]);
					}
				}
				/*เมื่ออยู่ในรูปแบบที่ 1*/	
				if(ckarm==1){
				/*เมื่อกดปุ๋ม การซุมเข้าซุมออก*/
					if(ckzoomin){
						if(camera.position.z>570){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						if(camera.position.z<800){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckleftarm){
						 
						if(camera.position.x>-22){
							camera.position.x -= camerazspeed;
						}
					}
					if(ckrightarm){
						
						if(camera.position.x<48){
							camera.position.x += camerazspeed;
						}
					}
					
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexleft==2)||( indexleft==3)||( indexleft== 4 )||( indexleft==18)
							||( indexleft== 19)||( indexleft== 20 )||( indexleft==21)){														
									if(camera.position.x>-22){
										camera.position.x -= 5;
									}else if(camera.position.x<-22){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==-22){
											ckzoompoitbody = false;								
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} else if(( indexleft== 5 )||( indexleft==6)){
									if(camera.position.x>48){
										camera.position.x -= 5;
									}else if(camera.position.x<48){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==48){
											ckzoompoitbody = false;								
										}							
									}									
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==2)||( indextoshow==3)||( indextoshow== 4 )||( indextoshow==18)
							||( indextoshow== 19)||( indextoshow== 20 )||( indextoshow==21)){								
								if(camera.position.x>-22){
										camera.position.x -= 5;
									}else if(camera.position.x<-22){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==-22){
											ckselectpoittoshow=false;								
										}							
									}									
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if(( indextoshow== 5 )||( indextoshow==6)){
									if(camera.position.x>48){
										camera.position.x -= 5;
									}else if(camera.position.x<48){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==48){
											ckselectpoittoshow=false;								
										}							
									}										
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==2)||( indextoshow==3)||( indextoshow== 4 )||( indextoshow==18)
							||( indextoshow== 19)||( indextoshow== 20 )||( indextoshow==21)){								
								if(camera.position.x>-22){
										camera.position.x -= 5;
									}else if(camera.position.x<-22){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==-22){
											ckselectpoittoshow=false;								
										}							
									}									
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if(( indextoshow== 5 )||( indextoshow==6)){
									if(camera.position.x>48){
										camera.position.x -= 5;
									}else if(camera.position.x<48){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.x==48){
											ckselectpoittoshow=false;								
										}							
									}										
							}
					}
				}
					
					/*เมื่ออยู่ในรูปแบบที่ 2*/
				}else if(ckarm==2){
				/*เมื่อกดปุ๋ม การซุมเข้าซุมออก*/
					if(ckzoomin){
						if(camera.position.z>-210){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						if(camera.position.z<0){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckleftarm){
						
						if(camera.position.x>-80){
							camera.position.x -= camerazspeed;
						}
					}
					if(ckrightarm){
						
						if(camera.position.x<-10){
							camera.position.x += camerazspeed;
						}
					}
				
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexleft==107)||( indexleft== 108 )||( indexleft==109 )||( indexleft==110  )
							||( indexleft==112)){														
									if(camera.position.x>-80){
										camera.position.x -= 5;
									}else if(camera.position.x<-80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-80){
											ckzoompoitbody = false;								
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} else if(( indexleft== 113 )){
									if(camera.position.x>-10){
										camera.position.x -= 5;
									}else if(camera.position.x<-10){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-10){
											ckzoompoitbody = false;								
										}							
									}									
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==107)||( indextoshow== 108 )||( indextoshow==109 )||( indextoshow==110  )
							||( indextoshow==112)){								
									if(camera.position.x>-80){
										camera.position.x -= 5;
									}else if(camera.position.x<-80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-80){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if(( indextoshow== 113 )){
									if(camera.position.x>-10){
										camera.position.x -= 5;
									}else if(camera.position.x<-10){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-10){
											ckselectpoittoshow=false;								
										}							
									}								
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==107)||( indextoshow== 108 )||( indextoshow==109 )||( indextoshow==110  )
							||( indextoshow==112)){								
									if(camera.position.x>-80){
										camera.position.x -= 5;
									}else if(camera.position.x<-80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-80){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if(( indextoshow== 113 )){
									if(camera.position.x>-10){
										camera.position.x -= 5;
									}else if(camera.position.x<-10){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-600){								
										if(camera.position.x==-10){
											ckselectpoittoshow=false;								
										}							
									}								
							}
					}
				}
					
				/*เมื่ออยู่ในรูปแบบที่ 3*/							
				}else if(ckarm==3){
				/*เมื่อกดปุ๋ม การซุมเข้าซุมออก*/						
					if(ckzoomin){
						if(camera.position.z>-80){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						if(camera.position.z<100){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckleftarm){
						
						if(camera.position.x>-20){
							camera.position.x -= camerazspeed;
						}
					}
					if(ckrightarm){
						
						if(camera.position.x<50){
							camera.position.x += camerazspeed;
						}
					}
					
					
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexleft==7 )||( indexleft== 8)||( indexleft==  9 )||( indexleft== 100)||( indexleft==  101 )||( indexleft== 102)||( indexleft==  103)||( indexleft==  104 )||( indexleft== 222 )||( indexleft== 223)||( indexleft==  224 )||( indexleft== 225 )||( indexleft== 226 )||( indexleft== 227 )){														
									if(camera.position.x>80){
										camera.position.x -= 5;
									}else if(camera.position.x<80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==80){
											ckzoompoitbody = false;								
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} else if((indexleft==97)||( indexleft==  98)||( indexleft==  99)||( indexleft==  220 )||( indexleft== 221)){
									if(camera.position.x>-20){
										camera.position.x -= 5;
									}else if(camera.position.x<-20){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==-20){
											ckzoompoitbody = false;								
										}							
									}									
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==7 )||( indextoshow== 8)||( indextoshow==  9 )||( indextoshow== 100)||( indextoshow==  101 )||( indextoshow== 102)||( indextoshow==  103)||( indextoshow==  104 )||( indextoshow== 222 )||( indextoshow== 223)||( indextoshow==  224 )||( indextoshow== 225 )||( indextoshow== 226 )||( indextoshow== 227 )){								
									if(camera.position.x>80){
										camera.position.x -= 5;
									}else if(camera.position.x<80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==80){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if((indextoshow==97)||( indextoshow==  98)||( indextoshow==  99)||( indextoshow==  220 )||( indextoshow== 221)){
									if(camera.position.x>-20){
										camera.position.x -= 5;
									}else if(camera.position.x<-20){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==-20){
											ckselectpoittoshow=false;								
										}							
									}								
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==7 )||( indextoshow== 8)||( indextoshow==  9 )||( indextoshow== 100)||( indextoshow==  101 )||( indextoshow== 102)||( indextoshow==  103)||( indextoshow==  104 )||( indextoshow== 222 )||( indextoshow== 223)||( indextoshow==  224 )||( indextoshow== 225 )||( indextoshow== 226 )||( indextoshow== 227 )){								
									if(camera.position.x>80){
										camera.position.x -= 5;
									}else if(camera.position.x<80){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==80){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if((indextoshow==97)||( indextoshow==  98)||( indextoshow==  99)||( indextoshow==  220 )||( indextoshow== 221)){
									if(camera.position.x>-20){
										camera.position.x -= 5;
									}else if(camera.position.x<-20){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz-500){
										camera.position.z -= 5;
									}else if(camera.position.z<npz-500){
										camera.position.z += 5;
									}
									if(camera.position.z==npz-500){								
										if(camera.position.x==-20){
											ckselectpoittoshow=false;								
										}							
									}								
							}
					}
				}
					
				/*เมื่ออยู่ในรูปแบบที่ 4*/													
				}else if(ckarm==4){
				/*เมื่อกดปุ๋ม การซุมเข้าซุมออก*/
					if(ckzoomin){
						if(camera.position.z>550){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						if(camera.position.z<800){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckleftarm){
						
						if(camera.position.x>-40){
							camera.position.x -= camerazspeed;
						}
					}
					if(ckrightarm){
						
						if(camera.position.x<40){
							camera.position.x += camerazspeed;
						}
					}
					
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexleft==10)||( indexleft==   11)||( indexleft==   12 )||( indexleft==  13)||( indexleft==   14)||( indexleft==   15 )||( indexleft==  16 )||( indexleft==  17 )||( indexleft==  105 )||( indexleft==  106)||( indexleft==   111)||( indexleft==   228 )||( indexleft==  229)||( indexleft==   230 )||( indexleft==  231 )||( indexleft==  232)||( indexleft==   233)||( indexleft==   234 )||( indexleft==  235)||( indexleft==   236)){														
									if(camera.position.x>40){
										camera.position.x -= 5;
									}else if(camera.position.x<40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==40){
											ckzoompoitbody = false;								
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} else if((indexleft==22)||( indexleft==    23 )||( indexleft==   24)||( indexleft==    237)||( indexleft==    238 )||( indexleft==   239 )||( indexleft==   240)){
									if(camera.position.x>-40){
										camera.position.x -= 5;
									}else if(camera.position.x<-40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==-40){
											ckzoompoitbody = false;								
										}							
									}									
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==10)||( indextoshow==   11)||( indextoshow==   12 )||( indextoshow==  13)||( indextoshow==   14)||( indextoshow==   15 )||( indextoshow==  16 )||( indextoshow==  17 )||( indextoshow==  105 )||( indextoshow==  106)||( indextoshow==   111)||( indextoshow==   228 )||( indextoshow==  229)||( indextoshow==   230 )||( indextoshow==  231 )||( indextoshow==  232)||( indextoshow==   233)||( indextoshow==   234 )||( indextoshow==  235)||( indextoshow==   236)){								
									if(camera.position.x>40){
										camera.position.x -= 5;
									}else if(camera.position.x<40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==40){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if((indextoshow==22)||( indextoshow==    23 )||( indextoshow==   24)||( indextoshow==    237)||( indextoshow==    238 )||( indextoshow==   239 )||( indextoshow==   240)){
									if(camera.position.x>-40){
										camera.position.x -= 5;
									}else if(camera.position.x<-40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==-40){
											ckselectpoittoshow=false;								
										}							
									}								
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==10)||( indextoshow==   11)||( indextoshow==   12 )||( indextoshow==  13)||( indextoshow==   14)||( indextoshow==   15 )||( indextoshow==  16 )||( indextoshow==  17 )||( indextoshow==  105 )||( indextoshow==  106)||( indextoshow==   111)||( indextoshow==   228 )||( indextoshow==  229)||( indextoshow==   230 )||( indextoshow==  231 )||( indextoshow==  232)||( indextoshow==   233)||( indextoshow==   234 )||( indextoshow==  235)||( indextoshow==   236)){								
									if(camera.position.x>40){
										camera.position.x -= 5;
									}else if(camera.position.x<40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==40){
											ckselectpoittoshow=false;								
										}							
									}								
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}else if((indextoshow==22)||( indextoshow==    23 )||( indextoshow==   24)||( indextoshow==    237)||( indextoshow==    238 )||( indextoshow==   239 )||( indextoshow==   240)){
									if(camera.position.x>-40){
										camera.position.x -= 5;
									}else if(camera.position.x<-40){
										camera.position.x += 5;
									}
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.x==-40){
											ckselectpoittoshow=false;								
										}							
									}								
							}
					}
				}
					
					
					
				}
			/*เมื่ออยู่ในมุมมองของโมเดลศีรษะ*/
			}else if(ckhead){
				du28.style.display = "none";
				ren1.style.display = "none";
				k1.style.display = "none";
				up.style.display = "none";
				down.style.display = "none";
				headUs.style.display = "block";
				headTop.style.display = "block";
				handleft.style.display = "none";
				handright.style.display = "none";
				armandfootdiv.style.display = "none";
				/*เพิ่มโมเดลหัวเข้ามาลบโมเดลอื่นๆออกไป*/
				scene.add(objecthead);
				scene.remove(objectleg);
				scene.remove(object);
				scene.remove(objecthand);
				/*เพิ่มจุดฝังเข็ม ของโมเดลหัว*/
				for(var i = 0;i<poitleft.length;i++){
					if((i>=29&&i<=38)||(i>=122&&i<=133)
					||(i>=244&&i<=269)||(i>=325&&i<=335)
					||(i==360)){									
						objecthead.add(poitleft[i]);
						objecthead.add(poitright[i]);
					}else {
						objecthead.remove(poitleft[i]);	
						objecthead.remove(poitright[i]);
					}
				}							
				/*เมื่ออยู่ในรูปแบบที่ 1*/	
				if(ckviewhead==1){
				/*ตรวจการแดรกเมาส์เพื่อหมุนโมเดล*/	
					if(ckbodymove){ 
						objecthead.rotation.y += ( targetRotation - objecthead.rotation.y ) * 0.05;
					}
					/*ตรวจสอบการซูมเข้าซูมออก*/
					if(ckzoomin){
						if(camera.position.z>110){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						if(camera.position.z<200){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
						if(ckzoompoitbody==true){
								if(indexleft>=0){
									/*-------------ซูมด้านหน้า-----------------------*/
									if((indexleft==360) ||(indexleft==335) ||(indexleft==  334)||(indexleft== 333 ) ||(indexleft== 265 )
									||(indexleft==332 ) ||(indexleft==127 ) ||(indexleft==126)||(indexleft== 125) 
									||(indexleft==  29 ) ||(indexleft==34 ) ||(indexleft==33)||(indexleft== 30 ) 
									||(indexleft==32 ) ||(indexleft==31) ||(indexleft== 264 ) ||(indexleft==128 ) 
									||(indexleft==263)||(indexleft==250 ) ||(indexleft==251) ||(indexleft== 123) 
									||(indexleft== 35 ) ||(indexleft==38) ||(indexleft== 254 ) ||(indexleft==255 ) 
									||(indexleft==256 ) ||(indexleft==249 ) ||(indexleft==253) ||(indexleft== 37) ||(indexleft== 252 ) 
									||(indexleft==124 ) ||(indexleft==248) ||(indexleft== 257) ||(indexleft== 36 ) ||(indexleft==122)
									||(indexleft==258 ) ||(indexleft==259) ||(indexleft== 260 ) ||(indexleft==261 ) 
									||(indexleft==262 ) ||(indexleft==247  ) ||(indexleft==246) ||(indexleft== 245 ) 
									||(indexleft== 244 )){														
										var pindexleftz = poitleft[indexleft].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+100){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+100){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+100){								
											
												ckzoompoitbody = false;								
																	
										}
									/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
									}else if((indexleft==325 ) ||(indexleft==133 ) ||(indexleft==269 ) ||(indexleft==326 ) ||(indexleft==327)){
										var pindexleftz = poitleft[indexleft].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+150){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+150){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+150){								
											
												ckzoompoitbody = false;								
																	
										}
									}
								/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
								} else if(indexright>=0){
									/*-------------ซูมด้านหน้า-----------------------*/
									if((indexright==360) ||(indexright==335) ||(indexright==  334) ||(indexright== 333 )
									||(indexright==332 ) ||(indexright==127 ) ||(indexright==126) ||(indexright== 125) 
									||(indexright==  29 ) ||(indexright==34 ) ||(indexright==33) ||(indexright== 30 ) 
									||(indexright==32 ) ||(indexright==31) ||(indexright== 264 ) ||(indexright==128 ) 
									||(indexright==263)||(indexright==250 ) ||(indexright==251) ||(indexright== 123) 
									||(indexright== 35 ) ||(indexright==38) ||(indexright== 254 ) ||(indexright==255 ) 
									||(indexright==256 ) ||(indexright==249 ) ||(indexright==253) ||(indexright== 37)
									||(indexright== 252 ) ||(indexright==124 ) ||(indexright==248) ||(indexright== 257 ) 
									||(indexright==36 )  ||(indexright==265 )
									||(indexright==122)||(indexright==258 ) ||(indexright==259) ||(indexright== 260 )
									||(indexright==261 ) ||(indexright==262 ) ||(indexright==247  ) ||(indexright==246)
									||(indexright== 245 ) ||(indexright== 244 )){	
										var pindexrightz = poitright[indexright].position.z;
										var spz = pindexrightz.toFixed( 0 )%5;
										var npz = pindexrightz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+100){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+100){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+100){								
											
												ckzoompoitbody = false;					
																		
										}
										/*-------------ซูมด้านข้าง และด้านหลัง-----------------------	*/							
									}else if((indexright==325 ) ||(indexright==133 ) ||(indexright==269 ) ||(indexright==326 ) ||(indexright==327)){
										var pindexrightz = poitright[indexright].position.z;
										var spz = pindexrightz.toFixed( 0 )%5;
										var npz = pindexrightz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+150){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+150){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+150){								
											
												ckzoompoitbody = false;					
																		
										}
									}
								}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
						}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
							if(ckselectpoittoshow ==false){
								/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
									if(ckselectmeridian==false){
										/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
										if(ckselectdeseas==true){
											/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
											if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
										/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
										}else {
											/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
											if(beforemousex != mouse.x||beforemousey != mouse.y){
												/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
												if(indexleft>=0||indexright>=0){
													/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
													for(var i = 0;i<poitleft.length;i++){
														poitleft[i].material.color.set(0x000000);											
													}
													/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
													showdatapoit.style.display = 'none';
													/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
													indexleft=-1;
													indexright=-1;
												}							
											}	
										}
									/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
									}else {
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												}
		<?php 	
			$meridian = "SELECT * FROM meridian ORDER BY meridianID";
			$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
			while($resultmeridian = mysql_fetch_array($querymeridian)){
		?>			
												/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
												if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
													for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
														poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
													}		
												}
		<?php
			}
		?>	
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
											}	
										}
									}
							/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
							}else if(ckselectpoittoshow ==true){
								
								/*-------------ซูมด้านหน้า-----------------------*/
									if((indextoshow==360) ||(indextoshow==335) ||(indextoshow==  334)||(indextoshow== 333 ) ||(indextoshow== 265 )
									||(indextoshow==332 ) ||(indextoshow==127 ) ||(indextoshow==126)||(indextoshow== 125) 
									||(indextoshow==  29 ) ||(indextoshow==34 ) ||(indextoshow==33)||(indextoshow== 30 ) 
									||(indextoshow==32 ) ||(indextoshow==31) ||(indextoshow== 264 ) ||(indextoshow==128 ) 
									||(indextoshow==263)||(indextoshow==250 ) ||(indextoshow==251) ||(indextoshow== 123) 
									||(indextoshow== 35 ) ||(indextoshow==38) ||(indextoshow== 254 ) ||(indextoshow==255 ) 
									||(indextoshow==256 ) ||(indextoshow==249 ) ||(indextoshow==253) ||(indextoshow== 37) ||(indextoshow== 252 ) 
									||(indextoshow==124 ) ||(indextoshow==248) ||(indextoshow== 257) ||(indextoshow== 36 ) ||(indextoshow==122)
									||(indextoshow==258 ) ||(indextoshow==259) ||(indextoshow== 260 ) ||(indextoshow==261 ) 
									||(indextoshow==262 ) ||(indextoshow==247  ) ||(indextoshow==246) ||(indextoshow== 245 ) 
									||(indextoshow== 244 )){														
										var pindexleftz = poitleft[indextoshow].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+100){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+100){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+100){								
											
												ckselectpoittoshow = false;								
																	
										}
									/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
									}else if((indextoshow==325 ) ||(indextoshow==133 ) ||(indextoshow==269 ) ||(indextoshow==326 ) ||(indextoshow==327)){
										var pindexleftz = poitleft[indextoshow].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+150){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+150){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+150){								
											
												ckselectpoittoshow = false;								
																	
										}
									}
							}
						}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
					}else {
						/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
						ckzoompoitbody = false;
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else{
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}
								}
							}else {
								if(beforemousex != mouse.x||beforemousey != mouse.y){	
									if(indexleft>=0||indexright>=0){
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
	<?php 	
		$meridian = "SELECT * FROM meridian ORDER BY meridianID";
		$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
		while($resultmeridian = mysql_fetch_array($querymeridian)){
	?>			
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
	<?php
		}
	?>	
										showdatapoit.style.display = 'none';
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
								if((indextoshow==360) ||(indextoshow==335) ||(indextoshow==  334)||(indextoshow== 333 ) ||(indextoshow== 265 )
									||(indextoshow==332 ) ||(indextoshow==127 ) ||(indextoshow==126)||(indextoshow== 125) 
									||(indextoshow==  29 ) ||(indextoshow==34 ) ||(indextoshow==33)||(indextoshow== 30 ) 
									||(indextoshow==32 ) ||(indextoshow==31) ||(indextoshow== 264 ) ||(indextoshow==128 ) 
									||(indextoshow==263)||(indextoshow==250 ) ||(indextoshow==251) ||(indextoshow== 123) 
									||(indextoshow== 35 ) ||(indextoshow==38) ||(indextoshow== 254 ) ||(indextoshow==255 ) 
									||(indextoshow==256 ) ||(indextoshow==249 ) ||(indextoshow==253) ||(indextoshow== 37) ||(indextoshow== 252 ) 
									||(indextoshow==124 ) ||(indextoshow==248) ||(indextoshow== 257) ||(indextoshow== 36 ) ||(indextoshow==122)
									||(indextoshow==258 ) ||(indextoshow==259) ||(indextoshow== 260 ) ||(indextoshow==261 ) 
									||(indextoshow==262 ) ||(indextoshow==247  ) ||(indextoshow==246) ||(indextoshow== 245 ) 
									||(indextoshow== 244 )){														
										var pindexleftz = poitleft[indextoshow].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+100){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+100){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+100){								
											
												ckselectpoittoshow = false;								
																	
										}
									/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
									}else if((indextoshow==325 ) ||(indextoshow==133 ) ||(indextoshow==269 ) ||(indextoshow==326 ) ||(indextoshow==327)){
										var pindexleftz = poitleft[indextoshow].position.z;
										var spz = pindexleftz.toFixed( 0 )%5;
										var npz = pindexleftz.toFixed( 0 )-spz;	
										if(camera.position.z>npz+150){
											camera.position.z -= 5;
										}else if(camera.position.z<npz+150){
											camera.position.z += 5;
										}
										if(camera.position.z==npz+150){								
											
												ckselectpoittoshow = false;								
																	
										}
									}
						}
					}
					/*เมื่ออยู่ในรูปแบบที่ 2*/
				}else if(ckviewhead==2){
				/*ตรวจสอบการซูมเข้าซูมออก*/
					if(ckzoomin){
						
						if(camera.position.z>600){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						
						if(camera.position.z<800){
							camera.position.z += camerazspeed;
						}						
					}
					
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
						if(ckzoompoitbody==true){
								if(indexleft>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexleft==268)||(indexleft==131 )||( indexleft== 329)||( indexleft==  267)||( indexleft==  130 )||( indexleft== 330 )||( indexleft== 266 )||( indexleft== 129  )||( indexleft== 331)||( indexleft==  265)){														
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+600){								
										
											ckzoompoitbody = false;								
																
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								}else if((indexleft==328 )||(indexleft== 132 )){
									var pindexleftz = poitleft[indexleft].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+610){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+610){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+610){								
										
											ckzoompoitbody = false;								
																
									}
								}
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							} else if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexright==268)||(indexright==131 )||( indexright== 329)||( indexright==  267)||( indexright==  130 )||( indexright== 330 )||( indexright== 266 )||( indexright== 129  )||( indexright== 331)||( indexright==  265)){	
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+600){								
										
											ckzoompoitbody = false;					
																	
									}
									/*-------------ซูมด้านข้าง และด้านหลัง-----------------------	*/							
								}else if((indexright==328 )||(indexright== 132 )){
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+610){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+610){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+610){								
										
											ckzoompoitbody = false;					
																	
									}
								}
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
						}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
							if(ckselectpoittoshow ==false){
								/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
									if(ckselectmeridian==false){
										/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
										if(ckselectdeseas==true){
											/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
											if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
										/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
										}else {
											/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
											if(beforemousex != mouse.x||beforemousey != mouse.y){
												/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
												if(indexleft>=0||indexright>=0){
													/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
													for(var i = 0;i<poitleft.length;i++){
														poitleft[i].material.color.set(0x000000);											
													}
													/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
													showdatapoit.style.display = 'none';
													/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
													indexleft=-1;
													indexright=-1;
												}							
											}	
										}
									/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
									}else {
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												}
		<?php 	
			$meridian = "SELECT * FROM meridian ORDER BY meridianID";
			$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
			while($resultmeridian = mysql_fetch_array($querymeridian)){
		?>			
												/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
												if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
													for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
														poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
													}		
												}
		<?php
			}
		?>	
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
											}	
										}
									}
							/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
							}else if(ckselectpoittoshow ==true){
								
								if((indextoshow==268)||(indextoshow==131 )||( indextoshow== 329)||( indextoshow==  267)||( indextoshow==  130 )||( indextoshow== 330 )||( indextoshow== 266 )||( indextoshow== 129  )||( indextoshow== 331)||( indextoshow==  265)){														
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+600){								
										
											ckselectpoittoshow = false;								
																
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								}else if((indextoshow==328 )||(indextoshow== 132 )){
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+610){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+610){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+610){								
										
											ckselectpoittoshow = false;								
																
									}
								}
							}
						}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
					}else {
						/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
						ckzoompoitbody = false;
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else{
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}
								}
							}else {
								if(beforemousex != mouse.x||beforemousey != mouse.y){	
									if(indexleft>=0||indexright>=0){
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
	<?php 	
		$meridian = "SELECT * FROM meridian ORDER BY meridianID";
		$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
		while($resultmeridian = mysql_fetch_array($querymeridian)){
	?>			
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
	<?php
		}
	?>	
										showdatapoit.style.display = 'none';
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							if((indextoshow==268)||(indextoshow==131 )||( indextoshow== 329)||( indextoshow==  267)||( indextoshow==  130 )||( indextoshow== 330 )||( indextoshow== 266 )||( indextoshow== 129  )||( indextoshow== 331)||( indextoshow==  265)){														
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+600){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+600){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+600){								
										
											ckselectpoittoshow = false;								
																
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								}else if((indextoshow==328 )||(indextoshow== 132 )){
									var pindexleftz = poitleft[indextoshow].position.z;
									var spz = pindexleftz.toFixed( 0 )%5;
									var npz = pindexleftz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+610){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+610){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+610){								
										
											ckselectpoittoshow = false;								
																
									}
								}
						}
					}
								
				}
			/*เมื่ออยู่ในมุมมองของโมเดลขา*/
			}else if(ckleg){	 
				du28.style.display = "none";
				ren1.style.display = "none";
				k1.style.display = "block";
				up.style.display = "block";
				down.style.display = "block";
				headUs.style.display = "none";
				headTop.style.display = "none";
				handleft.style.display = "none";
				handright.style.display = "none";
				armandfootdiv.style.display = "block";
				armandfootdiv.style.marginTop = "-630px";
				armandfootdiv.style.marginLeft = "850px";
				armandfootconon.innerHTML = "ด้านหน้า";
				armandfootcondown.innerHTML = "ด้านหลัง";
				/*เพิ่มโมเดลขาเข้ามาลบโมเดลอื่นๆออกไป*/
				for(var i = 0;i<poitright.length;i++){
					if((i>=61&&i<=86)||(i>=160&&i<=164)||(i>=179&&i<=191)||(i>=193&&i<=201)||(i>=281&&i<=303)){									
						objectleg.add(poitright[i]);																
					}							
				}
				scene.add(objectleg);
				scene.remove(object);
				scene.remove(objecthead);
				scene.remove(objecthand);
				
				/*เมื่อกดปุ่มการเลื่อนโมเดลขึ้นลง*/
				if(ckdown){
					
					if(camera.position.y<280){
						camera.position.y += camerayspeed;
					}						
				}
				if(ckup){
					
					if(camera.position.y>10){
						camera.position.y -= camerayspeed;
					}						
				}
				/*เมื่ออยู่ในรูปแบบที่ 4 ตรวจสอบการซูมเข้าและออก*/
				if(ckviewleg==4){
					if(ckzoomin){
						
						if(camera.position.z>200){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						
						if(camera.position.z<600){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexright==65) ||(indexright==   66)||(indexright==67) 
								||(indexright==    68)||(indexright==   69) ||(indexright==   70)
								||(indexright==   182)||(indexright==   183) ||(indexright==   184)
								||(indexright==   185 )||(indexright== 186 )||(indexright==   187) 
								||(indexright==   188 )||(indexright==   189)||(indexright==    190)
								||(indexright==    191)||(indexright==   281)||(indexright==     282)
								||(indexright==283)||(indexright==      284)||(indexright==285)
								||(indexright== 286 )||(indexright== 287 )||(indexright== 288 )
								||(indexright== 289)||(indexright==290)||(indexright==  291 )
								||(indexright== 292 )||(indexright== 293 )||(indexright== 294)){														
									var pindexrighty = poitright[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;					
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} 
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==65) ||(indextoshow==   66)||(indextoshow==67) 
								||(indextoshow==    68)||(indextoshow==   69) ||(indextoshow==   70)
								||(indextoshow==   182)||(indextoshow==   183) ||(indextoshow==   184)
								||(indextoshow==   185 )||(indextoshow== 186 )||(indextoshow==   187) 
								||(indextoshow==   188 )||(indextoshow==   189)||(indextoshow==    190)
								||(indextoshow==    191)||(indextoshow==   281)||(indextoshow==     282)
								||(indextoshow==283)||(indextoshow==      284)||(indextoshow==285)
								||(indextoshow== 286 )||(indextoshow== 287 )||(indextoshow== 288 )
								||(indextoshow== 289)||(indextoshow==290)||(indextoshow==  291 )
								||(indextoshow== 292 )||(indextoshow== 293 )||(indextoshow== 294)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==65) ||(indextoshow==   66)||(indextoshow==67) 
								||(indextoshow==    68)||(indextoshow==   69) ||(indextoshow==   70)
								||(indextoshow==   182)||(indextoshow==   183) ||(indextoshow==   184)
								||(indextoshow==   185 )||(indextoshow== 186 )||(indextoshow==   187) 
								||(indextoshow==   188 )||(indextoshow==   189)||(indextoshow==    190)
								||(indextoshow==    191)||(indextoshow==   281)||(indextoshow==     282)
								||(indextoshow==283)||(indextoshow==      284)||(indextoshow==285)
								||(indextoshow== 286 )||(indextoshow== 287 )||(indextoshow== 288 )
								||(indextoshow== 289)||(indextoshow==290)||(indextoshow==  291 )
								||(indextoshow== 292 )||(indextoshow== 293 )||(indextoshow== 294)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
					}
				}
				/*แต่เมื่ออยู่ในรูปแบบอื่นการซูมเข้าออก จะใช้ระยะเดียวกัน*/
				}else if(ckviewleg==1){
					if(ckzoomin){
						
						if(camera.position.z>150){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						
						if(camera.position.z<600){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexright==61) ||(indexright== 62)||(indexright== 63 ) ||(indexright== 64)
								||(indexright==71 ) ||(indexright== 72 ) ||(indexright== 73) ||(indexright==  74 ) 
								||(indexright== 75) ||(indexright==  76)||(indexright==85)||(indexright==86)
								||(indexright==295) ||(indexright==  296) ||(indexright==  297 ) ||(indexright== 298)){														
									var pindexrighty = poitright[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;					
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} 
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==61) ||(indextoshow== 62)||(indextoshow== 63 ) ||(indextoshow== 64)
								||(indextoshow==71 ) ||(indextoshow== 72 ) ||(indextoshow== 73) ||(indextoshow==  74 ) 
								||(indextoshow== 75) ||(indextoshow==  76)||(indextoshow==85)||(indextoshow==86)
								||(indextoshow==295) ||(indextoshow==  296) ||(indextoshow==  297 ) ||(indextoshow== 298)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==61) ||(indextoshow== 62)||(indextoshow== 63 ) ||(indextoshow== 64)
								||(indextoshow==71 ) ||(indextoshow== 72 ) ||(indextoshow== 73) ||(indextoshow==  74 ) 
								||(indextoshow== 75) ||(indextoshow==  76)||(indextoshow==85)||(indextoshow==86)
								||(indextoshow==295) ||(indextoshow==  296) ||(indextoshow==  297 ) ||(indextoshow== 298)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
					}
				}
				}else if(ckviewleg==2){
					if(ckzoomin){
						
						if(camera.position.z>150){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						
						if(camera.position.z<600){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexright==77)||(indexright==  78)||(indexright==  79)
								||(indexright==  80 )||(indexright== 81 )||(indexright== 82 )
								||(indexright== 83)||(indexright==84)||(indexright==193)
								||(indexright==   194 )||(indexright==  195 )||(indexright==  196)
								||(indexright==   197 )||(indexright==  198 )||(indexright==  199 )
								||(indexright==  200)||(indexright==  299 )||(indexright==  300)
								||(indexright==  301 )||(indexright==  302)||(indexright==  303)){														
									var pindexrighty = poitright[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;					
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} 
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==77)||(indextoshow==  78)||(indextoshow==  79)
								||(indextoshow==  80 )||(indextoshow== 81 )||(indextoshow== 82 )
								||(indextoshow== 83)||(indextoshow==84)||(indextoshow==193)
								||(indextoshow==   194 )||(indextoshow==  195 )||(indextoshow==  196)
								||(indextoshow==   197 )||(indextoshow==  198 )||(indextoshow==  199 )
								||(indextoshow==  200)||(indextoshow==  299 )||(indextoshow==  300)
								||(indextoshow==  301 )||(indextoshow==  302)||(indextoshow==  303)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==77)||(indextoshow==  78)||(indextoshow==  79)
								||(indextoshow==  80 )||(indextoshow== 81 )||(indextoshow== 82 )
								||(indextoshow== 83)||(indextoshow==84)||(indextoshow==193)
								||(indextoshow==   194 )||(indextoshow==  195 )||(indextoshow==  196)
								||(indextoshow==   197 )||(indextoshow==  198 )||(indextoshow==  199 )
								||(indextoshow==  200)||(indextoshow==  299 )||(indextoshow==  300)
								||(indextoshow==  301 )||(indextoshow==  302)||(indextoshow==  303)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+150){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+150){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+150){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
					}
				}
				}else if(ckviewleg==3){
					if(ckzoomin){
						
						if(camera.position.z>150){
							camera.position.z -= camerazspeed;
						}						
					}
					if(ckzoomout){
						
						if(camera.position.z<600){
							camera.position.z += camerazspeed;
						}						
					}
					if(ckzoominandout==true){					
					/*เมื่อมีการชี้เมาส์ที่จุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ*/
					if(ckzoompoitbody==true){
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งซ้าย*/
							if(indexright>=0){
								/*-------------ซูมด้านหน้า-----------------------*/
								if((indexright==160)||(indexright==   161)||(indexright==  162)
								||(indexright==   163)||(indexright==   164)||(indexright==   179)
								||(indexright==   180 )||(indexright==   181)||(indexright==   201)){														
									var pindexrighty = poitright[indexright].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indexright].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckzoompoitbody = false;					
										}							
									}
								/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/																			
								} 
							/*การตรวจสอบว่า หากเมาส์ชนกับจุดที่อยู่ทางฝั่งขวา*/
							}
					/*เมื่อตรวจพบว่า การซุมเข้าแต่ละจุดถึงตำแหน่งการมองที่พอเหมาะ (หยุดซุม) สถานะปกติ*/
					}else if(ckzoompoitbody==false ){
						/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						if(ckselectpoittoshow ==false){
							/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							if(ckselectmeridian==false){
								/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
								if(ckselectdeseas==true){
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
								/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
								}else {
									/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
									if(beforemousex != mouse.x||beforemousey != mouse.y){
										/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
										if(indexleft>=0||indexright>=0){
											/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
											for(var i = 0;i<poitleft.length;i++){
												poitleft[i].material.color.set(0x000000);											
											}
											/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
											showdatapoit.style.display = 'none';
											/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
											indexleft=-1;
											indexright=-1;
										}							
									}	
								}
							/*เมื่อตรวจสอบว่า หากมีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
							}else {
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
										/*ตรวจสอบว่าเป็นเส้นลมปราณใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/
										if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
											for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
												poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
											}		
										}
<?php
	}
?>	
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}	
								}
							}
						/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
						}else if(ckselectpoittoshow ==true){
							
							/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==160)||(indextoshow==   161)||(indextoshow==  162)
								||(indextoshow==   163)||(indextoshow==   164)||(indextoshow==   179)
								||(indextoshow==   180 )||(indextoshow==   181)||(indextoshow==   201)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
						}
					}
				/*เมื่อเลือก การซูมอัตโนมัติ ไม่ใช่*/
				}else {
					/*บังคับให้ การซุมจุดฝังเข็มหนึ่งๆ ส่วนร่างกาย สถานะปกติ หยุดทำงาน*/
					ckzoompoitbody = false;
					/*เมื่อมีการตรวจสอบว่าไม่มีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					if(ckselectpoittoshow ==false){
						/*เมื่อตรวจสอบว่า หากไม่มีการกดปุ่มเส้นลมปราณ เพื่อดูจุดฝังเข็มของเส้นนั้น จุดฝังเข็มจะเป็นสีแดงยาวตามเส้น*/
						if(ckselectmeridian==false){
							/*เมื่อตรวจสอบว่ามีการเลือกดูเมนูกลุ่มโรคย่อย ทำให้เกิดการเปลี่ยนสีของจุดฝังเข็มทั้งหมดที่โรคนั้นๆ ใช้*/
							if(ckselectdeseas==true){
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(statesendpoiturl){
												
                                            if(beforemousex != mouse.x||beforemousey != mouse.y){
                                           		if(indexleft>=0||indexright>=0){
                                                    for(var i = 0;i<poitleft.length;i++){
                                                        poitleft[i].material.color.set(0x000000);											
                                                    }
                                                    for(var i = 0;i<sumpoitsend.length;i++){
														poitleft[sumpoitsend[i]-1].material.color.set(0xff0000);
													}
                                                }
                                                showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
                                            }										
									}else{
										/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
										if(beforemousex != mouse.x||beforemousey != mouse.y){
											/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/	
											if(indexleft>=0||indexright>=0){
												/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
												for(var i = 0;i<poitleft.length;i++){
													poitleft[i].material.color.set(0x000000);											
												} 
												
	<?php 	
		$disease = "SELECT * FROM main_disease";
		$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
		$numdisease = 1;
		while($resultdisease = mysql_fetch_array($querydisease)){
			$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
			while($resultdisease2 = mysql_fetch_array($querydisease2)){
				
	?>
												/*ตรวจสอบว่าโรคย่อยใด ที่กำลังเลือกดูให้แสดงจุดฝังเข็มทั้งหมดเป็นสีแดง*/		
													if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
														for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
															poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
														}
													}
	<?php
				
				$numdisease2++;
			}		
			$numdisease++;
		}
	?>										
											}
												/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
												showdatapoit.style.display = 'none';
												/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
												indexleft=-1;
												indexright=-1;
										}										
									}										
									
							/*เมื่อตรวจสอบว่าไม่มีการเลือกดูเมนูกลุ่มโรคย่อย*/
							}else{
								/*หากเมาส์ไม่ได้อยู่เหนือ ณ จุดฝังเข็มนั้นๆ*/
								if(beforemousex != mouse.x||beforemousey != mouse.y){
									/*หากสถานะก่อนหน้า ตรวจพบว่ามีเมาส์วางเหนือจุดฝังเข็มหนึ่งๆ*/
									if(indexleft>=0||indexright>=0){
										/*ให้ทำการเปลี่ยนสีจุดฝังเข็มนั้นๆเป็นสีดำ*/
										for(var i = 0;i<poitleft.length;i++){
											poitleft[i].material.color.set(0x000000);											
										}
										/*ให้หยุดการแสดงกล่องข้อความเหนือจุดฝังเข็ม*/
										showdatapoit.style.display = 'none';
										/*รีเซ็ต ค่าตัวแปรการเลือกจุดฝังเข็ม เพื่อรอรับการรับค่าจุดต่อไป*/
										indexleft=-1;
										indexright=-1;
									}							
								}
							}
						}else {
							if(beforemousex != mouse.x||beforemousey != mouse.y){	
								if(indexleft>=0||indexright>=0){
									for(var i = 0;i<poitleft.length;i++){
										poitleft[i].material.color.set(0x000000);											
									}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
									if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
										for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
											poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
										}		
									}
<?php
	}
?>	
									showdatapoit.style.display = 'none';
									indexleft=-1;
									indexright=-1;
								}	
							}
						}
					/*เมื่อมีการตรวจสอบว่ามีการกดปุ่มซูม เฉพาะจุดใดจุดหนึ่ง เมาส์ไม่ได้วางเหนือจุดนั้นๆ*/
					}else if(ckselectpoittoshow ==true){
						/*ตรวจสอบว่า จุด ณ ที่เลือกปัจจุบันอยู่ด้านหน้า*/
						/*-------------ซูมด้านหน้า-----------------------*/
							if((indextoshow==160)||(indextoshow==   161)||(indextoshow==  162)
								||(indextoshow==   163)||(indextoshow==   164)||(indextoshow==   179)
								||(indextoshow==   180 )||(indextoshow==   181)||(indextoshow==   201)){								
									var pindexrighty = poitright[indextoshow].position.y;
									var spy = pindexrighty.toFixed( 0 )%5;
									var npy = pindexrighty.toFixed( 0 )-spy;									
									if(camera.position.y>npy){
										camera.position.y -= 5;
									}else if(camera.position.y<npy){
										camera.position.y += 5;
									}
									var pindexrightz = poitright[indextoshow].position.z;
									var spz = pindexrightz.toFixed( 0 )%5;
									var npz = pindexrightz.toFixed( 0 )-spz;	
									if(camera.position.z>npz+200){
										camera.position.z -= 5;
									}else if(camera.position.z<npz+200){
										camera.position.z += 5;
									}
									if(camera.position.z==npz+200){								
										if(camera.position.y==npy){
											ckselectpoittoshow=false;						
										}							
									}						
							/*-------------ซูมด้านข้าง และด้านหลัง-----------------------*/											
							}
					}
				}
				}
				
			}
		}	
		/*ทำการเรนเดอโมเดล*/			
		renderer.render(scene, camera);
	}
</script>
		