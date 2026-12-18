<script type="text/javascript">
// JavaScript Document
function changsubde(idde) {
   	
      	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
          	xmlhttp = new XMLHttpRequest();
      	} else {
            // code for IE6, IE5
          	xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
       	}
      		xmlhttp.onreadystatechange = function() {
        		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           			document.getElementById("subdelern").innerHTML = xmlhttp.responseText;
        		}
   			};
		<?php
		if(isset($_GET["id"])){
		?>
		xmlhttp.open("GET","blackEnd/lerning/changeub.php?idde="+idde+"&id=<?php echo $_GET["id"]; ?>",true);
		<?php	
		}else if(isset($_GET["iddesesforview"])){
		?>
		xmlhttp.open("GET","blackEnd/lerning/changeub.php?idde="+idde+"&id=2",true);
		<?php
		}else{
		?>
		xmlhttp.open("GET","blackEnd/lerning/changeub.php?idde="+idde+"&id=2",true);
		<?php
		}
		?>
   		
		xmlhttp.send();
   	
} 
function showresultde(idselect) {
	showresultde2(idselect,$("#subdeselected :selected").val()) ;
}
function showresultde2(idselect,iddesese) {
   
      	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
          	xmlhttp = new XMLHttpRequest();
      	} else {
            // code for IE6, IE5
          	xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
       	}
      		xmlhttp.onreadystatechange = function() {
        		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           			document.getElementById("showdatadesese").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/lerning/resultdatadeses.php?idselect="+idselect+"&iddesese="+iddesese,true);
		xmlhttp.send();
	
} 
function changelistfinddata(id){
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
   		xmlhttp.open("GET","blackEnd/lerning/lernacupuntruechanglist.php?id="+id,true);
		xmlhttp.send();
}
function finddatainput(id){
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
   		xmlhttp.open("GET","blackEnd/lerning/changinlistsqlacu.php?id="+id+"&findtoedit="+$('input[name=editbordtext]').val(),true);
		xmlhttp.send();
}
function acudata(){
	if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
          	xmlhttp = new XMLHttpRequest();
      	} else {
            // code for IE6, IE5
          	xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
       	}
      		xmlhttp.onreadystatechange = function() {
        		if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
           			document.getElementById("showdatadesese").innerHTML = xmlhttp.responseText;
        		}
   			};
   		xmlhttp.open("GET","blackEnd/lerning/showdataacu.php?id="+$("#acupuntrue :selected").val(),true);
		xmlhttp.send();
}
</script>