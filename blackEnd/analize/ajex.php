<script type="text/javascript">
function callblack(str,choice,chioced,symptomed) {

<?php
if(isset($_SESSION["userID"])){
	if($_SESSION["userID"]!=""){
?>
ShowUser.style.top = "10px";
<?php
	}
}
?>

   	if (str == "") {
        document.getElementById("question").innerHTML = "";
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
           			document.getElementById("question").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/analize/question.php?id="+str+"&choice="+choice+"&choiced="+chioced+"&symptomed="+symptomed,true);
   		xmlhttp.send();
   	}
} 
function callblackResult(Maindesease,deseaese,selected) {
	
<?php
if(isset($_SESSION["userID"])){
	if($_SESSION["userID"]!=""){
?>
ShowUser.style.top = "10px";
<?php
	}
}
?>
   	if (Maindesease == "") {
        document.getElementById("showResult").innerHTML = "";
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
           			document.getElementById("showResult").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/analize/resultDesease.php?Maindesease="+Maindesease+"&deseaese="+deseaese+"&selected="+selected
		,true);
		xmlhttp.send();
   	}
} 
function submitform() {   document.analizefrom.submit(); }
function submitlogoutform(){
			document.logoutUser.submit();
		}
		function showAnalize(){
			<?php
if(isset($_SESSION["userID"])){
	if($_SESSION["userID"]!=""){
?>
ShowUser.style.top = "10px";
<?php
	}
}
?>
			showSuggest.style.display = "none";
			showContentAnlze.style.display = "block";
		}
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
	</script>