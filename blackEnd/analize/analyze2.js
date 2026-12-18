function showmodel(){
		window.top.videoIntro.style.display = "none";
		window.top.question.style.display = "none";
		window.top.showResult.style.display = "none";
		window.top.model.style.display = "block";
	}
	function callblackPoit(poit) {
   		if (poit == "") {
        	window.top.model.innerHTML = "";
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
						if(window.top.model.getElementsByTagName("iframe")===undefined){
							var ifram  = document.createElement("iframe");
							ifram.src = "http://localhost/Lastproject/loadmodel.php?poit=\""+poit+"\"";
							ifram.width = "1000";
							ifram.height = "600";
							window.top.model.appendChild(ifram);
						}else{
							$(window.top.model.getElementsByTagName("iframe")).remove();
							var ifram  = document.createElement("iframe");
							ifram.src = "http://localhost/Lastproject/loadmodel.php?poit=\""+poit+"\"";
							ifram.width = "1000";
							ifram.height = "600";
							window.top.model.appendChild(ifram);
						}          				
        			}
   				};
   			xmlhttp.open("GET","../../loadmodel.php",true);
			xmlhttp.send();
   		}
	} 