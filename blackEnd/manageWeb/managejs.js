// JavaScript Document
function deletedesese(id){
manage.style.height = "1050px";
	RightDiv.style.height = "850px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/deletebigmaindesese.php?id="+id,true);
		xmlhttp.send();


}
function addmainade1(){
jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=editbordtext]').val()!=""){
					
						addmainadesend1();
					
				}else{
					alert("ใส่ข้อมูลด้วยจร้า");
				}
			
			
		}
    });
}
function addmainadesend1(){
	document.editToppicbord.submit();
}
function addmainade2(){
jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=editbordtext]').val()!=""){
					
						addmainadesend2();
					
				}else{
					alert("ใส่ข้อมูลด้วยจร้า");
				}
			
			
		}
    });
}
function addmainadesend2(){
	document.editToppicbord.submit();
}
function addmainade3(){
jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=editbordtext]').val()!=""){
					
						addmainadesend3($("#selectmainbord2 :selected").val(),$('input:text[name=editbordtext]').val());
					
				}else{
					alert("ใส่ข้อมูลด้วยจร้า");
				}
			
			
		}
    });
}
function addmainadesend3(id,resultname){
	manage.style.height = "1050px";
	RightDiv.style.height = "850px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/adddeviewbutton.php?id="+id+"&resultname="+resultname,true);
		xmlhttp.send();
}
function addmainadesend4(id,resultname){
	manage.style.height = "1050px";
	RightDiv.style.height = "850px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/adddesese3.php?id="+id+"&resultname="+resultname,true);
		xmlhttp.send();
}
function addmainade11(){
jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=namede]').val()!=""&&$('input:text[name=diagde]').val()!=""
				&&$('input:text[name=treatde]').val()!=""&&$('input:text[name=drugde]').val()!=""
				&&$('input:text[name=basedesde]').val()!=""){
					
						addmainadesend11();
					
				}else{
					alert("ใส่ข้อมูลด้วยจร้า");
				}
			
			
		}
    });
}
function addmainadesend11(){
	document.addfrom.submit();
}

function addmainadesend5(id,resultname){
	manage.style.height = "1050px";
	RightDiv.style.height = "850px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/adddesese4.php?id="+id+"&resultname="+resultname,true);
		xmlhttp.send();
}
function adddesese(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/bigmaindesese2.php?id="+id,true);
		xmlhttp.send();
}
function sendtoeditde(){
jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=namede]').val()!=""){
					sendtoeditde2();
				}else{
					alert("ใส่ชื่อโรคด้วยจร้า");
				}
			
			
		}
    });
}
function sendtoeditde2(){
	document.editdatadesese.submit();
}
function sendtoeditpoit(){
jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if(($('input:text[name=pass]').val()!="")&&($('input:text[name=nameth]').val()!="")
				&&($('input:text[name=eng]').val()!="")){
					sendtoeditpoit2();
				}else{
					alert("ใส่ข้อมูลไม่ครบ");
				}
			
			
		}
    });
}
function sendtoeditpoit2(){
	document.editdatadesese.submit();
}
function changemanide(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide.php?id="+id,true);
		xmlhttp.send();
}
function changemanide32(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide32.php?id="+id,true);
		xmlhttp.send();
}
function changemanide32poit(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide32poit.php?id="+id,true);
		xmlhttp.send();
}
function changemanideadd(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanideadd.php?id="+id,true);
		xmlhttp.send();
}
function changemanidepoit(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanidepoit.php?id="+id,true);
		xmlhttp.send();
}
function changemanidepoit21(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitsubchanggoup.php?id="+id,true);
		xmlhttp.send();
}
function changemanidepoit21changgroup(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitsubchanggoup2.php?id="+id,true);
		xmlhttp.send();
}
function changemanide2(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide2.php?id="+id,true);
		xmlhttp.send();
}
function changemanide232(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide232.php?id="+id,true);
		xmlhttp.send();
}
function changemanide2322(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide232poit.php?id="+id,true);
		xmlhttp.send();
}
function changemanide2322sym(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide232sym.php?id="+id,true);
		xmlhttp.send();
}
function changemanide3(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide3.php?id="+id,true);
		xmlhttp.send();
}
function changemanide332(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide332.php?id="+id,true);
		xmlhttp.send();
}
function changemanide3322(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide332poit.php?id="+id,true);
		xmlhttp.send();
}
function changemanide3322sym(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changemanide332sym.php?id="+id,true);
		xmlhttp.send();
}
function changemanide31(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitsubchangmain.php?id="+id,true);
		xmlhttp.send();
}
function changemanide31changmain(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("editbord2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitsubchangmain2.php?id="+id,true);
		xmlhttp.send();
}
function deseseedit(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/bigmaindesese.php?id="+id,true);
		xmlhttp.send();
}
function deseseedit2(id,deid){
	manage.style.height = "1050px";
	RightDiv.style.height = "850px";
	
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/edittoppicmainde4.php?id="+id+"&deid="+deid,true);
		xmlhttp.send();
}
function m1(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
document.getElementById("m1").innerHTML ="-";
subm1.style.display = "block";
document.getElementById("m2").innerHTML ="+";
subm2.style.display = "none";
document.getElementById("m3").innerHTML ="+";
subm3.style.display = "none";
document.getElementById("m4").innerHTML ="+";
subm4.style.display = "none";
document.getElementById("m5").innerHTML ="+";
subm5.style.display = "none";
defaultm1();
$( "#insubm11" ).bind( "click", defaultm1 );
}
function m2(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
document.getElementById("m2").innerHTML ="-";
subm2.style.display = "block";
document.getElementById("m1").innerHTML ="+";
subm1.style.display = "none";
document.getElementById("m3").innerHTML ="+";
subm3.style.display = "none";
document.getElementById("m4").innerHTML ="+";
subm4.style.display = "none";
document.getElementById("m5").innerHTML ="+";
subm5.style.display = "none";
defaultm2();
$( "#insubm21" ).bind( "click", defaultm2 );
$( "#insubm22" ).bind( "click", defaultm22 );
}
function m3(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
document.getElementById("m3").innerHTML ="-";
subm3.style.display = "block";
document.getElementById("m1").innerHTML ="+";
subm1.style.display = "none";
document.getElementById("m2").innerHTML ="+";
subm2.style.display = "none";
document.getElementById("m4").innerHTML ="+";
subm4.style.display = "none";
document.getElementById("m5").innerHTML ="+";
subm5.style.display = "none";
defaultm33();
$( "#insubm31" ).bind( "click", defaultm3 );
$( "#insubm32" ).bind( "click", defaultm32 );
$( "#insubm33" ).bind( "click", defaultm33 );
}
function m4(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
document.getElementById("m4").innerHTML ="-";
subm4.style.display = "block";
document.getElementById("m1").innerHTML ="+";
subm1.style.display = "none";
document.getElementById("m2").innerHTML ="+";
subm2.style.display = "none";
document.getElementById("m3").innerHTML ="+";
subm3.style.display = "none";
document.getElementById("m5").innerHTML ="+";
subm5.style.display = "none";
defaultm4();
$( "#insubm4" ).bind( "click", defaultm4 );
}
function defaultm4(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/editpot.php",true);
		xmlhttp.send();
}
function m5(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
document.getElementById("m5").innerHTML ="-";
subm5.style.display = "block";
document.getElementById("m1").innerHTML ="+";
subm1.style.display = "none";
document.getElementById("m2").innerHTML ="+";
subm2.style.display = "none";
document.getElementById("m3").innerHTML ="+";
subm3.style.display = "none";
document.getElementById("m4").innerHTML ="+";
subm4.style.display = "none";
defaultm5();
$( "#insubm51" ).bind( "click", defaultm5);
$( "#insubm52" ).bind( "click", defaultm52);
$( "#insubm53" ).bind( "click", defaultm53);
}
function defaultm5(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/bockuser.php",true);
		xmlhttp.send();
}
function defaultm52(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/edituser.php",true);
		xmlhttp.send();
}
function defaultm53(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/acceptmodel.php",true);
		xmlhttp.send();
}
function defaultm32(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/deletedesesebutton.php",true);
		xmlhttp.send();
}
function defaultm3(){
manage.style.height = "900px";
RightDiv.style.height = "730px";
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/desesebutton.php",true);
		xmlhttp.send();
}
function defaultm1(){
	manage.style.height = "900px";
	RightDiv.style.height = "730px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ToppivNewsButton.php",true);
		xmlhttp.send();
}
function defaultm2(){
	manage.style.height = "900px";
	RightDiv.style.height = "730px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ToppicBord.php",true);
		xmlhttp.send();
	
}
function defaultm22(){
	manage.style.height = "900px";
	RightDiv.style.height = "730px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/warmandblockbutton.php",true);
		xmlhttp.send();
	
}
function defaultm33(){
	manage.style.height = "900px";
	RightDiv.style.height = "730px";
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/adddesesebutton.php",true);
		xmlhttp.send();
	
}



function warmblock(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/warmandblock.php?id="+id,true);
		xmlhttp.send();
	
}











function callblackToppicNews(id) {
   	if (id == "") {
        document.getElementById("RightDiv").innerHTML = "";
       	return;
    } else { 
      	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
          	xmlhttp = new XMLHttpRequest();
      	} else {
            // code for IE6, IE5
          	xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
       	}
      		xmlhttp.onreadystatechange = function() {
        		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           			document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/manageWeb/ToppivNews.php?id="+id,true);
		xmlhttp.send();
   	}
	$( "#insubm11" ).bind( "click", defaultm1 );
} 
ckchang1 = false;
function chang() {
	var partCut = uploadBtn.value.substring(uploadBtn.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang1 = true;
				 		uploadFile.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang1 = false;
						uploadFile.value = "";
					}
}
ckchang12 = true;
function chang12() {
	var partCut = uploadBtn.value.substring(uploadBtn.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang12 = true;
				 		uploadFile.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang12 = false;
						uploadFile.value = "";
					}
}
function chang122() {
	var partCut = uploadBtn2.value.substring(uploadBtn2.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						
				 		uploadFile2.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
					
						uploadFile2.value = "";
					}
}
function chang123() {
	var partCut = uploadBtn3.value.substring(uploadBtn3.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						
				 		uploadFile3.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
					
						uploadFile3.value = "";
					}
}
function sendtoeditde12(){
jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=name]').val()!=""
				&&$('input:text[name=lastname]').val()!=""
				&&$('input:text[name=nickname]').val()!=""
				&&$('input:text[name=idcard]').val()!=""
				&&$('input:text[name=date]').val()!=""
				&&$('input:text[name=tel]').val()!=""){
					if(ckchang12){
						sendtoeditde122();
					}else{
						alert("ตรวจสอบรูปภาพด้วยจร้า");
					}
					
				}else{
					alert("ใส่ข้อมูลให้ครบด้วยจร้า");
				}
			
			
		}
    });
}
function sendtoeditde122(){
	document.editdatadesese.submit();
}
ckchang2 = true;
function chang2() {
	var partCut = uploadBtn.value.substring(uploadBtn.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang2 = true;
				 		uploadFile.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang2 = false;
						uploadFile.value = "";
					}
}



function sendEditNews(id){
	if (id == "") {
        document.getElementById("editNews").innerHTML = "";
       	return;
    } else { 
      	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
          	xmlhttp = new XMLHttpRequest();
      	} else {
            // code for IE6, IE5
          	xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
       	}
      		xmlhttp.onreadystatechange = function() {
        		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           			document.getElementById("editNews").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/manageWeb/editToppic.php?id="+id,true);
		xmlhttp.send();
   	}
}

function showToppicNews(){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ToppivNewsButton.php",true);
		xmlhttp.send();
		
}
function sendbordckdeletesendck(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("formID").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ckbord3.php?id="+id,true);
		xmlhttp.send();


}
function sendbordckdeletesendck2(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("formID").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ckbord4.php?id="+id,true);
		xmlhttp.send();


}
function ckbord(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("formID").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ckbord.php?id="+id,true);
		xmlhttp.send();


}
var cksendckbordedit = true;
function sendckbordedit(){
			cksendckbordedit = true;
			if($('input:text[name=passbordnewsadd]').val()!=""){
				var x = $('input:text[name=passbordnewsadd]').val();
				var regex=/^[1-9]+$/;
				if (x.match(regex)){
      				ckbord2(x);
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
				}
					
			}else{
				alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
			}
}
function textchange2(){
	cksendckbordedit = false;
}
function ckbord2(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("formID").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/ckbord2.php?id="+id,true);
		xmlhttp.send();

}
var cksendckbord = false;
function sendckbord(){
			cksendckbord = true;
			if($('input:text[name=passbordnewsadd]').val()!=""){
				var x = $('input:text[name=passbordnewsadd]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)){
      				ckbord(x);
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
				}
					
			}else{
				alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
			}
}
var sendbordckdeletevar = false;
function deletettextchangebord(){
	sendbordckdeletevar = false;
}
function sendbordckdelete(){
sendbordckdeletevar = true;
			if($('input:text[name=toppicnewinput]').val()!=""){
				
					var x = $('input:text[name=toppicnewinput]').val();
					var regex=/^[0-9]+$/;
					if (x.match(regex)){
						sendbordckdeletesendck(x);
					
				}else{
					alert("ใส่เฉพาะตัวเลขนร้า");
				}
			}else{
				alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
			}


}
var sendbordckdeletevar2 = false;
function deletettextchangebord2(){
	sendbordckdeletevar2 = false;
}
function sendbordckdelete2(){
sendbordckdeletevar2 = true;
			if($('input:text[name=toppicnewinput]').val()!=""){
				
					var x = $('input:text[name=toppicnewinput]').val();
					var regex=/^[0-9]+$/;
					if (x.match(regex)){
						sendbordckdeletesendck2(x);
					
				}else{
					alert("ใส่เฉพาะตัวเลขนร้า");
				}
			}else{
				alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
			}


}
function senddatapoitadd(){
			if($('input:text[name=editbordtext]').val()!=""){
				
					var x = $('input:text[name=editbordtext]').val();
					var regex=/^[0-9]+$/;
					if (x.match(regex)){
						senddatapoitadd2(x,$("#selectmainbord2 :selected").val());
					
					}else{
						alert("ใส่เฉพาะตัวเลขนร้า");
					}
			}else{
				alert("ใส่จำนวนจุดฝังเข็มด้วยจร้า");
			}
}
function senddatapoitadd222(){
			if($('input:text[name=editbordtext]').val()!=""){
				
					var x = $('input:text[name=editbordtext]').val();
					var regex=/^[0-9]+$/;
					if (x.match(regex)){
						senddatapoitadd22(x,$("#selectmainbord3 :selected").val());
					
					}else{
						alert("ใส่เฉพาะตัวเลขนร้า");
					}
			}else{
				alert("ใส่จำนวนจุดฝังเข็มด้วยจร้า");
			}
}
function senddatapoitadd22(num,mainde){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitdiv2.php?num="+num+"&mainde="+mainde,true);
		xmlhttp.send();
}
function senddatapoitadd222sym(){
			if($('input:text[name=editbordtext]').val()!=""){
				
					var x = $('input:text[name=editbordtext]').val();
					var regex=/^[0-9]+$/;
					if (x.match(regex)){
						senddatapoitadd22sym(x,$("#selectmainbord3 :selected").val());
					
					}else{
						alert("ใส่เฉพาะตัวเลขนร้า");
					}
			}else{
				alert("ใส่จำนวนอาการด้วยจร้า");
			}
}
function senddatapoitadd22sym(num,mainde){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addsymtomdiv.php?num="+num+"&mainde="+mainde,true);
		xmlhttp.send();
}
function senddatapoitadd2(num,mainde){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/addpoitdiv.php?num="+num+"&mainde="+mainde,true);
		xmlhttp.send();
}
function adddpoittomain(){
	jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			adddpoittomain2();
		}
    });
}
function adddpoittomain2(){
	document.addpoitmain.submit();
}
function textchange(){
	cksendckbord = false;
}
function submitlogoutform(){
	document.logoutUser.submit();
}
function dialogDelete(){
	jConfirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			deleteToppic();
		}
    });
}
function dialogDelete2(){
	jConfirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			deleteToppic2();
		}
    });
}
function deleteToppic2(){
document.deleteToppicbord.submit();

}
function deleteToppic(){
	document.deleteToppicNews.submit();
}
function dialogEdit3(){
		jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				
			editToppic3($("#selectmainbord3 :selected").val());
			
		}
    });
}
function editToppic3(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/edittoppicmainde3.php?id="+id,true);
		xmlhttp.send();

}
function dialogEdit2(){
	if($('input:text[name=editbordtext]').val()!=""){
					jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				
			editToppic2();
			
		}
    });
							
						
					}else{
						alert("กรอกข้อมูลให้ครบด้วยจร้า");
					}
}
function editToppic2(){
document.editToppicbord.submit();
}
function dialogdelete32(){

					jConfirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				
			dialogdelete32sub();
			
		}
    });
							
						
					
}
function dialogdelete32sub(){
document.editToppicbord.submit();
}
function dialogEdit(){
	jConfirm('คุณต้องการแก้ไขข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=passbordnewsadd]').val()!=""){
					if(cksendckbordedit){
						if($('input:text[name=toppicnewinput]').val()!=""&&$('input:text[name=toppicnewsdescription]').val()!=""){
							if(ckchang2){
								editToppic();
							}else{
								alert("ยังไม่ได้เลือกไฟล์รูปภาพเลยนร้า");
							}
						}else{
							alert("กรอกข้อมูลให้ครบด้วยจร้า");
						}
					}else{
						alert("ตรวจสอบบอร์ดก่อนจิ");
					}
				}else{
					alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
				}
			
			
		}
    });
}
function editToppic(){
	document.editToppicNews.submit();
}
function dialogAdd2(){

if($('input:text[name=bordname]').val()!=""){
						jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				
				AddToppic2();
			
		}
    });
						
						
					}else{
						alert("กรอกข้อมูลให้ครบด้วยจร้า");
					}
}
function AddToppic2(){

document.AddToppicbrod.submit();
}

function dialogAdd3(){
jConfirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			if($('input:text[name=toppicnewinput]').val()!=""){
				if(sendbordckdeletevar){
						deletebord();
					}else {
						alert("ตรวจสอบข้อมูลก่อนจิ");
					}
				
			}else{
				alert("ใส่ข้อมูลด้วยนร้า");
			}
		}
    });


}
function blockuserfunc(){
jConfirm('คุณต้องการบล็อกผู้ใช้นี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				
				document.blockuser.submit();		
					
			
		}
    });


}
function dialogAdd4(){
jConfirm('คุณต้องการลบข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			if($('input:text[name=toppicnewinput]').val()!=""){
				if(sendbordckdeletevar2){
						deletebord();
					}else {
						alert("ตรวจสอบข้อมูลก่อนจิ");
					}
				
			}else{
				alert("ใส่ข้อมูลด้วยนร้า");
			}
		}
    });


}
function deletebord(){
	document.deletebordvsiti.submit();
}

function dialogAdd(){
	jConfirm('คุณต้องการเพิ่มข้อมูลนี้ใช่หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			
				if($('input:text[name=passbordnewsadd]').val()!=""){
					if(cksendckbord){
						if($('input:text[name=toppicnewinput]').val()!=""&&$('input:text[name=toppicnewsdescription]').val()!=""){
							if(ckchang1){
								AddToppic();
							}else{
								alert("ยังไม่ได้เลือกไฟล์รูปภาพเลยนร้า");
							}
						}else{
							alert("กรอกข้อมูลให้ครบด้วยจร้า");
						}
					}else{
						alert("ตรวจสอบข้อมูลก่อนจิ");
					}	
				}else{
					alert("ใส่ข้อหัวบอร์ดด้วยจร้า");
				}
			
		}
    });
}
function AddToppic(){
	document.AddToppicNews.submit();
}
function showAddBord(){
	addbord.style.display = "block";
	editbord.style.display = "none";
	deletedbord.style.display = "none";
}
function editAddBord(){
	addbord.style.display = "none";
	editbord.style.display = "block";
	deletedbord.style.display = "none";
}
function deletednord(){
	addbord.style.display = "none";
	editbord.style.display = "none";
	deletedbord.style.display = "block";
}
function onselectMianbord(){
	 $('input[name=editbordtext]').val($("#selectmainbord :selected").text());
}
function chngefunclistaccept(){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/accepttextfind.php?id="+$("#changelist :selected").val(),true);
		xmlhttp.send();
	
}
function chngefunclistblockuser(){
	if($("#changelist :selected").val()=='1'){		
		editbordtext.placeholder = "ใส่รหัส";
	}else if($("#changelist :selected").val()=='2'){	
		editbordtext.placeholder = "ใส่ชื่อ";
	}else if($("#changelist :selected").val()=='3'){		
		editbordtext.placeholder = "ใส่นามสกุล";
	}else if($("#changelist :selected").val()=='4'){		
		editbordtext.placeholder = "ใส่เลขบัตร";
	}
}
function chngefunclistblockuser2(){
	if($("#changelist :selected").val()=='1'){
		chngefunclistblockusersend(1,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='2'){
		chngefunclistblockusersend(2,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='3'){
		chngefunclistblockusersend(3,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='4'){
		chngefunclistblockusersend(4,$('input[name=editbordtext]').val());		
	}
}
function chngefunclistblockuser3(){
	if($("#changelist :selected").val()=='1'){
		chngefunclistblockusersend2(1,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='2'){
		chngefunclistblockusersend2(2,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='3'){
		chngefunclistblockusersend2(3,$('input[name=editbordtext]').val());		
	}else if($("#changelist :selected").val()=='4'){
		chngefunclistblockusersend2(4,$('input[name=editbordtext]').val());		
	}
}
function chngefunclistblockusersend2(id,finddata){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changinlistuseredit.php?id="+id+"&finddata="+finddata,true);
		xmlhttp.send();

}
function chngefunclistaccetpmodel(){
	if($("#changelist :selected").val()=='1'){
		chngefunclistaccetpmodel2(1,$('input[name=editbordtext]').val(),$("#acceptchoi :selected").val());		
	}else if($("#changelist :selected").val()=='2'){
		chngefunclistaccetpmodel2(2,$('input[name=editbordtext]').val(),$("#acceptchoi :selected").val());		
	}else if($("#changelist :selected").val()=='3'){
		chngefunclistaccetpmodel2(3,$('input[name=editbordtext]').val(),$("#acceptchoi :selected").val());		
	}else if($("#changelist :selected").val()=='4'){
		chngefunclistaccetpmodel2(4,$('input[name=editbordtext]').val(),$("#acceptchoi :selected").val());		
	}else if($("#changelist :selected").val()=='0'){
		chngefunclistaccetpmodel2(0,$('input[name=editbordtext]').val(),$("#acceptchoi :selected").val());		
	}
}
function chngefunclistaccetpmodel2(id,finddata,acceptchoi){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changinlistuseracceptmodel.php?id="+id+"&finddata="+finddata+"&acceptchoi="+acceptchoi,true);
		xmlhttp.send();

}
function edituserfunc(){
	edituserfunc2($("#userid :selected").val());
}
function edituserfunc2(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/edituserfrom.php?id="+id,true);
		xmlhttp.send();

}
function edituseracceptmodelfunc2(){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/edituseracceptmodel.php?id="+$("#userid :selected").val(),true);
		xmlhttp.send();

}
function chngefunclistblockusersend(id,finddata){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changinlistuser.php?id="+id+"&finddata="+finddata,true);
		xmlhttp.send();

}
function chngefunclist(){
	if($("#changelist :selected").val()=='1'){
		chngefunclist2(1);
	}else if($("#changelist :selected").val()=='2'){
		chngefunclist2(2);
	}else if($("#changelist :selected").val()=='3'){
		chngefunclist2(3);
	}else if($("#changelist :selected").val()=='4'){
		chngefunclist2(4);
	}
}
function chngefunclist3(){
	if($("#changelist :selected").val()=='2'){
		chngefunclist4(2, $('input[name=editbordtext]').val());
	}else if($("#changelist :selected").val()=='3'){
		chngefunclist4(3, $('input[name=editbordtext]').val());
	}else if($("#changelist :selected").val()=='4'){
		chngefunclist4(4,$('input[name=editbordtext]').val());
	}
}
function chngefunclist4(id,findtoedit){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist2").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changinlistsql.php?id="+id+"&findtoedit="+findtoedit,true);
		xmlhttp.send();

}
function chngefunclist2(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changinlist").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/changinlist.php?id="+id,true);
		xmlhttp.send();

}
function edipoittoinput(id){
edipoittoinput2($("#acupuntrue :selected").val());
}
function edipoittoinput2(id){
if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("RightDiv").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/manageWeb/editpoitforinput.php?id="+id,true);
		xmlhttp.send();

}