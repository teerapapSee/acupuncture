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
ckchang2 = false;
function chang2() {
	var partCut = uploadBtn2.value.substring(uploadBtn2.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang2 = true;
				 		uploadFile2.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang2 = false;
						uploadFile2.value = "";
					}
}
ckchang3 = false;
function chang3() {
	var partCut = uploadBtn3.value.substring(uploadBtn3.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang3 = true;
				 		uploadFile3.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang3 = false;
						uploadFile3.value = "";
					}
}










ckchang12 = true;
function chang212() {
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
ckchang22 = true;
function chang22() {
	var partCut = uploadBtn2.value.substring(uploadBtn2.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang22 = true;
				 		uploadFile2.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang22 = false;
						uploadFile2.value = "";
					}
}
ckchang32 = true;
function chang32() {
	var partCut = uploadBtn3.value.substring(uploadBtn3.value.indexOf("\\")+1)+"";
				var filename = partCut.substring(partCut.indexOf("\\")+1)+"";
				var filename2 = filename.substring(filename.lastIndexOf(".")+1);
					if((filename2=='jpg')||(filename2=='png')||(filename2=='gif')){						
						ckchang32 = true;
				 		uploadFile3.value = filename;
					}else {
						alert("ไม่สามารถอัพโหลดไฟล์อื่นนอกจาก นามสกุล .jpg, .png, .gif ได้");
						ckchang32 = false;
						uploadFile3.value = "";
					}
}












function changselected(id){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
        xmlhttp = new XMLHttpRequest();
    } else {
            // code for IE6, IE5
        xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
    }
      	xmlhttp.onreadystatechange = function() {
        	if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           		document.getElementById("changfollowselect").innerHTML = xmlhttp.responseText;
        	}
   		};
   		xmlhttp.open("GET","blackEnd/register/chnagstate.php?id="+id,true);
		xmlhttp.send();
	
}

function changidcarddown(){
	
				var x = $('input:text[name=idcard]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)||x==""){
					if(x.length>12){
						alert("ใส่ข้อมูลเกินจำนวนหลัก");
						idcard.value= "";
						
					}
      				
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
					idcard.value= "";
					
				}
					
			
}
function changteldown(){
	
				var x = $('input:text[name=tel]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)||x==""){
					if(x.length>9){
						alert("ใส่ข้อมูลเกินจำนวนของเบอร์โทร");
						tel.value= "";
						
					}
      				
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
					tel.value= "";
					
				}
					
			
}
function senddata(){
jConfirm('คุณต้องการสมัครด้วยข้อมูลนี้หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			if($('input:text[name=nameuser]').val()!=""
			&&$('input:text[name=lastnameuser]').val()!=""
			&&$('input:text[name=nickname]').val()!=""
			&&$('input:text[name=idcard]').val()!=""
			&&$('input:text[name=dateuser]').val()!=""
			&&$('input:text[name=tel]').val()!=""
			&&document.getElementById("username").value!=""
			&&document.getElementById("password").value!=""
			&&document.getElementById("dateuser").value!=""){
				
				var x = $('input:text[name=idcard]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)){
					if(x.length!=13){
						alert("ใส่เลขบัตรประชาชนไม่ถูกต้อง");
					}else{
						var x2 = $('input:text[name=tel]').val();
						var regex2=/^[0-9]+$/;
						if (x2.match(regex2)){
							if(x2.length!=10){
								alert("ใส่เบอร์โทรไม่ถูกต้อง");
							}else{
								if($("#stateuse :selected").val()==3){
									if(ckchang1){
										document.formsenddata.submit();
									}else{
										alert("ตรวจสอบรูปแสดงตน");
									}
								}else{
									if(ckchang1){
										if(ckchang2&&ckchang3){
											document.formsenddata.submit();
										}else{
											alert("ตรวจสอบรูปบัตรประชาชนและการรับรอง");
										}										
									}else{
										alert("ตรวจสอบรูปแสดงตน");
									}
								}
							}
							
						}else {
							alert("ใส่เฉพาะตัวเลขนร้า");
							idcard.value= "";
							
						}
					}
      				
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
					idcard.value= "";
					
				}
			}else{
				alert("ใส่ข้อมูลให้ครบถ้วน");
			}
			
		}
    });
}



function senddata2(){
jConfirm('คุณต้องการสมัครด้วยข้อมูลนี้หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			if($('input:text[name=nameuser]').val()!=""
			&&$('input:text[name=lastnameuser]').val()!=""
			&&$('input:text[name=nickname]').val()!=""
			&&$('input:text[name=idcard]').val()!=""
			&&$('input:text[name=dateuser]').val()!=""
			&&$('input:text[name=tel]').val()!=""
			&&document.getElementById("username").value!=""
			&&document.getElementById("password").value!=""
			&&document.getElementById("dateuser").value!=""){
				
				var x = $('input:text[name=idcard]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)){
					if(x.length!=13){
						alert("ใส่เลขบัตรประชาชนไม่ถูกต้อง");
					}else{
						var x2 = $('input:text[name=tel]').val();
						var regex2=/^[0-9]+$/;
						if (x2.match(regex2)){
							if(x2.length!=10){
								alert("ใส่เบอร์โทรไม่ถูกต้อง");
							}else{
								
									if(ckchang12){
										document.formsenddata.submit();
									}else{
										alert("ตรวจสอบรูปแสดงตน");
									}
								
							}
							
						}else {
							alert("ใส่เฉพาะตัวเลขนร้า");
							idcard.value= "";
							
						}
					}
      				
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
					idcard.value= "";
					
				}
			}else{
				alert("ใส่ข้อมูลให้ครบถ้วน");
			}
			
		}
    });
}


function senddata3(){
jConfirm('คุณต้องการสมัครด้วยข้อมูลนี้หรือไม่', 'ข้อความแจ้งเตือน', function(r) {
    	if(r){
			if($('input:text[name=nameuser]').val()!=""
			&&$('input:text[name=lastnameuser]').val()!=""
			&&$('input:text[name=nickname]').val()!=""
			&&$('input:text[name=idcard]').val()!=""
			&&$('input:text[name=dateuser]').val()!=""
			&&$('input:text[name=tel]').val()!=""
			&&document.getElementById("username").value!=""
			&&document.getElementById("password").value!=""
			&&document.getElementById("dateuser").value!=""){
				
				var x = $('input:text[name=idcard]').val();
				var regex=/^[0-9]+$/;
				if (x.match(regex)){
					if(x.length!=13){
						alert("ใส่เลขบัตรประชาชนไม่ถูกต้อง");
					}else{
						var x2 = $('input:text[name=tel]').val();
						var regex2=/^[0-9]+$/;
						if (x2.match(regex2)){
							if(x2.length!=10){
								alert("ใส่เบอร์โทรไม่ถูกต้อง");
							}else{
								
									if(ckchang12){
										if(ckchang22&&ckchang32){
											document.formsenddata.submit();
										}else{
											alert("ตรวจสอบรูปบัตรประชาชนและการรับรอง");
										}										
									}else{
										alert("ตรวจสอบรูปแสดงตน");
									}
								
							}
							
						}else {
							alert("ใส่เฉพาะตัวเลขนร้า");
							idcard.value= "";
							
						}
					}
      				
    			}else {
					alert("ใส่เฉพาะตัวเลขนร้า");
					idcard.value= "";
					
				}
			}else{
				alert("ใส่ข้อมูลให้ครบถ้วน");
			}
			
		}
    });
}