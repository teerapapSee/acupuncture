
	function submitlogoutform(){
		document.logoutUser.submit();
	}
	$(function(){        
	$(".data_item").click(function(){  // เมื่อคลิก checkbox  ใดๆ  
        if($(this).prop("checked")==true){ // ตรวจสอบ property  การ ของ   
            var indexObj=$(this).index(".data_item"); //   
            $(".data_item").not(":eq("+indexObj+")").prop( "checked", false ); // ยกเลิกการคลิก รายการอื่น
			 	if ($("#allBord").prop("checked")==true){
                	unshowtextKeyWord();
					unshowtextByID();
					unshowtextByAuthor();
            	}else if ($("#keyWord").prop("checked")==true){
                	showtextKeyWord();
					unshowtextByID();
					unshowtextByAuthor();
            	}else if ($("#byID").prop("checked")==true){
                	 showtextById();
					 unshowtextKeyWord();
					 unshowtextByAuthor();
            	}else if ($("#byAuthor").prop("checked")==true){
                	showtextByAuthor();
					unshowtextKeyWord();
					unshowtextByID();
            	}
        }  
    });  
	});  
	function showtextKeyWord(){		
		keyWodeText.style.display = "block";
		
	}
	function unshowtextKeyWord(){
		keyWodeText.style.display = "none";
		
	}
	function showtextById(){		
		byIDText.style.display = "block";
		
	}
	function unshowtextByID(){
		byIDText.style.display = "none";
		
	}
	function showtextByAuthor(){		
		byAuthorText.style.display = "block";
		
	}
	function unshowtextByAuthor(){
		byAuthorText.style.display = "none";
		
	}
	function submitloginform(){
		document.login.submit();
	}
	function submitlogoutform(){
		document.logoutUser.submit();
	}
	var stateform = 0;
	function subfindFrom(){
		if(stateform==0){
			$(document.getElementsByTagName("iframe")).remove();
			var ifram  = document.createElement("iframe");
			ifram.id = "iframe_brod";
			ifram.name = "iframe_brod";
			ifram.width = "1010";
			ifram.height = "750";
			ifram. scrolling = "no";
			topicResult.appendChild(ifram);
			stateform = 1;
		}
	}
	
	
	
	
	
	
	
	
	
	
	function sendPage(page,id) {
   	if (page == "") {
        document.getElementById("comment").innerHTML = "";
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
           			document.getElementById("comment").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/brod/comment.php?page="+page+"&id="+id,true);
		xmlhttp.send();
   	}
} 








function changPage(select,id,numPage,font,last) {
   	if (select == "") {
        document.getElementById("page").innerHTML = "";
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
           			document.getElementById("page").innerHTML = xmlhttp.responseText;
					getcurrnet();
        		}
   			};
   		xmlhttp.open("GET","blackEnd/brod/pageNum.php?select="+select+"&id="+id+"&numPage="+numPage+"&font="+font+"&last="+last
		,true);
		xmlhttp.send();
   	}
} 
var currentPage = "a1";
function setcurrnet(current){
	currentPage = current;
}
function getcurrnet(){
	
	Aactive(currentPage);
	
}

function Aactive(current){
	var textA = document.getElementById("pageNum").childNodes;	
	for(var i = 0;i<textA.length;i++){
		if(textA[i]==""){
			textA[i].style.color = "#000000";
		}			
	}
	var curRent = document.getElementById(current);
	curRent.style.color = "yellow";
	
}
function onTop(){
	ShowUser.style.top = "200px";
}
