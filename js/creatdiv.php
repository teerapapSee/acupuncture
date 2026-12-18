<script type="text/javascript">
/*ฟังก์ชันสร้าง div รอการโหลดข้อมูล*/
	function creatLoadingDiv(){
		loading = document.createElement("div");
		loading.id = "loading";
		document.body.appendChild(loading);
		imloading = document.createElement("img");
		imloading.src = "images/loading.gif";
		imloading.style.width = "300px";
		imloading.style.height = "300px";
		loading.appendChild(imloading);
		processload = document.createElement("div");
		processload.id = "processload";
		loading.appendChild(processload);	
	}
/*ฟังก์ชันสร้าง div บรรจุองค์ประกอบทั้งหมดของโปรแกรม*/
	function creatDivOfContent(){
	/*สร้าง div สำหรับบรรจุ 3d และ องค์ประกอบทั้งหมด*/
		all = document.createElement("div");
		all.id = "all";
		document.body.appendChild(all);
	/*สร้าง div บรรจุ โมเดล*/
		divrender1 = document.createElement("div");
		divrender1.id = 'showbody';
		divrender1.style.display = "block";
		divrender1.style.marginLeft = "200px";
		all.appendChild(divrender1);	
	/*แสดงคำอธิบาย*/
		showdatapoit = document.createElement("div");
		showdatapoit.id = "showdata";
		document.body.appendChild(showdatapoit);
		showhelpscrolldiv= document.createElement("div");
		showhelpscrolldiv.id = "showhelpscrolldiv";
		document.body.appendChild(showhelpscrolldiv);
		showhelpscrollimg= document.createElement("img");
		showhelpscrollimg.src = "images/76830-200.png";
		showhelpscrollimg.width = "50";
		showhelpscrollimg.height = "50";
		showhelpscrolldiv.appendChild(showhelpscrollimg);
	}
/*ทำการสร้างปุ่มเลือกดูโมเดล*/
	function creatDivOfSelector(){
		hiddinselectdiv = document.createElement("div");
		hiddinselectdiv.id = "hoddenselectpoit2";
		hiddinselectdiv.innerHTML = "มุมมองโมเดล"; 
		hiddinselectdiv.style.display = "none";	
		all.appendChild(hiddinselectdiv);
		hiddinselectdiv.addEventListener('mousedown',onhiddinselectdivdown,false);		
	/*สร้างตัวเลือกหลัก 1*/
		selectdiv = document.createElement("div");
		selectdiv.id = "selectitem";
		all.appendChild(selectdiv);
		selectdiv.style.display = "block";		
		selectdivback = document.createElement("div");
		selectdivback.className = "selectpoitallback";
		selectdivback.style.marginTop = "7px";
		selectdivback.style.marginBottom = "-5px";
		selectdivback.addEventListener('mousedown',onselectdivbackdown,false);
	/*สร้างปุ๋มย้อนกลับ ภายในตัวเลือกหลัก 2 อันที่ 2*/
		selectdiv.appendChild(selectdivback);				
		selectdivbackpic = document.createElement("img");
		selectdivbackpic.src = "images/black.png";
		selectdivbackpic.width = "20";
		selectdivbackpic.height = "20";
		selectdivbackpic.style.position = "absolute";	
		selectdivbackpic.style.marginLeft = "-15px";
		selectdivbackpic.style.marginTop = "1px";
		selectdivback.appendChild(selectdivbackpic);	
	/*ตัวเลือกที่ 1*/
		selectOne = document.createElement("div");
		selectOne.id = "selectOne";
		selectdiv.appendChild(selectOne);
		selectOne.innerHTML = "มุมมองโมเดล";
		selectOne.style.cursor = "pointer";
	/*ตัวเลือกที่ 2*/
		selectTwo = document.createElement("div");
		selectTwo.id = "selectTwo";
		selectdiv.appendChild(selectTwo);
		selectTwo.innerHTML = "มุมมองของเส้นลมปราณ";
		selectTwo.style.cursor = "pointer";
	/*ตัวเลือกที่ 3*/
		selectThree = document.createElement("div");
		selectThree.id = "selectThree";
		selectdiv.appendChild(selectThree);
		selectThree.innerHTML = "มุมมองของโรค";
	/*สร้าง ตัวเลือกหลัก 2 ภายในตัวเลือกหลัก 1*/
		creatInselect();
		creatInsideInselect();
		creatInsideButtonInSelectTwoOut();
		
	
	}
/*ส่วนเมนูย่อยค้นหาจุดฝังเข็ม*/
	function creatdivselectpoit(){
		hiddinselectpoitdiv = document.createElement("div");
		hiddinselectpoitdiv.id = "hoddenselectpoit";
		hiddinselectpoitdiv.innerHTML = "ค้นหาข้อมูล"; 
		hiddinselectpoitdiv.style.display = "block";	
		all.appendChild(hiddinselectpoitdiv);
		hiddinselectpoitdiv.addEventListener('mousedown',onhiddinselectpoitdivdown,false);	
		selectpoitdiv= document.createElement("div");
		selectpoitdiv.id = "selectpoit";
		selectpoitdiv.style.display = "none";
		all.appendChild(selectpoitdiv);		
		selectpoitdivback = document.createElement("div");
		selectpoitdivback.className = "selectpoitallback";
		selectpoitdivback.style.marginTop = "7px";
		selectpoitdivback.style.marginBottom = "-5px";
		selectpoitdivback.addEventListener('mousedown',onselectdivbackdown,false);
	/*สร้างปุ๋มย้อนกลับ ภายในตัวเลือกหลัก 2 อันที่ 2*/
		selectpoitdiv.appendChild(selectpoitdivback);				
		selectpoitdivbackpic = document.createElement("img");
		selectpoitdivbackpic.src = "images/black.png";
		selectpoitdivbackpic.width = "20";
		selectpoitdivbackpic.height = "20";
		selectpoitdivbackpic.style.position = "absolute";	
		selectpoitdivbackpic.style.marginLeft = "-15px";
		selectpoitdivbackpic.style.marginTop = "1px";
		selectpoitdivback.appendChild(selectpoitdivbackpic);
		selectpoitall= document.createElement("div");
		selectpoitall.className = "selectdivpoitall";
		selectpoitall.style.height="40px";
		selectpoitdiv.appendChild(selectpoitall);		
		selectpoitall.style.marginTop = "10px";
		selectpoitallinnerHTML= document.createElement("div");
		selectpoitallinnerHTML.style.cursor = "pointer";
		selectpoitallinnerHTML.innerHTML = "ค้นหาจุดฝังเข็ม";
		selectpoitall.appendChild(selectpoitallinnerHTML);
		selectpoitallinnerHTML.style.marginTop = "5px";
		selectpoitallinnerHTML.addEventListener('mousedown',onselectpoitallinnerHTMLdown,false);
		selectpoitallOut = document.createElement("div");
		selectpoitallOut.id = "selectpoitallOut";
		selectpoitall.appendChild(selectpoitallOut);		
		selectpoitallOut.style.marginTop = "-5px";
		selectpoitallOut.style.marginLeft = "0px";
		selectpoitallOut.style.display = "none";		
		selectpoitallOutback = document.createElement("div");
		selectpoitallOutback.className = "selectpoitallback";
		selectpoitallOutback.style.marginTop = "7px";
		selectpoitallOutback.style.marginBottom = "-5px";		
	/*สร้างปุ๋มย้อนกลับ ภายในตัวเลือกหลัก 2 อันที่ 2*/
		selectpoitallOut.appendChild(selectpoitallOutback);				
		selectpoitallOutbackpic = document.createElement("img");
		selectpoitallOutbackpic.src = "images/black.png";
		selectpoitallOutbackpic.width = "20";
		selectpoitallOutbackpic.height = "20";
		selectpoitallOutbackpic.style.position = "absolute";	
		selectpoitallOutbackpic.style.marginLeft = "-15px";
		selectpoitallOutbackpic.style.marginTop = "1px";
		selectpoitallOutback.appendChild(selectpoitallOutbackpic);
		selectpoitallOutback.addEventListener('mousedown',onselectpoitallOutbackdown,false);	
		selectqfinddiv = document.createElement("div");
		selectqfinddiv.className = "selectqfinddiv";
		selectpoitallOut.appendChild(selectqfinddiv);
		selectqfinddiv.innerHTML = "เลือกวิธีการค้นหา";
		selectqfindout = document.createElement("select");
		selectqfindout.id = "selectqfindout";
		selectpoitallOut.appendChild(selectqfindout);
		findidpoitq = document.createElement("option");
		findidpoitq.innerHTML = "รหัสจุดฝังเข็ม";
		selectqfindout.appendChild(findidpoitq);
		findnamepoitq = document.createElement("option");
		findnamepoitq.innerHTML = "ชื่อภาษาไทย";
		selectqfindout.appendChild(findnamepoitq);
		findnamengpoitq = document.createElement("option");
		findnamengpoitq.innerHTML = "พินอิน";
		selectqfindout.appendChild(findnamengpoitq);
		findtextqfinddiv = document.createElement("div");
		findtextqfinddiv.className = "selectqfinddiv";
		selectpoitallOut.appendChild(findtextqfinddiv);
		findtextqfinddiv.innerHTML = "พิมพ์ข้อความที่ต้องการ";
		findtextq= document.createElement("input");
		findtextq.id = "findtextq";
		findtextq.type = "text";
		findtextq.placeholder = "กรอกข้อความลงที่นี่";
		selectpoitallOut.appendChild(findtextq);
		findtextq.style.marginBottom = "10px";	
		selectpoitallalldiv= document.createElement("div");
		selectpoitallalldiv.className = "selectpoitallback";
		selectpoitallalldiv.style.display = "inline-block";
		selectpoitallalldiv.style.padding="0px";
		selectpoitallalldiv.style.width = "70px";
		selectpoitallalldiv.style.height = "40px";
		selectpoitallOut.appendChild(selectpoitallalldiv);
		selectpoitallalldiv.innerHTML = "ALL";
		selectpoitallalldiv.style.position = "relative";
		selectpoitallalldiv.style.top = "0px";
		selectpoitallalldiv.style.fontSize = "25px";
		selectpoitallalldiv.style.marginBottom = "10px";
		selectpoitallalldiv.addEventListener('mousedown',onselectpoitallalldivdown,false);
		selectpoitallfinddiv= document.createElement("div");
		selectpoitallfinddiv.className = "selectpoitallback";
		selectpoitallfinddiv.style.display = "inline-block";
		selectpoitallfinddiv.style.marginLeft = "10px";
		selectpoitallfinddiv.style.padding="0px";
		selectpoitallfinddiv.style.width = "70px";
		selectpoitallfinddiv.style.height = "40px";
		selectpoitallOut.appendChild(selectpoitallfinddiv);
		selectpoitallfinddiv.innerHTML = "ค้นหา";
		selectpoitallfinddiv.style.position = "relative";
		selectpoitallfinddiv.style.top = "0px";
		selectpoitallfinddiv.style.fontSize = "25px";
		selectpoitallfinddiv.style.marginBottom = "10px";
		selectpoitallfinddiv.addEventListener('mousedown',onselectpoitallfinddivdown,false);		
		findpoitallshowdivout= document.createElement("div");
		findpoitallshowdivout.className = "findpoitallshowdivout";
		selectpoitallOut.appendChild(findpoitallshowdivout);
		findpoitallshowdivout.addEventListener("mouseover",displayscroll,false);
		findpoitallshowdivout.addEventListener("mouseout",hildscroll,false);
<?php 	
	$meridian = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID ";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	$nummeridian = 0;
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
		acidsend[<?php echo $nummeridian; ?>] = <?php echo trim($resultmeridian["AcupunctureID"]); ?>;
		acpasssend[<?php echo $nummeridian; ?>] = "<?php echo trim($resultmeridian["PassName"]); ?>";
		acpasssmallsend[<?php echo $nummeridian; ?>] = "<?php echo strtolower(trim($resultmeridian["PassName"])); ?>";
		acnamesend[<?php echo $nummeridian; ?>] = "<?php echo trim($resultmeridian["name"]); ?>";
		acnameengsend[<?php echo $nummeridian; ?>] = "<?php echo trim($resultmeridian["EngName"]); ?>";
		acnameengsmallsend[<?php echo $nummeridian; ?>] = "<?php echo strtolower(trim($resultmeridian["EngName"])); ?>";
<?php
		if($nummeridian%2==0){
?>			
		findpoitallshowdiv[<?php echo $nummeridian; ?>] = document.createElement("div");
		findpoitallshowdiv[<?php echo $nummeridian; ?>].innerHTML = "<?php echo $resultmeridian["PassName"] ?>&nbsp;&nbsp;<?php echo $resultmeridian["EngName"] ?><br/>(<?php echo $resultmeridian["name"] ?>)";
		findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "divMeridian1";
		findpoitallshowdivout.appendChild(findpoitallshowdiv[<?php echo $nummeridian; ?>]);
		findpoitallshowdiv[<?php echo $nummeridian; ?>].style.width = "100%";
		findpoitallshowdiv[<?php echo $nummeridian; ?>].addEventListener('mousedown',onfindpoitallshowdiv<?php echo $nummeridian; ?>down,false);
<?php
		}else if($nummeridian%2==1){
?>
		findpoitallshowdiv[<?php echo $nummeridian; ?>] = document.createElement("div");
		findpoitallshowdiv[<?php echo $nummeridian; ?>].innerHTML = "<?php echo $resultmeridian["PassName"] ?>&nbsp;&nbsp;<?php echo $resultmeridian["EngName"] ?><br/>(<?php echo $resultmeridian["name"] ?>)";
		findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "divMeridian2";
		findpoitallshowdivout.appendChild(findpoitallshowdiv[<?php echo $nummeridian; ?>]);
		findpoitallshowdiv[<?php echo $nummeridian; ?>].style.width = "100%";
		findpoitallshowdiv[<?php echo $nummeridian; ?>].addEventListener('mousedown',onfindpoitallshowdiv<?php echo $nummeridian; ?>down,false);
<?php
		}
		$nummeridian++;
	}
?>		
		selectpoitdesese= document.createElement("div");
		selectpoitdesese.className = "selectdivpoitall";
		selectpoitdesese.style.height="40px";
		selectpoitdiv.appendChild(selectpoitdesese);		
		selectpoitdesese.style.marginTop = "10px";
		selectpoitdeseseinnerHTML= document.createElement("div");
		selectpoitdeseseinnerHTML.style.cursor = "pointer";
		selectpoitdeseseinnerHTML.innerHTML = "ค้นหาโรคที่ต้องการ";
		selectpoitdesese.appendChild(selectpoitdeseseinnerHTML);
		selectpoitdeseseinnerHTML.style.marginTop = "5px";
		selectpoitdeseseinnerHTML.addEventListener('mousedown',onselectpoitdeseseinnerHTMLdown,false);
		
		
		
		
		selectpoitdeseseOut = document.createElement("div");
		selectpoitdeseseOut.id = "selectpoitdeseseOut";
		selectpoitdesese.appendChild(selectpoitdeseseOut);		
		selectpoitdeseseOut.style.marginTop = "-5px";
		selectpoitdeseseOut.style.marginLeft = "0px";
		selectpoitdeseseOut.style.display = "none";		
		selectpoitdeseseOutback = document.createElement("div");
		selectpoitdeseseOutback.className = "selectpoitallback";
		selectpoitdeseseOutback.style.marginTop = "7px";
		selectpoitdeseseOutback.style.marginBottom = "-5px";		
	/*สร้างปุ๋มย้อนกลับ ภายในตัวเลือกหลัก 2 อันที่ 2*/
		selectpoitdeseseOut.appendChild(selectpoitdeseseOutback);				
		selectpoitdeseseOutbackpic = document.createElement("img");
		selectpoitdeseseOutbackpic.src = "images/black.png";
		selectpoitdeseseOutbackpic.width = "20";
		selectpoitdeseseOutbackpic.height = "20";
		selectpoitdeseseOutbackpic.style.position = "absolute";	
		selectpoitdeseseOutbackpic.style.marginLeft = "-15px";
		selectpoitdeseseOutbackpic.style.marginTop = "1px";
		selectpoitdeseseOutback.appendChild(selectpoitdeseseOutbackpic);
		selectpoitdeseseOutback.addEventListener('mousedown',onselectpoitdeseseOutbackdown,false);	
		
		selectpoitdeseseqfinddiv = document.createElement("div");
		selectpoitdeseseqfinddiv.className = "selectqfinddiv";
		selectpoitdeseseOut.appendChild(selectpoitdeseseqfinddiv);
		selectpoitdeseseqfinddiv.innerHTML = "พิมพ์ชื่อโรคที่ต้องการ";
		selectpoitdesesefindtextq= document.createElement("input");
		selectpoitdesesefindtextq.id = "selectpoitdesesefindtextq";
		selectpoitdesesefindtextq.type = "text";
		selectpoitdesesefindtextq.placeholder = "กรอกข้อความลงที่นี่";
		selectpoitdeseseOut.appendChild(selectpoitdesesefindtextq);
		selectpoitdesesefindtextq.style.marginBottom = "10px";	
		selectpoitdesesealldiv= document.createElement("div");
		selectpoitdesesealldiv.className = "selectpoitallback";
		selectpoitdesesealldiv.style.display = "inline-block";
		selectpoitdesesealldiv.style.padding="0px";
		selectpoitdesesealldiv.style.width = "70px";
		selectpoitdesesealldiv.style.height = "40px";
		selectpoitdeseseOut.appendChild(selectpoitdesesealldiv);
		selectpoitdesesealldiv.innerHTML = "ALL";
		selectpoitdesesealldiv.style.position = "relative";
		selectpoitdesesealldiv.style.top = "0px";
		selectpoitdesesealldiv.style.fontSize = "25px";
		selectpoitdesesealldiv.style.marginBottom = "10px";
		selectpoitdesesealldiv.addEventListener('mousedown',onselectpoitdesesealldivdown,false);
		selectpoitdesesefinddiv= document.createElement("div");
		selectpoitdesesefinddiv.className = "selectpoitallback";
		selectpoitdesesefinddiv.style.display = "inline-block";
		selectpoitdesesefinddiv.style.marginLeft = "10px";
		selectpoitdesesefinddiv.style.padding="0px";
		selectpoitdesesefinddiv.style.width = "70px";
		selectpoitdesesefinddiv.style.height = "40px";
		selectpoitdeseseOut.appendChild(selectpoitdesesefinddiv);
		selectpoitdesesefinddiv.innerHTML = "ค้นหา";
		selectpoitdesesefinddiv.style.position = "relative";
		selectpoitdesesefinddiv.style.top = "0px";
		selectpoitdesesefinddiv.style.fontSize = "25px";
		selectpoitdesesefinddiv.style.marginBottom = "10px";
		selectpoitdesesefinddiv.addEventListener('mousedown',onselectpoitdesesefinddivdown,false);		
		selectpoitdesesefindpoitallshowdivout= document.createElement("div");
		selectpoitdesesefindpoitallshowdivout.className = "findpoitallshowdivout2";
		selectpoitdeseseOut.appendChild(selectpoitdesesefindpoitallshowdivout);
		selectpoitdesesefindpoitallshowdivout.addEventListener("mouseover",displayscroll,false);
		selectpoitdesesefindpoitallshowdivout.addEventListener("mouseout",hildscroll,false);
		
		
		
		
		
		
		
		if(urltop.indexOf("poit=")!=-1){
			showdescliptionpoit= document.createElement("div");
			showdescliptionpoit.id = "showdescliptionpoit";
			all.appendChild(showdescliptionpoit);
			showdescliptionpoitToppic= document.createElement("div");
			showdescliptionpoitToppic.className = "buttonInSelectTwoOn";
			showdescliptionpoitToppic.style.height = "50px";
			showdescliptionpoit.appendChild(showdescliptionpoitToppic);
			divacsendgroup = document.createElement("div");
			divacsendgroup.id = "divacsendgroup";
			showdescliptionpoit.appendChild(divacsendgroup);
			divacsendgroup.addEventListener("mouseover",displayscroll,false);
			divacsendgroup.addEventListener("mouseout",hildscroll,false);
			for(var i = 0;i<ckdesesesendid.length;i++){
				if(ckdesesesendid[i]==subdesend){
					showdescliptionpoitToppic.innerHTML = ckdesesesend[i]+"";
					break;
				}
			}
			var ipassi = 0;
			if(mainacsendbackup2!=""){
				toppicmainpoitsend= document.createElement("div");
				toppicmainpoitsend.className = "subdipoitmain";
				divacsendgroup.appendChild(toppicmainpoitsend);
				toppicmainpoitsend.innerHTML = "จุดฝังเข็มหลัก";
				toppicmainpoitsend.style.fontSize = "15px";
				toppicmainpoitsend.style.height = "30px";				
<?php
	$acupunsend = "SELECT * FROM acupuncture";
	$queryacupunsend =  mysql_query($acupunsend) or die ("Error Query [".$acupunsend."]");
	$numacupunsend = 0;
	while($resultacupunsend = mysql_fetch_array($queryacupunsend)){
?>
				showdescliptionpoitacmain[<?php echo $numacupunsend; ?>] =document.createElement("div");
				showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].innerHTML = acpasssend[<?php echo $numacupunsend; ?>]+"&nbsp;&nbsp;"+acnameengsend[<?php echo $numacupunsend; ?>]+"<br/>("+acnamesend[<?php echo $numacupunsend; ?>]+")";
				divacsendgroup.appendChild(showdescliptionpoitacmain[<?php echo $numacupunsend; ?>]);
				showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].style.display = "none";
				showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].addEventListener('mousedown',onshowdescliptionpoitacmain<?php echo $numacupunsend; ?>Down,false);
<?php
		$numacupunsend++;
	}
?>				for(var i = 0;i<mainacsend.length;i++){
					for(var j = 0;j<acidsend.length;j++){
						if(mainacsend[i]==acidsend[j]){
							if(ipassi%2==0){
								showdescliptionpoitacmain[j].className = "divMeridian1";
								showdescliptionpoitacmain[j].style.width = "100%";	
								showdescliptionpoitacmain[j].style.display = "block";
								ipassi++;
							}else if(ipassi%2==1){
								showdescliptionpoitacmain[j].className = "divMeridian2";
								showdescliptionpoitacmain[j].style.width = "100%";	
								showdescliptionpoitacmain[j].style.display = "block";
								ipassi++	
							}
							
							break;
						}
					}
				}	
				
			}
			if(subacsendbackup2!=""){
				toppicsubpoitsend= document.createElement("div");
				toppicsubpoitsend.className = "subdipoitmain2";
				divacsendgroup.appendChild(toppicsubpoitsend);
				toppicsubpoitsend.innerHTML = "จุดฝังเข็มเสริม";
				toppicsubpoitsend.style.fontSize = "15px";
				toppicsubpoitsend.style.height = "30px";

<?php
	$acupunsend = "SELECT * FROM acupuncture";
	$queryacupunsend =  mysql_query($acupunsend) or die ("Error Query [".$acupunsend."]");
	$numacupunsend = 0;
	while($resultacupunsend = mysql_fetch_array($queryacupunsend)){
?>
				showdescliptionpoitacsub[<?php echo $numacupunsend; ?>] =document.createElement("div");
				showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].innerHTML = acpasssend[<?php echo $numacupunsend; ?>]+"&nbsp;&nbsp;"+acnameengsend[<?php echo $numacupunsend; ?>]+"<br/>("+acnamesend[<?php echo $numacupunsend; ?>]+")";
				divacsendgroup.appendChild(showdescliptionpoitacsub[<?php echo $numacupunsend; ?>]);
				showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].style.display = "none";
				showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].addEventListener('mousedown',onshowdescliptionpoitacsub<?php echo $numacupunsend; ?>Down,false);
<?php
		$numacupunsend++;
	}
?>	
				for(var i = 0;i<subacsend.length;i++){
					for(var j = 0;j<acidsend.length;j++){
						if(subacsend[i]==acidsend[j]){
							
							if(ipassi%2==0){
								showdescliptionpoitacsub[j].className = "divMeridian1";
								showdescliptionpoitacsub[j].style.width = "100%";	
								showdescliptionpoitacsub[j].style.display = "block";	
								ipassi++;
							}else if(ipassi%2==1){
								showdescliptionpoitacsub[j].className = "divMeridian2";
								showdescliptionpoitacsub[j].style.width = "100%";	
								showdescliptionpoitacsub[j].style.display = "block";
								
								ipassi++;	
							}
							
							break;
						}
					}
				}	
			}
			
		
		}
<?php 
	$acupuncture = "SELECT * FROM acupuncture";
	$queryacupuncture =  mysql_query($acupuncture) or die ("Error Query [".$acupuncture."]");	
	while($resultacupuncture = mysql_fetch_array($queryacupuncture)){
?>
		passac[<?php echo ($resultacupuncture["AcupunctureID"]-1); ?>]="<?php echo $resultacupuncture["PassName"]; ?>";			
<?php				
	}
?>		
		
	}
/*สร้างกรอบตัวเลือกย่อย*/
	function creatInselect(){
		inSelectOne = document.createElement("div");
		inSelectOne.id = "inSelectOne";
		selectdiv.appendChild(inSelectOne);
		inSelectTwo = document.createElement("div");
		inSelectTwo.id = "inSelectTwo";
		selectdiv.appendChild(inSelectTwo);
		inSelectTwo.addEventListener("mouseover",displayscroll,false);
		inSelectTwo.addEventListener("mouseout",hildscroll,false);
		inSelectThree = document.createElement("div");
		inSelectThree.id = "inSelectThree";
		selectdiv.appendChild(inSelectThree);
		inSelectThree.addEventListener("mouseover",displayscroll,false);
		inSelectThree.addEventListener("mouseout",hildscroll,false);
	}
/*สร้างตัวเลือก*/
	function creatInsideInselect(){
	/*สร้าง div บรรจุตัวหนังสือ และ div ที่เป็นปุ๋มเลือกโมเดล ในตัวเลือกหลัก 2 อันที่ 1*/
		selectontTopname = document.createElement("div");
		selectontTopname.id = "topnameSelectOne";
		inSelectOne.appendChild(selectontTopname);
		selectontTopname.innerHTML = "มุมมองโมเดล";
		allInoneSelect = document.createElement("div");
		allInoneSelect.id = "allInoneSelect";
		allInoneSelect.style.width = "168px";
		allInoneSelect.style.overflow = "hidden";
		inSelectOne.appendChild(allInoneSelect);
		allInoneSelect.addEventListener("mouseover",displayscroll,false);
		allInoneSelect.addEventListener("mouseout",hildscroll,false);
		inallInoneSelect = document.createElement("div");
		inallInoneSelect.id = "inallInoneSelect";
		inallInoneSelect.style.width = "400px";
		allInoneSelect.appendChild(inallInoneSelect);
		underSelect = document.createElement("div");
		underSelect.id = "underSelect";
		underSelect.style.width = "400px";
		underSelect.innerHTML = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
		+"&nbsp;&nbsp;&nbsp;&nbsp;ย้อนกลับ&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ส่วน"
		+"ลำตัว&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ส่วน"
		+"หัว&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ส่วน"
		+"แขน&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ส่วนขา";
	/*สร้างปุ๋มย้อนกลับ ในตัวเลือกหลัก 2 อันที่ 1*/
		inSelectOneToSelectBlack = document.createElement("div");
		inSelectOneToSelectBlack.className = "inSelectOneToSelect";
		inallInoneSelect.appendChild(inSelectOneToSelectBlack);
		inSelectOneToSelectBlackpic = document.createElement("img");
		inSelectOneToSelectBlackpic.src = "images/black.png";
		inSelectOneToSelectBlackpic.width = "40";
		inSelectOneToSelectBlackpic.height = "40";
		inSelectOneToSelectBlackpic.style.position = "absolute";	
		inSelectOneToSelectBlackpic.style.marginLeft = "-20px";
		inSelectOneToSelectBlackpic.style.marginTop = "5px";
		inSelectOneToSelectBlack.appendChild(inSelectOneToSelectBlackpic);
	/*การตรวจสอบว่ามีการส่งค่าจุดฝังเข็มมามั้ย หากมีการส่งให้ตรวจเช็คว่า จุดที่ส่งมาทั้งหมด อยู่ในโมเดลส่วนไหนบ้างให้ทำการ เปลี่ยนสี ตัวเลือกหลัก 2 อันที่ 1 เป็นสีแดง*/
	/*ถ้าไม่ได้ส่งค่าจุดใดมาเลยไม่ต้องเปลี่ยนสีทั้งหมด*/
		inSelectOneToSelectBody = document.createElement("div");
		inSelectOneToSelectBody.className = "inSelectOneToSelect";
		inallInoneSelect.appendChild(inSelectOneToSelectBody);
		inSelectOneToSelectBodypic = document.createElement("img");
		inSelectOneToSelectBodypic.src = "images/iconbody.png";
		inSelectOneToSelectBodypic.width = "40";
		inSelectOneToSelectBodypic.height = "40";
		inSelectOneToSelectBodypic.style.position = "absolute";	
		inSelectOneToSelectBodypic.style.marginLeft = "-20px";
		inSelectOneToSelectBodypic.style.marginTop = "5px";
		inSelectOneToSelectBody.appendChild(inSelectOneToSelectBodypic);
		inSelectOneToSelectHead = document.createElement("div");
		inSelectOneToSelectHead.className = "inSelectOneToSelect";
		inallInoneSelect.appendChild(inSelectOneToSelectHead);
		inSelectOneToSelectHeadpic = document.createElement("img");
		inSelectOneToSelectHeadpic.src = "images/iconhead.png";
		inSelectOneToSelectHeadpic.width = "40";
		inSelectOneToSelectHeadpic.height = "40";
		inSelectOneToSelectHeadpic.style.position = "absolute";	
		inSelectOneToSelectHeadpic.style.marginLeft = "-20px";
		inSelectOneToSelectHeadpic.style.marginTop = "5px";
		inSelectOneToSelectHead.appendChild(inSelectOneToSelectHeadpic);
		inSelectOneToSelectArm = document.createElement("div");
		inSelectOneToSelectArm.className = "inSelectOneToSelect";
		inallInoneSelect.appendChild(inSelectOneToSelectArm);
		inSelectOneToSelectArmpic = document.createElement("img");
		inSelectOneToSelectArmpic.src = "images/iconarm.png";
		inSelectOneToSelectArmpic.width = "30";
		inSelectOneToSelectArmpic.height = "30";
		inSelectOneToSelectArmpic.style.position = "absolute";	
		inSelectOneToSelectArmpic.style.marginLeft = "-20px";
		inSelectOneToSelectArmpic.style.marginTop = "10px";
		inSelectOneToSelectArm.appendChild(inSelectOneToSelectArmpic);
		inSelectOneToSelectLeg = document.createElement("div");
		inSelectOneToSelectLeg.className = "inSelectOneToSelect";
		inallInoneSelect.appendChild(inSelectOneToSelectLeg);
		inSelectOneToSelectLegpic = document.createElement("img");
		inSelectOneToSelectLegpic.src = "images/iconleg.png";
		inSelectOneToSelectLegpic.width = "30";
		inSelectOneToSelectLegpic.height = "30";
		inSelectOneToSelectLegpic.style.position = "absolute";	
		inSelectOneToSelectLegpic.style.marginLeft = "-20px";
		inSelectOneToSelectLegpic.style.marginTop = "10px";
		inSelectOneToSelectLeg.appendChild(inSelectOneToSelectLegpic);	
		allInoneSelect.appendChild(underSelect);			
		divToppicmodelview = document.createElement("div");
		divToppicmodelview.className = "buttonInSelectTwoOn";
		divToppicmodelview.style.marginTop = "75px";
		inSelectOne.appendChild(divToppicmodelview);	
		viewALL = document.createElement("div");
		viewALL.className = "inSelectOneToSelect";
		viewALL.style.height = "33px";
		viewALL.style.width = "40px";
		viewALL.style.paddingTop = "7px";
		viewALL.style.fontSize = "15px";
		viewALL.style.color = "#000000";
		divToppicmodelview.appendChild(viewALL);
		viewALLPic= document.createElement("div");
		viewALLPic.innerHTML = "ALL";
		viewALL.appendChild(viewALLPic);
		viewALL.style.display = "inline-block";
		viewALL.style.marginLeft= "-10px";		
			
		divToppicmodelviewHTML = document.createElement("div");
		divToppicmodelviewHTML.innerHTML = "จุดฝังเข็มทั้งหมด";	
		divToppicmodelviewHTML.style.paddingTop = "10px";
		divToppicmodelviewHTML.style.marginLeft= "-5px";
		divToppicmodelviewHTML.style.fontSize = "15px";
		divToppicmodelview.appendChild(divToppicmodelviewHTML);
	 	divToppicmodelviewHTML.style.display = "inline-block";
		divacviewModelAll = document.createElement("div");
		divacviewModelAll.className = "divacviewModelAll";
		inSelectOne.appendChild(divacviewModelAll);
		divacviewModelAll.addEventListener("mouseover",displayscroll,false);
		divacviewModelAll.addEventListener("mouseout",hildscroll,false);
		viewALL.addEventListener('mousedown',onviewALLDown,false);
		inSelectOneToSelectBlack.addEventListener('mousedown',oninSelectOneToBlackDown,false);
		inSelectOneToSelectBody.addEventListener('mousedown',onselectpoitbody,false);
		inSelectOneToSelectHead.addEventListener('mousedown',onselectpoithead,false);
		inSelectOneToSelectArm.addEventListener('mousedown',onselectpoitarm,false);
		inSelectOneToSelectLeg.addEventListener('mousedown',onselectpoitfoot,false);
		if(urltop.indexOf("poit=")!=-1){
			selectOne.style.display = "block";
			selectTwo.style.display = "block";
			selectThree.style.display = "block";
			inSelectOne.style.display = "none";
			inSelectTwo.style.display = "none";
			inSelectThree.style.display = "none";
			selectTwo.style.marginTop = "55px";
			selectThree.style.marginTop = "100px";
			selectdiv.style.height = "200px";
		}
		/*สร้าง ปุ่มของจุดฝังเข็มทุกจุดในตัวเลือกย่อยมุมมองโมเดล*/		
<?php 	
	$meridian = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID ";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	$nummeridian = 0;
	while($resultmeridian = mysql_fetch_array($querymeridian)){
		if($nummeridian%2==0){
?>			
		divacupuncture[<?php echo $nummeridian; ?>] = document.createElement("div");
		divacupuncture[<?php echo $nummeridian; ?>].innerHTML = "<?php echo $resultmeridian["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultmeridian["EngName"] ?><br/>(<?php echo $resultmeridian["name"] ?>)";
		divacupuncture[<?php echo $nummeridian; ?>].className = "divMeridian1";
		divacviewModelAll.appendChild(divacupuncture[<?php echo $nummeridian; ?>]);
		divacupuncture[<?php echo $nummeridian; ?>].style.width = "100%";
		divacupuncture[<?php echo $nummeridian; ?>].addEventListener('mousedown',ondivacupuncture<?php echo $nummeridian; ?>down,false);
<?php
		}else if($nummeridian%2==1){
?>
		divacupuncture[<?php echo $nummeridian; ?>] = document.createElement("div");
		divacupuncture[<?php echo $nummeridian; ?>].innerHTML = "<?php echo $resultmeridian["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultmeridian["EngName"] ?><br/>(<?php echo $resultmeridian["name"] ?>)";
		divacupuncture[<?php echo $nummeridian; ?>].className = "divMeridian2";
		divacviewModelAll.appendChild(divacupuncture[<?php echo $nummeridian; ?>]);
		divacupuncture[<?php echo $nummeridian; ?>].style.width = "100%";
		divacupuncture[<?php echo $nummeridian; ?>].addEventListener('mousedown',ondivacupuncture<?php echo $nummeridian; ?>down,false);
<?php
		}
		$nummeridian++;
	}
?>
		/*สร้างปุ่มย้อนกลับของเมนูเส้นลมปราณ*/		
		buttonInSelectTwoBlack = document.createElement("div");
		buttonInSelectTwoBlack.id = "buttonInSelectTwoBlack";
		inSelectTwo.appendChild(buttonInSelectTwoBlack);				
		buttonInSelectTwoBlackPic = document.createElement("img");
		buttonInSelectTwoBlackPic.src = "images/black.png";
		buttonInSelectTwoBlackPic.width = "20";
		buttonInSelectTwoBlackPic.height = "20";
		buttonInSelectTwoBlackPic.style.position = "absolute";	
		buttonInSelectTwoBlackPic.style.marginLeft = "-10px";
		buttonInSelectTwoBlackPic.style.marginTop = "1px";
		buttonInSelectTwoBlack.appendChild(buttonInSelectTwoBlackPic);	
		/*สร้างตัวเลือกเส้นลมปราณ*/	
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>			
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.className = "buttonInSelectTwoOne";
		inSelectTwo.appendChild(buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>);
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.style.height = "50px";
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.style.paddingTop = "0px";
<?php
	}
?>
		/*สร้างปุ่มย้อนกลับของเมนูมุมมองโรค*/
		backdisease = document.createElement("div");
		backdisease.id = "backdisease";
		inSelectThree.appendChild(backdisease);				
		backdiseasepic = document.createElement("img");
		backdiseasepic.src = "images/black.png";
		backdiseasepic.width = "20";
		backdiseasepic.height = "20";
		backdiseasepic.style.position = "absolute";	
		backdiseasepic.style.marginLeft = "-10px";
		backdiseasepic.style.marginTop = "1px";
		backdisease.appendChild(backdiseasepic);
		/*สร้างตัสเลือกกลุ่มโรคหลัก*/
<?php 	
	$numquerydisease2 = 0;
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
?>
		maindisease<?php echo $resultdisease["Main_ID"]; ?> = document.createElement("div");
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.className = "buttonInSelectTwoOne2";
		inSelectThree.appendChild(maindisease<?php echo $resultdisease["Main_ID"]; ?>);
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.style.height = "50px";
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>  = document.createElement("div");
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.appendChild(maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>);
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.innerHTML = "<?php echo trim($resultdisease["Main_Name"]); ?>";
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.style.cursor = "pointer";
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.style.display = "block";
	/*ส่วนของตัวเลือกระบุส่วนของโมเดลที่เส้นลมปราณผ่าน ในตัวเลือกหลัก 2 อันที่ 2 เส้นลมปราณที่ 1*/
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?> = document.createElement("div");
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.id = "maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>";
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.appendChild(maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>);
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.width = "160px";		
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.display = "none";
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.overflow = "hidden"
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.marginTop = "-5px";
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?> = document.createElement("div");
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.className = "backmdisease";
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.style.height = "50px";
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.style.width = "150px";
	/*สร้างปุ๋มย้อนกลับ ภายในตัวเลือกหลัก 2 อันที่ 2*/
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.appendChild(maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>);				
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?> = document.createElement("img");
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.src = "images/black.png";
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.width = "20";
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.height = "20";
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.style.position = "relative";	
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.style.marginLeft = "-10px";
		maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>.style.marginTop = "15px";
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.appendChild(maindiseasebackpic<?php echo $resultdisease["Main_ID"]; ?>);
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.addEventListener('mousedown',onmaindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>Down,false);
		/*ทำการตรวจสอบว่า กลุ่มโรคหลักจุดฝังเข็มที่ใช้ อยู่ในส่วนใดของโมเดลบ้าง*/
<?php 	
		$gropsecmenttodisese = array();
		$disease3 = "SELECT * FROM disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."' GROUP BY acupuncture_body.secment";
		$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
		while($resultdisease3 = mysql_fetch_array($querydisease3)){
			array_push($gropsecmenttodisese,$resultdisease3["secment"]);
		}
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
			$disease3 = "SELECT * FROM disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numsubmainpoitbody = 0;
			$numsubmainpoithead = 0;
			$numsubmainpoitarm = 0;
			$numsubmainpoitfoot = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($resultdisease3["secment"]=='body'){
?>
			submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubmainpoitbody; ?>] = <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubmainpoitbody++;
				}else if($resultdisease3["secment"]=='head'){
?>
			submainpoithead<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubmainpoithead; ?>] = <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubmainpoithead++;
				}else if($resultdisease3["secment"]=='arm'){
?>
			submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubmainpoitarm; ?>]= <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubmainpoitarm++;
				}else if($resultdisease3["secment"]=='foot'){
?>
			submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubmainpoitfoot; ?>]= <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubmainpoitfoot++;
				}
			}
?>
		
		/*สร้างปุ่มของกลุ่มโรคย่อยในกลุ่มโรคหลัก*/
		subdisease<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.className = "backmdisease";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.id = "subdisease<?php echo $resultdisease2["Result_ID"]; ?>";
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.appendChild(subdisease<?php echo $resultdisease2["Result_ID"]; ?>);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "70px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "150px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.fontSize = "15px";		
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML  = document.createElement("div");
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.marginTop = "0px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.innerHTML = "<?php echo trim($resultdisease2["Result_Name"]); ?>";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.cursor = "pointer";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "block";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.textAlign = "center";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.marginLeft = "0px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.width = "140px";	
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out = document.createElement("div");
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.id = "subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.className = "subdiseaseOut";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.width = "150px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.height = "250px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "none";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.overflow = "hidden"	
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On = document.createElement("div");	
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.className = "buttonInSelectTwoOn";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdisease<?php echo $resultdisease2["Result_ID"]; ?>On);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.innerHTML = "<?php echo trim($resultdisease2["Result_Name"]); ?>";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.style.height = "30px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.style.fontSize = "10px";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.addEventListener('mousedown',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>blackDown,false);		
		subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdiselectmodelOut";
		subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>.id = "subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.className = "allselectmodelmerout";
		subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>);	
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.style.top = "-7px";
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>Down,false);
		
		subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?>.style.fontSize = "20px";
		subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "ALL";
		subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelallHTML<?php echo $resultdisease2["Result_ID"]; ?>);		
		/*ตรวจสอบว่าจุดฝังเข็มของกลุ่มโรคย่อยนั้นอยู่ในส่วนใดของโมเดลบ้าง โดยนำมารวมกับกลุ่มโรคหลักแต่ตัดอันซ้ำออกไป*/
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		nameofdisesefind[<?php echo $numquerydisease2; ?>] = "<?php echo trim($resultdisease2["Result_Name"]); ?>";
		
		
		/*สร้างปุ่มของกลุ่มโรคย่อยในกลุ่มโรคหลัก*/
		subdiseasetwo<?php echo $numquerydisease2; ?> = document.createElement("div");
		subdiseasetwo<?php echo $numquerydisease2; ?>.className = "backmdisease";
		subdiseasetwo<?php echo $numquerydisease2; ?>.id = "subdiseasetwo<?php echo $numquerydisease2; ?>";
		selectpoitdesesefindpoitallshowdivout.appendChild(subdiseasetwo<?php echo $numquerydisease2; ?>);
		subdiseasetwo<?php echo $numquerydisease2; ?>.style.height = "70px";
		subdiseasetwo<?php echo $numquerydisease2; ?>.style.width = "150px";
		subdiseasetwo<?php echo $numquerydisease2; ?>.style.fontSize = "15px";
			
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML  = document.createElement("div");
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.marginTop = "0px";
		subdiseasetwo<?php echo $numquerydisease2; ?>.appendChild(subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML);
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.innerHTML = "<?php echo trim($resultdisease2["Result_Name"]); ?>";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.cursor = "pointer";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "block";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.textAlign = "center";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.marginLeft = "0px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.width = "140px";	
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.addEventListener('mousedown',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLDown,false);
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out = document.createElement("div");
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.id = "subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out";
		subdiseasetwo<?php echo $numquerydisease2; ?>.appendChild(subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out);
		<?php $numquerydisease2++; ?>
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.className = "subdiseaseOut";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.width = "150px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.height = "250px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "none";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.overflow = "hidden"	
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On = document.createElement("div");	
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.className = "buttonInSelectTwoOn";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On);
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.innerHTML = "<?php echo trim($resultdisease2["Result_Name"]); ?>";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.style.height = "30px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.style.fontSize = "10px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.addEventListener('mousedown',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>blackDown,false);		
		subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdiselectmodelOut";
		subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>.id = "subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "allselectmodelmerout";
		subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>);	
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.style.top = "-7px";
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>Down,false);
		
		subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.fontSize = "20px";
		subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "ALL";
		subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelallHTMLtwo<?php echo $resultdisease2["Result_ID"]; ?>);		
		/*ตรวจสอบว่าจุดฝังเข็มของกลุ่มโรคย่อยนั้นอยู่ในส่วนใดของโมเดลบ้าง โดยนำมารวมกับกลุ่มโรคหลักแต่ตัดอันซ้ำออกไป*/
<?php 		
			$disease3 = "SELECT * FROM sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numsubsubpoitbody = 0;
			$numsubsubpoithead = 0;
			$numsubsubpoitarm = 0;
			$numsubsubpoitfoot = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){			
				if($resultdisease3["secment"]=='body'){
?>
			subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubsubpoitbody; ?>] = <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubsubpoitbody++;
				}else if($resultdisease3["secment"]=='head'){
?>
			subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubsubpoithead; ?>] = <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubsubpoithead++;
				}else if($resultdisease3["secment"]=='arm'){
?>
			subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubsubpoitarm; ?>]= <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubsubpoitarm++;
				}else if($resultdisease3["secment"]=='foot'){
?>
			subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numsubsubpoitfoot; ?>]= <?php echo $resultdisease3["AcupunctureID"]; ?>;
<?php
					$numsubsubpoitfoot++;
				}
			}	
			$disease3 = "SELECT * FROM sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."' GROUP BY acupuncture_body.secment";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			while($resultdisease3 = mysql_fetch_array($querydisease3)){			
				$igropsecmenttodisese = 0;
				$ckgropsecmenttodisese = true;
				while($igropsecmenttodisese<count($gropsecmenttodisese)){				
					if($resultdisease3["secment"]==$gropsecmenttodisese[$igropsecmenttodisese]){
						$ckgropsecmenttodisese = false;
						break;
					}				
					$igropsecmenttodisese++;
				}
				if($ckgropsecmenttodisese){
					array_push($gropsecmenttodisese,$resultdisease3["secment"]);
				}			
			}
			$igropsecmenttodisese = 0;
			while($igropsecmenttodisese<count($gropsecmenttodisese)){
				if($gropsecmenttodisese[$igropsecmenttodisese]=='body'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนร่างกาย*/
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconbody.png";
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "-5px";
		subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelbodypic<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>Down,false);		
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='head'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนหัว*/
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconhead.png";
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelheadpic<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>Down,false);
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='arm'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนแขน*/
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconarm.png";
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelarmpic<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>Down,false);	
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='foot'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนขา*/
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodel<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconleg.png";
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelfootpic<?php echo $resultdisease2["Result_ID"]; ?>);	
		subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>Down,false);
<?php			
				}
				$igropsecmenttodisese++;
			}
			$igropsecmenttodisese = 0;
			while($igropsecmenttodisese<count($gropsecmenttodisese)){
				if($gropsecmenttodisese[$igropsecmenttodisese]=='body'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนร่างกาย*/
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconbody.png";
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "-5px";
		subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelbodypictwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>Down,false);	
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='head'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนหัว*/
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconhead.png";
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelheadpictwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>Down,false);
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='arm'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนแขน*/
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconarm.png";
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelarmpictwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>Down,false);	
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='foot'){
?>
		/*สร้างตัวเลือก ดูจุดฝังเข็มส่วนขา*/
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "inSelectOneToSelect";
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.style.width = "40px";
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "40px";
		subdiselectmodeltwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("img");
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.src = "images/iconleg.png";
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.width = "30";
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.height = "30";
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.position = "relative";	
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginLeft = "0px";
		subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>.style.marginTop = "5px";
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiselectmodelfootpictwo<?php echo $resultdisease2["Result_ID"]; ?>);	
		subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mousedown',onsubdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>Down,false);	
<?php			
				}
				$igropsecmenttodisese++;
			}
?>
		/*แถบแสดงสถานะว่า ณ ตอนนี้เลือกดูจุดฝังเข็มส่วนใดของโมเดล ณ โรคย่อยนั้นๆ*/
		subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
		subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.className = "statemesseseacmer";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.id = "allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>";
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.className = "allbuttonInSelectTwo";		
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "140px";
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener("mouseover",displayscroll,false);
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener("mouseout",hildscroll,false);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>);
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button= document.createElement("div");
		allsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button);
	
		/*แถบแสดงสถานะว่า ณ ตอนนี้เลือกดูจุดฝังเข็มส่วนใดของโมเดล ณ โรคย่อยนั้นๆ*/
		subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
		subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "statemesseseacmer";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
		allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?> = document.createElement("div");
		allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.id = "allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>";
		allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "allbuttonInSelectTwo";		
		allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "140px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.appendChild(allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>);
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button= document.createElement("div");
		allsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.appendChild(subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button);
		
		/*ปุ่ม รายชื่อจุดฝังเข็มที่โรคย่อยหนึ่งๆใช้ จุดหลัก*/
		 /*สร้างแถบแสดงส่วนของจุดฝังเข็มหลัก*/
            subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
            subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdipoitmain";
            subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>);
            subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มหลัก";
            /*สร้างแถบแสดงส่วนของจุดฝังเข็มหลัก*/
            subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
            subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdipoitmain";
            subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>);
            subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มหลัก";
<?php
      $disease3 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
        $numdisease3++;
      }
      if($numdisease3!=0){
 ?>
 			subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
          subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";  
 <?php
     }else{
 ?>
 			subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";  
          subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";  
 <?php
	 }
			$disease3 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($numdisease3%2==0){
?>	
		referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease3["AcupunctureID"]; ?>;
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease3["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease3["EngName"] ?><br/>(<?php echo $resultdisease3["name"] ?>)";
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuemple";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down,false);
		
		
		
		referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease3["AcupunctureID"]; ?>;
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease3["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease3["EngName"] ?><br/>(<?php echo $resultdisease3["name"] ?>)";
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuemple";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down,false);
<?php
				}else {
?>
		referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease3["AcupunctureID"]; ?>;
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "divMeridian2";		
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease3["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease3["EngName"] ?><br/>(<?php echo $resultdisease3["name"] ?>)";
		
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down,false);
		
		
		referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease3["AcupunctureID"]; ?>;
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "divMeridian2";		
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease3["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease3["EngName"] ?><br/>(<?php echo $resultdisease3["name"] ?>)";
		
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down,false);
		
<?php
				}
				$numdisease3++;
			}
?>
		
		/*ปุ่ม รายชื่อจุดฝังเข็มที่โรคย่อยหนึ่งๆใช้ จุดเสริม*/
		 /*สร้างแถบแสดงส่วนของจุดฝังเข็มเสริม*/
            subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
            subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdipoitmain2";
            subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>);
            subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มเสริม";
            /*ปุ่ม รายชื่อจุดฝังเข็มที่โรคย่อยหนึ่งๆใช้ จุดเสริม*/


            /*สร้างแถบแสดงส่วนของจุดฝังเข็มเสริม*/
            subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>= document.createElement("div");
            subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.className = "subdipoitmain2";
            subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>);
            subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มเสริม";
<?php
      $disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");	
      $numnumpoitde = 0;
			while($resultdisease4 = mysql_fetch_array($querydisease4)){
        $numnumpoitde++;
      }
      if($numnumpoitde!=0){
 ?>
 			subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
           subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block"; 
<?php
      }else{
?>
			subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none"; 
           subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none"; 
<?php
	  }
			$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");			
			while($resultdisease4 = mysql_fetch_array($querydisease4)){
				if($numdisease3%2==0){
?>	
		referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease4["AcupunctureID"]; ?>;	
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuemple";
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease4["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease4["EngName"] ?><br/>(<?php echo $resultdisease4["name"] ?>)";
		
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease4["secment"]; ?>Down,false);
		
		
		
		referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease4["AcupunctureID"]; ?>;	
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuemple";
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease4["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease4["EngName"] ?><br/>(<?php echo $resultdisease4["name"] ?>)";
		
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease4["secment"]; ?>Down,false);
<?php
				}else {
?>
		referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease4["AcupunctureID"]; ?>;
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "divMeridian2";
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease4["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease4["EngName"] ?><br/>(<?php echo $resultdisease4["name"] ?>)";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease4["secment"]; ?>Down,false);
		
		referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]=<?php echo $resultdisease4["AcupunctureID"]; ?>;
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>] = document.createElement("div");
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "divMeridian2";
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].innerHTML = "<?php echo $resultdisease4["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultdisease4["EngName"] ?><br/>(<?php echo $resultdisease4["name"] ?>)";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Button.appendChild(divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>]);
		divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].addEventListener('mousedown',ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease4["secment"]; ?>Down,false);
		
<?php
				}
				$numdisease3++;
			}
			
		}
	}
?>
	}
/*ฟังก์ชันการกำหนดค่าต่างๆ ในตัวเลือกเส้นลมปราณ ในตัวเลือกหลัก 2 อันที่ 2*/
	function creatInsideButtonInSelectTwoOut(){
	/*ส่วนของข้อความ ในตัวเลือกหลัก 2 อันที่ 2 เส้นลมปราณที่ 1*/
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML  = document.createElement("div");
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.appendChild(ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML);
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.innerHTML = "<?php echo trim($resultmeridian["name"]); ?>";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.style.cursor = "pointer";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.style.display = "block";
	/*ส่วนของตัวเลือกระบุส่วนของโมเดลที่เส้นลมปราณผ่าน ในตัวเลือกหลัก 2 อันที่ 2 เส้นลมปราณที่ 1*/
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut = document.createElement("div");
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.className = "ButtonInSelectTwoButtonOut";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.id = "buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>";
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.appendChild(ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut);
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.width = "160px";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.height = "250px";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.display = "none";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.overflow = "hidden"
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.marginTop = "0px";
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On = document.createElement("div");
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On.className = "buttonInSelectTwoOn";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.appendChild(buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On);
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On.innerHTML = "<?php echo trim($resultmeridian["name"]); ?>";
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On.style.fontSize = "15px";
		allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>.id = "allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>";
		allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>.className = "allselectmodelmer";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.appendChild(allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>);
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.className = "allselectmodelmerout";
		allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>);
		allacmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "inSelectOneToSelect";
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.style.width = "40px";
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.style.height = "40px";
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.style.position = "relative";
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.style.top = "-7px";
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.appendChild(allacmer<?php echo $resultmeridian["meridianID"]; ?>);
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mousedown',onallacmer<?php echo $resultmeridian["meridianID"]; ?>Down,false);
		allacmerHTML<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		allacmerHTML<?php echo $resultmeridian["meridianID"]; ?>.style.fontSize = "20px";
		allacmerHTML<?php echo $resultmeridian["meridianID"]; ?>.style.marginTop = "5px";
		allacmerHTML<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "ALL";
		allacmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(allacmerHTML<?php echo $resultmeridian["meridianID"]; ?>);
<?php		
		$meridian3 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' GROUP BY acupuncture_body.secment";
		$querymeridian3 =  mysql_query($meridian3) or die ("Error Query [".$meridian3."]");
		while($resultmeridian3 = mysql_fetch_array($querymeridian3)){
			if($resultmeridian3["secment"]=="body"){
?>		
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "inSelectOneToSelect";
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.style.width = "40px";
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.style.height = "40px";
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.appendChild(bodyacmer<?php echo $resultmeridian["meridianID"]; ?>);
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("img");
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.src = "images/iconbody.png";
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.width = "30";
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.height = "30";
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.position = "relative";	
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginLeft = "-5px";
		bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginTop = "5px";
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(bodyacmerpic<?php echo $resultmeridian["meridianID"]; ?>);
		bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mousedown',onbodyacmer<?php echo $resultmeridian["meridianID"]; ?>down,false);	
<?php			
			}else if($resultmeridian3["secment"]=="head"){
?>		
		headacmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		headacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "inSelectOneToSelect";
		headacmer<?php echo $resultmeridian["meridianID"]; ?>.style.width = "40px";
		headacmer<?php echo $resultmeridian["meridianID"]; ?>.style.height = "40px";
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.appendChild(headacmer<?php echo $resultmeridian["meridianID"]; ?>);
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("img");
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.src = "images/iconhead.png";
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.width = "30";
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.height = "30";
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.position = "relative";	
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginLeft = "0px";
		headacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginTop = "5px";
		headacmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(headacmerpic<?php echo $resultmeridian["meridianID"]; ?>);	
		headacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mousedown',onheadacmer<?php echo $resultmeridian["meridianID"]; ?>down,false);
<?php			
			}else if($resultmeridian3["secment"]=="arm"){
?>		
		armacmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		armacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "inSelectOneToSelect";
		armacmer<?php echo $resultmeridian["meridianID"]; ?>.style.width = "40px";
		armacmer<?php echo $resultmeridian["meridianID"]; ?>.style.height = "40px";
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.appendChild(armacmer<?php echo $resultmeridian["meridianID"]; ?>);
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("img");
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.src = "images/iconarm.png";
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.width = "30";
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.height = "30";
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.position = "relative";	
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginLeft = "0px";
		armacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginTop = "5px";
		armacmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(armacmerpic<?php echo $resultmeridian["meridianID"]; ?>);
		armacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mousedown',onarmacmer<?php echo $resultmeridian["meridianID"]; ?>down,false);	
<?php
			}else if($resultmeridian3["secment"]=="foot"){
?>		
		footacmer<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		footacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "inSelectOneToSelect";
		footacmer<?php echo $resultmeridian["meridianID"]; ?>.style.width = "40px";
		footacmer<?php echo $resultmeridian["meridianID"]; ?>.style.height = "40px";
		allselectmodelmerout<?php echo $resultmeridian["meridianID"]; ?>.appendChild(footacmer<?php echo $resultmeridian["meridianID"]; ?>);
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("img");
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.src = "images/iconleg.png";
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.width = "30";
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.height = "30";
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.position = "relative";	
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginLeft = "0px";
		footacmerpic<?php echo $resultmeridian["meridianID"]; ?>.style.marginTop = "5px";
		footacmer<?php echo $resultmeridian["meridianID"]; ?>.appendChild(footacmerpic<?php echo $resultmeridian["meridianID"]; ?>);	
		footacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mousedown',onfootacmer<?php echo $resultmeridian["meridianID"]; ?>down,false);
<?php
			}
		}
?>		
		statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>= document.createElement("div");
		statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.className = "statemesseseacmer";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.appendChild(statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>);
		statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
		allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?> = document.createElement("div");
		allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.id = "allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>";
		allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.className = "allbuttonInSelectTwo";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.appendChild(allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>);
<?php 	
		$meridian2 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
		$querymeridian2 =  mysql_query($meridian2) or die ("Error Query [".$meridian2."]");
		$nummeridian2 = 0;
		while($resultmeridian2 = mysql_fetch_array($querymeridian2)){
			if($nummeridian2%2==0){
					
?>
		referentMer<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>] = <?php echo $resultmeridian2["AcupunctureID"]; ?>;
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>] = document.createElement("div");
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].innerHTML = "<?php echo $resultmeridian2["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultmeridian2["EngName"] ?><br/>(<?php echo $resultmeridian2["name"] ?>)";
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridian1";
		allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.appendChild(divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>]);
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mousedown',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down,false);	
<?php
			}else{
?>
		referentMer<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>] = <?php echo $resultmeridian2["AcupunctureID"]; ?>;
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>] = document.createElement("div");
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].innerHTML = "<?php echo $resultmeridian2["PassName"]; ?>&nbsp;&nbsp;<?php echo $resultmeridian2["EngName"] ?><br/>(<?php echo $resultmeridian2["name"] ?>)";
		
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridian2";
		allbuttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.appendChild(divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>]);
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mousedown',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down,false);
<?php				
			}
			$nummeridian2++;
		}		
	}
?>
	}
/*สร้างปุ่มควบคุมโมเดล*/
	function creatDivOfControls(){
	/*สร้าง div  บรรจุปุ่มควบคุมโมเดล*/
		control = document.createElement("div");
		control.id = 'divcontrol';
		all.appendChild(control);
	/*สร้าง ปุ่ม zoom - in*/
		zoomin = document.createElement("a");
		zoomin.className = "controlbutton";
		zoominimage = document.createElement("img");
		zoominimage.src = "images/zoom-in.png";
		zoominimage.width = "20";
		zoominimage.height = "20";
		zoomin.appendChild(zoominimage);
		control.appendChild(zoomin);
	/*สร้างปุ่ม zoom-out */
		zoomout = document.createElement("a");
		zoomout.className = "controlbutton";
		zoomoutimage = document.createElement("img");
		zoomoutimage.src = "images/zoom-out.png";
		zoomoutimage.width = "20";
		zoomoutimage.height = "20";
		zoomout.style.marginLeft = "80px";
		zoomout.appendChild(zoomoutimage);
		control.appendChild(zoomout);
	/*สร้างปุ่ม เลื่อนขึ้นบน*/
		up = document.createElement("a");
		up.className = "controlbutton";		
		upimage = document.createElement("img");
		upimage.src = "images/up.png";
		upimage.width = "20";
		upimage.height = "20";
		up.style.marginLeft = "160px";
		up.appendChild(upimage);
		control.appendChild(up);
	/*สร้าง ปุ่ม เลื่อนลงล่าง*/
		down = document.createElement("a");
		down.className = "controlbutton";		
		downimage = document.createElement("img");
		downimage.src = "images/down.png";
		downimage.width = "20";
		downimage.height = "20";
		down.style.marginLeft = "240px";
		down.appendChild(downimage);
		control.appendChild(down);
				
	}
/*ฟังก์การผูก div หรือองค์ประกอบต่างๆกับฟังก์ชันการตรวจจับอีเว้น*/
	function addListener(){
	/*ทำการลงทะเบียนอีเว้นท์เพื่อดักจับเหตุการณ์ของ ตัวแปรการดำเนินกิจกรรมหรือ text canvas*/
		renderer.domElement.addEventListener('mousedown',onMousedown,false);
		renderer.domElement.addEventListener( 'mouseup', onMouseUp, false );
		document.body.addEventListener( 'mousemove', onMousemove, false );
	/*ทำการลงทะเบียนอีเว้นท์เพื่อดักจับเหตุการณ์ของ ปุ่มควบคุม ซูม ย่อ ขึ้น ลง*/
		zoomin.addEventListener('mousedown',onzoomindown,false);
		zoomin.addEventListener( 'mouseup', onzoominup, false );
		zoomout.addEventListener('mousedown',onzoomoutdown,false);
		zoomout.addEventListener( 'mouseup', onzoomoutup, false );
		up.addEventListener('mousedown',onupdown,false);
		up.addEventListener( 'mouseup', onupup, false );
		down.addEventListener('mousedown',ondowndown,false);
		down.addEventListener( 'mouseup', ondownup, false );
		selectOne.addEventListener('mousedown',onselectOneDown,false);
		selectTwo.addEventListener('mousedown',onselectTwoDown,false);
		selectThree.addEventListener('mousedown',onselectThreeDown,false);	
				
	}
</script>