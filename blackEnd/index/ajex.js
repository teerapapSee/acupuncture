function callblackToppic(All,brod) {
   	if (All == "") {
        document.getElementById("NewToppicBord").innerHTML = "";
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
           			document.getElementById("NewToppicBord").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/index/toppicbrod.php?All="+All+"&brod="+brod,true);
		xmlhttp.send();
   	}
} 
function callbackSub(main_desease){
	if (main_desease == "") {
        document.getElementById("subDe").innerHTML = "";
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
           			document.getElementById("subDe").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/index/subDeseasw.php?main_desease="+main_desease,true);
		xmlhttp.send();
   	}
}
function callbackContentAdmin(id){
	if (id == "") {
        document.getElementById("divTopicAdmin").innerHTML = "";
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
           			document.getElementById("divTopicAdmin").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/index/contentNewsAdmin.php?user="+id,true);
		xmlhttp.send();
   	}
}