<script type="text/javascript">
	
	function showdu28(){
	du282.style.display = "block";
	exitdu28.style.display = "block";
	ren12.style.display = "none";
	exitren12.style.display = "none";
	k12.style.display = "none";
	exitk12.style.display = "none";
	}
	function showren1(){
	du282.style.display = "none";
	exitdu28.style.display = "none";
	ren12.style.display = "block";
	exitren12.style.display = "block";
	k12.style.display = "none";
	exitk12.style.display = "none";
	}
	function showk1(){
	ren12.style.display = "none";
	exitren12.style.display = "none";
	du282.style.display = "none";
	exitdu28.style.display = "none";
	k12.style.display = "block";
	exitk12.style.display = "block";
	}
	function notshowextrapoit(){
	du282.style.display = "none";
	exitdu28.style.display = "none";
	ren12.style.display = "none";
	exitren12.style.display = "none";
	k12.style.display = "none";
	exitk12.style.display = "none";
	}
	function leftarmdown(){
		ckleftarm = true;
		
	}
	function leftarmup(){
		ckleftarm = false;
	}
	function rightarmdown(){
		ckrightarm = true;
		
	}
	function rightarmup(){
		ckrightarm = false;
	}
	function onselectpoitdesesealldivdown(){
		for(var i = 0;i<nameofdisesefind.length;i++){
				$('#subdiseasetwo'+i).css('display', 'block');
				$('#subdiseasetwo'+i).css('margin-left', '20px');
		}
	}
	function onselectpoitdesesefinddivdown(){
		selectpoitdesesefinddiv.addEventListener('mouseup',onselectpoitdesesefinddivUp,false);
	}
	function onselectpoitdesesefinddivUp(){
		var selectqfindouttext = $('#selectpoitdesesefindtextq').val();
		for(var i = 0;i<nameofdisesefind.length;i++){
				$('#subdiseasetwo'+i).css('display', 'none');
		}
		for(var i = 0;i<nameofdisesefind.length;i++){
			
			if(nameofdisesefind[i].indexOf(selectqfindouttext.trim())!=-1){
				$('#subdiseasetwo'+i).css('display', 'block');
				$('#subdiseasetwo'+i).css('margin-left', '20px');
			}
		}
		selectpoitdesesefinddiv.removeEventListener('mouseup',onselectpoitdesesefinddivUp,false);
	}
	function onselectpoitdeseseOutbackdown(){
		selectpoitdeseseOutback.addEventListener('mouseup',onselectpoitdeseseOutbackUp,false);
	}
	function onselectpoitdeseseOutbackUp(){
		selectpoitdeseseinnerHTML.style.display = "block";
		selectpoitdeseseOut.style.display = "none";
		selectpoitdesese.style.height="40px";
		selectpoitdeseseOutback.removeEventListener('mouseup',onselectpoitdeseseOutbackUp,false);
	}
	function onselectpoitdeseseinnerHTMLdown(){
		selectpoitdeseseinnerHTML.addEventListener('mouseup',onselectpoitdeseseinnerHTMLUp,false);
	}
	function onselectpoitdeseseinnerHTMLUp(){
		selectpoitdeseseinnerHTML.style.display = "none";
		selectpoitdeseseOut.style.display = "block";
		selectpoitdesese.style.height="auto";
		selectpoitallOut.style.display = "none";
		selectpoitallinnerHTML.style.display = "block";
		selectpoitall.style.height = "40px";
		selectpoitdeseseinnerHTML.removeEventListener('mouseup',onselectpoitdeseseinnerHTMLUp,false);
	}
	function onselectpoitallOutbackdown(){
		selectpoitallOutback.addEventListener('mouseup',onselectpoitallOutbackUp,false);
	}
	function onselectpoitallOutbackUp(){
		selectpoitallOut.style.display = "none";
		selectpoitallinnerHTML.style.display = "block";
		selectpoitall.style.height = "40px";
		selectpoitallOutback.removeEventListener('mouseup',onselectpoitallOutbackUp,false);
	}
	function onselectpoitallinnerHTMLdown(){
		selectpoitallinnerHTML.addEventListener('mouseup',onselectpoitallinnerHTMLUp,false);
	}
	function onselectpoitallinnerHTMLUp(){
		selectpoitallinnerHTML.style.display = "none";
		selectpoitallOut.style.display = "block";
		selectpoitall.style.height="auto";
		selectpoitdeseseinnerHTML.style.display = "block";
		selectpoitdeseseOut.style.display = "none";
		selectpoitdesese.style.height="40px";
		selectpoitallinnerHTML.removeEventListener('mouseup',onselectpoitallinnerHTMLUp,false);
	}
	function onviewALLDown(){
		viewALL.addEventListener('mouseup',onviewALLUp,false);
	}
	function onviewALLUp(){
		divToppicmodelviewHTML.innerHTML = "จุดฝังเข็มทั้งหมด";
		for(var i = 0;i<divacupuncture.length;i++){
			divacupuncture[i].style.display = "block";
			if(i%2==0){
				divacupuncture[i].className = "divMeridian1";
			}else {
				divacupuncture[i].className = "divMeridian2";
			}
		}
		ckallac = true;
		ckbody2 = false;
		ckhand2 = false;
		ckhead2 = false;
		ckleg2 = false;
		viewALL.removeEventListener('mouseup',onviewALLUp);
	}




	<?php
	$acupunsend = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID=acupuncture_body.acupunctureID";
	$queryacupunsend =  mysql_query($acupunsend) or die ("Error Query [".$acupunsend."]");
	$numacupunsend = 0;
	while($resultacupunsend = mysql_fetch_array($queryacupunsend)){
?>
				function onshowdescliptionpoitacmain<?php echo $numacupunsend; ?>Down(){
					showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].addEventListener('mouseup',onshowdescliptionpoitacmain<?php echo $numacupunsend; ?>Up,false);
				}
				function onshowdescliptionpoitacmain<?php echo $numacupunsend; ?>Up(){
					showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].className = "subdekuclick";
					var ipassi = 0;
					
					for(var i = 0;i<mainacsend.length;i++){
						if(mainacsend[i]!=<?php echo $resultacupunsend["AcupunctureID"]; ?>){
							for(var j = 0;j<acidsend.length;j++){
								if(mainacsend[i]==acidsend[j]){
									if(ipassi%2==0){
										showdescliptionpoitacmain[j].className = "divMeridian1";
										
										
										ipassi++;
									}else if(ipassi%2==1){
										showdescliptionpoitacmain[j].className = "divMeridian2";
											
										
										ipassi++	
									}
									
									break;
								}
							}
						}
					}	
					if(subacsendbackup2!=""){
						for(var i = 0;i<subacsend.length;i++){
							for(var j = 0;j<acidsend.length;j++){
								if(subacsend[i]==acidsend[j]){									
									if(ipassi%2==0){
										showdescliptionpoitacsub[j].className = "divMeridian1";
										
										
										ipassi++;
									}else if(ipassi%2==1){
										showdescliptionpoitacsub[j].className = "divMeridian2";
										
										
										ipassi++;	
									}
									
									break;
								}
							}
						}						
					}
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
<?php
		if($resultacupunsend["secment"]=='body'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"body");
<?php
		}else if($resultacupunsend["secment"]=='head'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"head");
<?php
		}else if($resultacupunsend["secment"]=='arm'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"arm");
<?php
		}else if($resultacupunsend["secment"]=='foot'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"foot");
<?php
		}
?>
					showdescliptionpoitacmain[<?php echo $numacupunsend; ?>].removeEventListener('mouseup',onshowdescliptionpoitacmain<?php echo $numacupunsend; ?>Up,false);
				}
				
				
				function onshowdescliptionpoitacsub<?php echo $numacupunsend; ?>Down(){
					showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].addEventListener('mouseup',onshowdescliptionpoitacsub<?php echo $numacupunsend; ?>Up,false);
				}
				function onshowdescliptionpoitacsub<?php echo $numacupunsend; ?>Up(){
					showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].className = "subdekuclick";
					var ipassi = 0;
					if(mainacsendbackup2!=""){
							for(var i = 0;i<mainacsend.length;i++){								
									for(var j = 0;j<acidsend.length;j++){
										if(mainacsend[i]==acidsend[j]){
											if(ipassi%2==0){
												showdescliptionpoitacmain[j].className = "divMeridian1";											
												ipassi++;
											}else if(ipassi%2==1){
												showdescliptionpoitacmain[j].className = "divMeridian2";											
												ipassi++	
											}
											
											break;
										}
									}								
							}	
						
					}
					for(var i = 0;i<subacsend.length;i++){
						if(subacsend[i]!=<?php echo $resultacupunsend["AcupunctureID"]; ?>){
								for(var j = 0;j<acidsend.length;j++){
									if(subacsend[i]==acidsend[j]){									
										if(ipassi%2==0){
											showdescliptionpoitacsub[j].className = "divMeridian1";
											
											
											ipassi++;
										}else if(ipassi%2==1){
											showdescliptionpoitacsub[j].className = "divMeridian2";
											
											
											ipassi++;	
										}
										
										break;
									}
								}
							}
						}	
						
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
					
<?php
		if($resultacupunsend["secment"]=='body'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"body");
<?php
		}else if($resultacupunsend["secment"]=='head'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"head");
<?php
		}else if($resultacupunsend["secment"]=='arm'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"arm");
<?php
		}else if($resultacupunsend["secment"]=='foot'){
?>
					extrazoom(<?php echo ($resultacupunsend["AcupunctureID"]-1); ?>,"foot");
<?php
		}
?>
					showdescliptionpoitacsub[<?php echo $numacupunsend; ?>].removeEventListener('mouseup',onshowdescliptionpoitacsub<?php echo $numacupunsend; ?>Up,false);
				}
				
				
				
<?php
		$numacupunsend++;
	}
?>	
































<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
		function onallacmer<?php echo $resultmeridian["meridianID"]; ?>Down(){
			allacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mouseup',onallacmer<?php echo $resultmeridian["meridianID"]; ?>Up,false);
		}
		function onallacmer<?php echo $resultmeridian["meridianID"]; ?>Up(){
			statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
			for(var i = 0;i<divMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
				divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
				if(i%2==0){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian1";
				}else if(i%2==1){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian2";
				}
			}
			allacmer<?php echo $resultmeridian["meridianID"]; ?>.removeEventListener('mouseup',onallacmer<?php echo $resultmeridian["meridianID"]; ?>Up);
		}
		
<?php
	}
	$disease2 = "SELECT * FROM result_disease WHERE noResult = '0'";
	$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
	while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
		function onsubdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
			
			
			
<?php
      $disease3 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease2["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
        $numdisease3++;
      }
      if($numdisease3!=0){
 ?>
          subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";  
 <?php
     }else{
 ?>
          subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";  
 <?php
	 }
      $disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");	
      $numnumpoitde = 0;
			while($resultdisease4 = mysql_fetch_array($querydisease4)){
        $numnumpoitde++;
      }
      if($numnumpoitde!=0){
 ?>
           subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block"; 
<?php
      }else{
?>
           subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none"; 
<?php
	  }
?>
			for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
				divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
			}
			subdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelall<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
		function onsubdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มทั้งหมด";
			<?php
      $disease3 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease2["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
        $numdisease3++;
      }
      if($numdisease3!=0){
 ?>
          subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";  
 <?php
     }else{
 ?>
          subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";  
 <?php
	 }
      $disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
			$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");	
      $numnumpoitde = 0;
			while($resultdisease4 = mysql_fetch_array($querydisease4)){
        $numnumpoitde++;
      }
      if($numnumpoitde!=0){
 ?>
           subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block"; 
<?php
      }else{
?>
           subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none"; 
<?php
	  }
?>
			for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
				divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
			}
			subdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelalltwo<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
<?php
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$gropsecmenttodisese = array();
		$disease3 = "SELECT * FROM disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."' GROUP BY acupuncture_body.secment";
		$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
		while($resultdisease3 = mysql_fetch_array($querydisease3)){
			array_push($gropsecmenttodisese,$resultdisease3["secment"]);
		}
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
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
		function onsubdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showbody();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนลำตัว";
			var divchange = 0;
			var ckmain = false;
			if(submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelbody<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
		function onsubdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showbody();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนลำตัว";
			var divchange = 0;
			var ckmain = false;
			if(submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitbody<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelbodytwo<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='head'){
?>
		function onsubdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showhead();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			var divchange = 0;
			var ckmain = false;
			if(submainpoithead<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoithead<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนหัว";
			subdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelhead<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
		function onsubdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showhead();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			var divchange = 0;
			var ckmain = false;
			if(submainpoithead<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoithead<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoithead<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนหัว";
			subdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelheadtwo<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='arm'){
?>
		function onsubdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showhand();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนแขน";
			var divchange = 0;
			var ckmain = false;
			if(submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelarm<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
		function onsubdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showhand();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนแขน";
			var divchange = 0;
			var ckmain = false;
			if(submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitarm<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelarmtwo<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
<?php			
				}else if($gropsecmenttodisese[$igropsecmenttodisese]=='foot'){
?>
		function onsubdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>Down(){
			subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.addEventListener('mouseup',onsubdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>Up,false);
		}
		function onsubdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showleg();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			var divchange = 0;
			var ckmain = false;
			if(submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmain<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdisease<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsub<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelToppic<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนขา";
			subdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelfoot<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
		function onsubdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>Up(){
			showleg();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckdeseas<?php echo $resultdisease2["Result_ID"]; ?>){
				for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
				}
			}
			var divchange = 0;
			var ckmain = false;
			if(submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				ckmain = true;
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(submainpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitmaintwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			if(subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>.length>0){
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "block";
				if(ckmain == false){
					for(var i = 0;i<divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
						divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "none";
					}
				}
				var j = 0;
				for(var i = 0;i<referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
					if(subsubpoitfoot<?php echo $resultdisease2["Result_ID"]; ?>[j]==referentdivdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i]){
						if(divchange%2==0){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "subdekuemple";
						}else if(divchange%2==1){
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].style.display = "block";
							divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[i].className = "divMeridian2";
						}
						divchange++;
						j++;
					}					
				}
			}else{
				subdipoitsubtwo<?php echo $resultdisease2["Result_ID"]; ?>.style.display = "none";
			}
			subdiselectmodelToppictwo<?php echo $resultdisease2["Result_ID"]; ?>.innerHTML = "จุดฝังเข็มส่วนขา";
			subdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>.removeEventListener('mouseup',onsubdiselectmodelfoottwo<?php echo $resultdisease2["Result_ID"]; ?>Up);
		}
<?php			
				}
				$igropsecmenttodisese++;
			}
		}
	}
?>







































































































<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
		$meridian2 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
		$querymeridian2 =  mysql_query($meridian2) or die ("Error Query [".$meridian2."]");
		$nummeridian2 = 0;
		while($resultmeridian2 = mysql_fetch_array($querymeridian2)){
			if($resultmeridian2["secment"]=='body'){
?>
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mouseup',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up,false);
	}
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridianclick";
		extrazoom(<?php echo ($resultmeridian2["AcupunctureID"]-1); ?>,"body");		
<?php 
				$meridian5 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
				$querymeridian5 =  mysql_query($meridian5) or die ("Error Query [".$meridian5."]");	
				$nummeridian5 = 0;
				while($resultmeridian5 = mysql_fetch_array($querymeridian5)){
					if($nummeridian2!=$nummeridian5){
						if($nummeridian5%2==0){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian1";
<?php
						}else if($nummeridian5%2==1){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian2";
<?php
						}
					}
					$nummeridian5++;
				}
?>
	}
<?php
			}else if($resultmeridian2["secment"]=='head'){
?>
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mouseup',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up,false);
	}
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridianclick";
		extrazoom(<?php echo ($resultmeridian2["AcupunctureID"]-1); ?>,"head");
<?php 
				$meridian5 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
				$querymeridian5 =  mysql_query($meridian5) or die ("Error Query [".$meridian5."]");	
				$nummeridian5 = 0;
				while($resultmeridian5 = mysql_fetch_array($querymeridian5)){
					if($nummeridian2!=$nummeridian5){
						if($nummeridian5%2==0){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian1";
<?php
						}else if($nummeridian5%2==1){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian2";
<?php
						}
					}
					$nummeridian5++;
				}
?>
	}
<?php
			}else if($resultmeridian2["secment"]=='arm'){
?>
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mouseup',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up,false);
	}
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridianclick";
		extrazoom(<?php echo ($resultmeridian2["AcupunctureID"]-1); ?>,"arm");
<?php 
				$meridian5 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
				$querymeridian5 =  mysql_query($meridian5) or die ("Error Query [".$meridian5."]");	
				$nummeridian5 = 0;
				while($resultmeridian5 = mysql_fetch_array($querymeridian5)){
					if($nummeridian2!=$nummeridian5){
						if($nummeridian5%2==0){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian1";
<?php
						}else if($nummeridian5%2==1){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian2";
<?php
						}
					}
					$nummeridian5++;
				}
?>
	}
<?php
			}else if($resultmeridian2["secment"]=='foot'){
?>
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>down(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].addEventListener('mouseup',ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up,false);
	}
	function ondivMeridian<?php echo $resultmeridian["meridianID"]; ?><?php echo $nummeridian2; ?><?php echo $resultmeridian2["secment"]; ?>Up(){
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian2; ?>].className = "divMeridianclick";
		extrazoom(<?php echo ($resultmeridian2["AcupunctureID"]-1); ?>,"foot");
<?php 
				$meridian5 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
				$querymeridian5 =  mysql_query($meridian5) or die ("Error Query [".$meridian5."]");	
				$nummeridian5 = 0;
				while($resultmeridian5 = mysql_fetch_array($querymeridian5)){
					if($nummeridian2!=$nummeridian5){
						if($nummeridian5%2==0){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian1";
<?php
						}else if($nummeridian5%2==1){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian5; ?>].className = "divMeridian2";
<?php
						}
					}
					$nummeridian5++;
				}
?>
	}
<?php
			}
			$nummeridian2++;
		}	
	}
?>
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
		$meridian3 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' GROUP BY acupuncture_body.secment";
		$querymeridian3 =  mysql_query($meridian3) or die ("Error Query [".$meridian3."]");
		while($resultmeridian3 = mysql_fetch_array($querymeridian3)){
			if($resultmeridian3["secment"]=="body"){
?>		
		function onbodyacmer<?php echo $resultmeridian["meridianID"]; ?>down(){
			bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mouseup',onbodyacmer<?php echo $resultmeridian["meridianID"]; ?>up,false);
		}
		function onbodyacmer<?php echo $resultmeridian["meridianID"]; ?>up(){
			showbody();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
				for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
					poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
				}		
			}
			statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มส่วนลำตัว";
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
				var ckre = false;
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'body'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
											
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					ckre = true;
				}

<?php					
				}
?>
				if(ckre==false){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "none";
				}
			}
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'body'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				$nummeridian6 = 0;
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
					if($nummeridian6%2==0){							
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian1";
				}
<?php
					}else if($nummeridian6%2==1){
?>
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian2";
				}
<?php
					}
					$nummeridian6++;
				}
?>
			}
			bodyacmer<?php echo $resultmeridian["meridianID"]; ?>.removeEventListener('mouseup',onbodyacmer<?php echo $resultmeridian["meridianID"]; ?>up);
		}			
<?php			
			}else if($resultmeridian3["secment"]=="head"){
?>		
		function onheadacmer<?php echo $resultmeridian["meridianID"]; ?>down(){
			headacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mouseup',onheadacmer<?php echo $resultmeridian["meridianID"]; ?>up,false);
		}
		function onheadacmer<?php echo $resultmeridian["meridianID"]; ?>up(){
			showhead();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
				for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
					poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
				}		
			}
			statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มส่วนหัว";
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
				var ckre = false;
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'head'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
											
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					ckre = true;
				}
<?php					
				}
?>
				if(ckre==false){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "none";
				}
			}
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'head'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				$nummeridian6 = 0;
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
					if($nummeridian6%2==0){							
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian1";
				}
<?php
					}else if($nummeridian6%2==1){
?>
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian2";
				}
<?php
					}
					$nummeridian6++;
				}
?>
			}
			headacmer<?php echo $resultmeridian["meridianID"]; ?>.removeEventListener('mouseup',onheadacmer<?php echo $resultmeridian["meridianID"]; ?>up);
		}		
<?php			
			}else if($resultmeridian3["secment"]=="arm"){
?>
		function onarmacmer<?php echo $resultmeridian["meridianID"]; ?>down(){
			armacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mouseup',onarmacmer<?php echo $resultmeridian["meridianID"]; ?>up,false);
		}
		function onarmacmer<?php echo $resultmeridian["meridianID"]; ?>up(){
			showhand();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
				for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
					poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
				}		
			}
			statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มส่วนแขน";
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
				var ckre = false;
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'arm'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
											
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					ckre = true;
				}

<?php					
				}
?>
				if(ckre==false){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "none";
				}
			}
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'arm'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				$nummeridian6 = 0;
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
					if($nummeridian6%2==0){							
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian1";
				}
<?php
					}else if($nummeridian6%2==1){
?>
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian2";
				}
<?php
					}
					$nummeridian6++;
				}
?>
			}
			armacmer<?php echo $resultmeridian["meridianID"]; ?>.removeEventListener('mouseup',onarmacmer<?php echo $resultmeridian["meridianID"]; ?>up);
		}	
<?php
			}else if($resultmeridian3["secment"]=="foot"){
?>
		function onfootacmer<?php echo $resultmeridian["meridianID"]; ?>down(){
			footacmer<?php echo $resultmeridian["meridianID"]; ?>.addEventListener('mouseup',onfootacmer<?php echo $resultmeridian["meridianID"]; ?>up,false);
		}
		function onfootacmer<?php echo $resultmeridian["meridianID"]; ?>up(){
			showleg();
			for(var i = 0;i<poitleft.length;i++){
				poitleft[i].material.color.set(0x000000);											
			}
			if(ckmeridian<?php echo $resultmeridian["meridianID"]; ?>){
				for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
					poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
				}		
			}
			statemesseseacmer<?php echo $resultmeridian["meridianID"]; ?>.innerHTML = "จุดฝังเข็มส่วนเท้า";
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
				var ckre = false;
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'foot'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
											
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					ckre = true;
				}

<?php					
				}
?>
				if(ckre==false){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "none";
				}
			}
			for(var i = 0;i<referentMer<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
<?php
				$meridian4 = "SELECT * FROM  acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = 			acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' AND acupuncture_body.secment = 'foot'";
				$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");
				$nummeridian6 = 0;
				while($resultmeridian4 = mysql_fetch_array($querymeridian4)){	
					if($nummeridian6%2==0){							
?>			
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian1";
				}
<?php
					}else if($nummeridian6%2==1){
?>
				if(referentMer<?php echo $resultmeridian["meridianID"]; ?>[i]==<?php echo $resultmeridian4["AcupunctureID"]; ?>){
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].style.display = "block";
					divMeridian<?php echo $resultmeridian["meridianID"]; ?>[i].className = "divMeridian2";
				}
<?php
					}
					$nummeridian6++;
				}
?>
			}
			footacmer<?php echo $resultmeridian["meridianID"]; ?>.removeEventListener('mouseup',onfootacmer<?php echo $resultmeridian["meridianID"]; ?>up);
		}
<?php
			}
		}
	}
?>
	
	
	
	
<?php 	
	$numquerydisease2 = 0;
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
	function onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>blackDown(){
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.addEventListener('mouseup',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>blackUp,false);
	}
	function onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>blackDown(){
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.addEventListener('mouseup',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>blackUp,false);
	}
	function onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>blackUp(){	
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		diseasback();		
		
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>On.removeEventListener('mouseup',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>blackUp);
	}
	function onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>blackUp(){	
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		diseasback();		
		
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>On.removeEventListener('mouseup',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>blackUp);
	}
<?php
			$disease3 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($resultdisease3["secment"]=="body"){
?>	
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"body");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"body");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}	
<?php				
				}else if($resultdisease3["secment"]=="head"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"head");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"head");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
<?php
				}else if($resultdisease3["secment"]=="arm"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"arm");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"arm");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
<?php
				}else if($resultdisease3["secment"]=="foot"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"foot");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"foot");
<?php
				$disease4 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				$numdisease4 = 0;
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease3!=$numdisease4){
						if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease4++;
				}
				$disease4 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease4 =  mysql_query($disease4) or die ("Error Query [".$disease4."]");
				while($resultdisease4 = mysql_fetch_array($querydisease4)){
					if($numdisease4%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease4%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease4; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease4++;
				}
?>
		}
<?php
				}
				$numdisease3++;
			}
			$disease3 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID  INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE sup_disease_acupuncture.Result_ID =  '".$resultdisease2["Result_ID"]."'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");			
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($resultdisease3["secment"]=="body"){				
?>	
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"body");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}		
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"body");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}	
<?php				
				}else if($resultdisease3["secment"]=="head"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"head");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"head");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
<?php
				}else if($resultdisease3["secment"]=="arm"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"arm");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"arm");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
<?php
				}else if($resultdisease3["secment"]=="foot"){
?>
		function ondivsubdisease<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"foot");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdisease<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
		function ondivsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?><?php echo $numdisease3; ?><?php echo $resultdisease3["secment"]; ?>Down(){
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease3; ?>].className = "subdekuclick";
			extrazoom(<?php echo ($resultdisease3["AcupunctureID"]-1); ?>,"foot");
<?php
				$disease5 = "SELECT * FROM  disease_acupuncture INNER JOIN acupuncture ON disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE disease_acupuncture.Main_ID = '".$resultdisease["Main_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				$numdisease5 = 0;
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
					}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
					}
					
					$numdisease5++;
				}
				$disease5 = "SELECT * FROM  sup_disease_acupuncture INNER JOIN acupuncture ON sup_disease_acupuncture.AcupunctureID = acupuncture.AcupunctureID WHERE sup_disease_acupuncture.Result_ID = '".$resultdisease2["Result_ID"]."'";
				$querydisease5 =  mysql_query($disease5) or die ("Error Query [".$disease5."]");
				while($resultdisease5 = mysql_fetch_array($querydisease5)){
					if($numdisease3!=$numdisease5){
						if($numdisease5%2==0){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "subdekuemple";
<?php				
						}else if($numdisease5%2==1){
?>
			divsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>[<?php echo $numdisease5; ?>].className = "divMeridian2";
<?php
						}
					}
					$numdisease5++;
				}
?>
		}
<?php
				}
				$numdisease3++;
			}
			$numquerydisease2++;
		}	
	}
?>
	function diseasback(){
<?php 	
	$numquerydisease2 = 0;
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>	
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "block";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "none";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "70px";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "block";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "none";
		subdiseasetwo<?php echo $numquerydisease2; ?>.style.height = "70px";
<?php
			$numquerydisease2++;
		}	
	}
?>	
	}
<?php 	
	$acupuncture = "SELECT * FROM acupuncture_body";
	$queryacupuncture =  mysql_query($acupuncture) or die ("Error Query [".$acupuncture."]");
	$nummeridian = 0;
	while($resultacupuncture = mysql_fetch_array($queryacupuncture)){
?>
		function ondivacupuncture<?php echo $nummeridian; ?>down(){
			divacupuncture[<?php echo $nummeridian; ?>].addEventListener('mouseup',ondivacupuncture<?php echo $nummeridian; ?>up,false);
		}
		function ondivacupuncture<?php echo $nummeridian; ?>up(){
<?php
		if($resultacupuncture["secment"]=="body"){
?>		
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"body");
			divacupuncture[<?php echo ($resultacupuncture["acupunctureID"]-1); ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="head"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"head");
			divacupuncture[<?php echo ($resultacupuncture["acupunctureID"]-1); ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="arm"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"arm");
			divacupuncture[<?php echo ($resultacupuncture["acupunctureID"]-1); ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="foot"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"foot");
			divacupuncture[<?php echo ($resultacupuncture["acupunctureID"]-1); ?>].className = "buttonInSelectTwoOnenew";
<?php
		}
?>		
			if(ckallac){
				for(var i = 0;i<divacupuncture.length;i++){
					if(i!=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>){
						if(i%2==0){
							divacupuncture[i].className = "divMeridian1";
						}else if(i%2==1){
							divacupuncture[i].className = "divMeridian2";
						}
						
					}
				}
			}else if(ckhand2){
				for(var i = 0;i<selectpoitarmac.length;i++){
					if(selectpoitarmac[i]!=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>){
						if(i%2==0){
							divacupuncture[selectpoitarmac[i]].className = "divMeridian1";
						}else if(i%2==1){
							divacupuncture[selectpoitarmac[i]].className = "divMeridian2";
						}
						
					}
				}
			}else if(ckleg2){
				for(var i = 0;i<selectpoitfootac.length;i++){
					if(selectpoitfootac[i]!=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>){
						if(i%2==0){
							divacupuncture[selectpoitfootac[i]].className = "divMeridian1";
						}else if(i%2==1){
							divacupuncture[selectpoitfootac[i]].className = "divMeridian2";
						}
						
					}
				}
			}else if(ckhead2){
				for(var i = 0;i<selectpoitheadac.length;i++){
					if(selectpoitheadac[i]!=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>){
						if(i%2==0){
							divacupuncture[selectpoitheadac[i]].className = "divMeridian1";
						}else if(i%2==1){
							divacupuncture[selectpoitheadac[i]].className = "divMeridian2";
						}
						
					}
				}
			}else if(ckbody2){
				for(var i = 0;i<selectpoitbodyac.length;i++){
					if(selectpoitbodyac[i]!=<?php echo ($resultacupuncture["acupunctureID"]-1); ?>){
						if(i%2==0){
							divacupuncture[selectpoitbodyac[i]].className = "divMeridian1";
						}else if(i%2==1){
							divacupuncture[selectpoitbodyac[i]].className = "divMeridian2";
						}
						
					}
				}
			}
			divacupuncture[<?php echo $nummeridian; ?>].removeEventListener('mouseup',ondivacupuncture<?php echo $nummeridian; ?>up);
		}
		
		function onfindpoitallshowdiv<?php echo $nummeridian; ?>down(){
			findpoitallshowdiv[<?php echo $nummeridian; ?>].addEventListener('mouseup',onfindpoitallshowdiv<?php echo $nummeridian; ?>up,false);
		}
		function onfindpoitallshowdiv<?php echo $nummeridian; ?>up(){
			<?php
		if($resultacupuncture["secment"]=="body"){
?>		
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"body");
			findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="head"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"head");
			findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="arm"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"arm");
			findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "buttonInSelectTwoOnenew";
<?php
		}else if($resultacupuncture["secment"]=="foot"){
?>
			extrazoom(<?php echo ($resultacupuncture["acupunctureID"]-1); ?>,"foot");
			findpoitallshowdiv[<?php echo $nummeridian; ?>].className = "buttonInSelectTwoOnenew";
<?php
		}
?>		
			if(ckgroupfindnow == false){
<?php 	
	$acupuncture2 = "SELECT * FROM acupuncture_body";
	$queryacupuncture2 =  mysql_query($acupuncture2) or die ("Error Query [".$acupuncture2."]");
	$nummeridian2 = 0;
	while($resultacupuncture2 = mysql_fetch_array($queryacupuncture2)){
		if($nummeridian!=$nummeridian2){
			if($nummeridian2%2==0){
?>
				findpoitallshowdiv[<?php echo $nummeridian2; ?>].className = "divMeridian1";
<?php	
			}else{
?>
				findpoitallshowdiv[<?php echo $nummeridian2; ?>].className = "divMeridian2";
<?php
			}
		}
		$nummeridian2++;			
	}
?>
			}else{
				for(var i = 0;i<groupfindnow.length;i++){
					if(groupfindnow[i]!=<?php echo $nummeridian; ?>){
						if(i%2==0){
							findpoitallshowdiv[groupfindnow[i]].className = "divMeridian1";
						}else{
							findpoitallshowdiv[groupfindnow[i]].className = "divMeridian2";
						}
					}
				}
				
			}
			findpoitallshowdiv[<?php echo $nummeridian; ?>].removeEventListener('mouseup',onfindpoitallshowdiv<?php echo $nummeridian; ?>up,false);
		}
				
<?php	
		$nummeridian++;			
	}
?>
	function extrazoom(index,secment){	
			
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		if(secment=="body"){
			if(ckbody==false){
				showbody();
			}		
			ckselectpoittoshow = true;	
			if(index==39||index==359||index==41
			||index==43||index==42||index==358||index==44
			||index==218||index==357||index==45||index==217||index==356
			||index==46||index==216||index==355||index==47
			||index==215||index==354||index==48||index==214
			||index==353||index==49||index==213||index==352||index==308||index==50
			||index==212||index==350||index==351||index==274||index==51||index==211
			||index==349||index==52||index==210||index==348||index==91||index==53
			||index==209||index==347||index==307||index==54||index==208||index==346
			||index==55||index==276||index==90||index==56||index==207||index==344
			||index==89||index==57||index==206||index==342||index==343||index==277
			||index==58||index==205||index==341||index==278||index==59||index==204
			||index==340||index==203||index==339||index==88||index==279||index==87
			||index==60||index==202||index==338||index==306||index==305
			||index==304||index==345){
				notshowextrapoit();
				object.rotation.y = 0;
			}else if(index==324||index==134||index==323
			||index==241
			||index==118||index==119||index==120||index==135||index==322
			||index==115||index==165||index==136||index==321
			||index==166||index==137||index==320||index==167
			||index==138||index==168||index==139||index==319||index==169
			||index==140||index==318||index==170||index==141||index==317
			||index==171||index==142||index==316||index==172||index==143
			||index==315||index==173||index==144||index==314||index==174
			||index==145||index==175||index==146||index==313
			||index==176||index==147||index==312||index==148||index==149
			||index==311||index==150||index==151||index==155||index==177
			||index==152||index==156||index==153||index==157||index==280
			||index==178||index==154||index==158||index==310||index==159
			||index==309){		
			notshowextrapoit();
				object.rotation.y = 9.5;
			}else if(index==0||index==1||index==27||index==28||
			(index>=92&&index<=96)||index==121
			||index==219||index==272||index==273){
				notshowextrapoit();
				object.rotation.y = 6.944860190740131;
			}else if(index==25||index==26||index==114
			||index==115||index==116||index==117||index==242
			||index==243||index==270||index==271
			||index==275){
				notshowextrapoit();
				object.rotation.y = 8.528484111934935;
			}else if(index==336){
				showdu28();
			}else if(index==337){
				showren1();
			}
		}else if(secment=="head"){
			if(ckhead==false){
				showhead();
			}
			if((index==360) ||(index==335) ||(index==  334)||(index== 333 ) 
			||(index==332 ) ||(index==127 ) ||(index==126)||(index== 125) 
			||(index==  29 ) ||(index==34 ) ||(index==33)||(index== 30 ) 
			||(index==32 ) ||(index==31) ||(index== 264 ) ||(index==128 ) 
			||(index==263)||(index==250 ) ||(index==251) ||(index== 123) 
			||(index== 35 ) ||(index==38) ||(index== 254 ) ||(index==255 ) 
			||(index==256 ) ||(index==249 ) ||(index==253) ||(index== 37) ||(index== 252 ) 
			||(index==124 ) ||(index==248) ||(index== 257) ||(index== 36 ) ||(index==122)
			||(index==258 ) ||(index==259) ||(index== 260 ) ||(index==261 ) 
			||(index==262 ) ||(index==247  ) ||(index==246) ||(index== 245 ) 
			||(index== 244 )||(index==325 ) ||(index==133 ) ||(index==269 ) ||(index==326 ) ||(index==327)){
				if(ckviewhead==2){
					light1.position.x = 0;
					light1.position.y = 520;
					light1.position.z = 1000;
					light2.position.x = 300;
					light2.position.y = 300;
					light2.position.z = 0;
					light3.position.x = -300;
					light3.position.y = 300;
					light3.position.z = 0;
					light4.position.x = 0;
					light4.position.y = 1500;
					light4.position.z = 600;
					objecthead.rotation.x = 0;
					camera.position.x = 0;
					camera.position.y = 510;
					camera.position.z = 200;
					ckviewhead=1;
				}				
				if((index==360) ||(index==335) ||(index==  334) ||(index== 333 ) 
				||(index==332 ) ||(index==127 ) ||(index==126) ||(index== 125) ||(index==  29 )
				||(index==34 ) ||(index==33) ||(index== 30 ) ||(index==32 ) ||(index==31) 
				||(index== 264 ) ||(index==128 ) ||(index==263)){
					objecthead.rotation.y = 0;
				}else if((index==250 ) ||(index==251) ||(index== 123) ||(index== 35)
				 ||(index==38) ||(index== 254 ) ||(index==255 ) ||(index==256 ) 
				 ||(index==249 ) ||(index==253) ||(index== 37) ||(index== 252 ) 
				 ||(index==124 ) ||(index==248) ||(index== 257 ) ||(index==36 ) ||(index==122) ){
					objecthead.rotation.y = 1.3930745634275021;
				}else if((index==258 ) ||(index==259) ||(index== 260 ) ||(index==261 ) 
				||(index==262 ) ||(index==247  ) ||(index==246) ||(index== 245 ) ||(index== 244 )){
					objecthead.rotation.y = 2.0696884202726125;
				}else if((index==325 ) ||(index==133 ) ||(index==269 ) ||(index==326 ) ||(index==327)){
					objecthead.rotation.y = 3.1604768928387252;
				}
			}else if((index==268)||(index==131 )||( index== 329)||( index==  267)
			||( index==  130 )||( index== 330 )||( index== 266 )||( index== 129  )
			||( index== 331)||( index==  265)||(index==328 )||(index== 132 )){
				if(ckviewhead==1){
					light1.position.x = 0;
					light1.position.y = -200;
					light1.position.z = 800;
					light2.position.x = 300;
					light2.position.y = 150;
					light2.position.z = 300;
					light3.position.x = -300;
					light3.position.y = 150;
					light3.position.z = 300;
					light4.position.x = 0;
					light4.position.y = 600;
					light4.position.z = 800;
					objecthead.rotation.x = 1.3;
					objecthead.rotation.y = 0;
					camera.position.x = 0;
					camera.position.y = 140;
					camera.position.z = 800;
					ckviewhead=2;				
				}
				objecthead.rotation.y = 0;
			}
			ckselectpoittoshow = true;			
		}else if(secment=="arm"){
			if(ckhand==false){
				showhand();
			}
			if((index==2)||( index==3)||( index== 4 )||( index==18)
			||( index== 19)||( index== 20 )||( index==21)||( index== 5 )||( index==6)){
				if(ckarm!=1){
					objecthand.rotation.y = 0;
					objecthand.rotation.x =0;
					camera.position.x = 13;
					camera.position.y = 400;
					camera.position.z = 800;
					light1.position.y = 300;
					light1.position.z = 500;
					light2.position.x = 500;
					light2.position.y = -100;
					light2.position.z = 0;
					light3.position.x = -500;
					light3.position.y = -100;
					light3.position.z = 0;
					light4.position.x = 0;
					light4.position.y = 500;
					light4.position.z = 400;
					ckarm=1;
				}				
			}else if((index==107)||( index== 108 )||( index==109 )||( index==110  )||( index==112)||( index==113)){
				if(ckarm!=2){
					objecthand.rotation.y = 9.5;
					objecthand.rotation.x = 0;
					camera.position.x = -35;
					camera.position.y = 400;
					camera.position.z = 0;
					light1.position.y = 350;
					light1.position.z = 1100;
					light2.position.x = 800;
					light2.position.y = -100;
					light2.position.z = 0;
					light3.position.x = -800;
					light3.position.y = -100;
					light3.position.z = 0;
					light4.position.x = -20;
					light4.position.y = 800;
					light4.position.z = -50;
					ckarm=2;
				}		
			}else if((index==7 )||( index== 8)||( index==  9 )||( index== 100)
			||( index==  101 )||( index== 102)||( index==  103)||( index==  104 )
			||( index== 222 )||( index== 223)||( index==  224 )||( index== 225 )
			||( index== 226 )||( index== 227 )||(index==97)||( index==  98)
			||( index==  99)||( index==  220 )||( index== 221)){
				if(ckarm!=3){
					objecthand.rotation.y = 0;
					objecthand.rotation.x = 5;
					camera.position.x = 20;
					camera.position.y = 500;
					camera.position.z = 100;
					light1.position.y = 350;
					light1.position.z = 1100;
					light2.position.x = 800;
					light2.position.y = -100;
					light2.position.z = 0;
					light3.position.x = -800;
					light3.position.y = -100;
					light3.position.z = 0;
					light4.position.x = -20;
					light4.position.y = 800;
					light4.position.z = -50;
					ckarm=3;
				}		
				
			}else if((index==10)||( index==   11)||( index==   12 )||( index==  13)
			||( index==   14)||( index==   15 )||( index==  16 )||( index==  17 )
			||( index==  105 )||( index==  106)||( index==   111)||( index==   228 )
			||( index==  229)||( index==   230 )||( index==  231 )||( index==  232)
			||( index==   233)||( index==   234 )||( index==  235)||( index==   236)
			||(index==22)||( index==    23 )||( index==   24)||( index==    237)
			||( index==    238 )||( index==   239 )||( index==   240)){
				if(ckarm!=4){
					objecthand.rotation.y = 0;
					objecthand.rotation.x = -4.7;
					camera.position.x = -5;
					camera.position.y = -360;
					camera.position.z = 800;
					light1.position.x = 10;
					light1.position.y = -320;
					light1.position.z = 1200;
					light2.position.x = 150;
					light2.position.y = -480;
					light2.position.z = 400;	
					light3.position.x = -150;
					light3.position.y = -480;
					light3.position.z = 400;
					light4.position.x = 0;
					light4.position.y = 420;
					light4.position.z = 400;
					ckarm=4;
				}	
			}
			ckselectpoittoshow = true;
		}else if(secment=="foot"){
			if(ckleg==false){
				showleg();
			}
			if((index==61) ||(index== 62)||(index== 63 ) ||(index== 64)
			||(index==71 ) ||(index== 72 ) ||(index== 73) ||(index==  74 ) 
			||(index== 75) ||(index==  76)||(index==85)||(index==86)
			||(index==295) ||(index==  296) ||(index==  297 ) ||(index== 298)
			){notshowextrapoit();
				if(ckviewleg!=1){
					ckviewleg=1;
					objectleg.rotation.y = 0;
					camera.position.x = 30;
					camera.position.y = 180;
					camera.position.z = 600;
				}
					
			}else if((index==65) ||(index==   66)||(index==67) 
			||(index==    68)||(index==   69) ||(index==   70)
			||(index==   182)||(index==   183) ||(index==   184)
			||(index==   185 )||(index== 186 )||(index==   187) 
			||(index==   188 )||(index==   189)||(index==    190)
			||(index==    191)||(index==   281)||(index==     282)
			||(index==283)||(index==      284)||(index==285)
			||(index== 286 )||(index== 287 )||(index== 288 )
			||(index== 289)||(index==290)||(index==  291 )
			||(index== 292 )||(index== 293 )||(index== 294)
			){notshowextrapoit();
				if(ckviewleg!=4){
					ckviewleg=4;
					objectleg.rotation.y = (3*Math.PI)/2;
					camera.position.x = 0;
					camera.position.y = 180;
					camera.position.z = 600;
				}
				
									
			}else if((index==77)||(index==  78)||(index==  79)
			||(index==  80 )||(index== 81 )||(index== 82 )
			||(index== 83)||(index==84)||(index==193)
			||(index==   194 )||(index==  195 )||(index==  196)
			||(index==   197 )||(index==  198 )||(index==  199 )
			||(index==  200)||(index==  299 )||(index==  300)
			||(index==  301 )||(index==  302)||(index==  303)
			){notshowextrapoit();
				if(ckviewleg!=2){
					ckviewleg=2;
					objectleg.rotation.y = Math.PI/2;
					camera.position.x = 0;
					camera.position.y = 180;
					camera.position.z = 600;	
				}
								
			}else if((index==160)||(index==   161)||(index==  162)
			||(index==   163)||(index==   164)||(index==   179)
			||(index==   180 )||(index==   181)||(index==   201)
			){notshowextrapoit();
				if(ckviewleg!=3){
					ckviewleg=3;
					objectleg.rotation.y = Math.PI;
					camera.position.x = -40;
					camera.position.y = 180;
					camera.position.z = 600;
				}
								
			}else  if(index==192){
				showk1();
			}
			ckselectpoittoshow = true;			
		}
		poitleft[index].material.color.set(0xff0000);
		indextoshow=index;
	}
/*ทำงานเมื่อ กดปุ่มมุมมองโมเดล*/
	function onselectOneDown(){
		selectOne.addEventListener('mouseup',onselectOneUp,false);
	}
	function onselectOneUp(){		
		selectOne.style.display = "none";
		selectTwo.style.display = "block";
		selectThree.style.display = "block";
 		inSelectOne.style.display = "block";
		inSelectTwo.style.display = "none";
		inSelectThree.style.display = "none";
		selectTwo.style.marginTop = "425px";
		selectThree.style.marginTop = "470px";
		selectdiv.style.height = "570px";
		
	/*ถ้าหากมีการส่งค่าฝังเข็มมาให้ทำการปรับตำแหน่ง div แสดงชื่อจุดด้วย*/
	/*ทำการลงทะเบียนอีเว้นท์เพื่อดักจับเหตุการณ์ของ ปุ่มการเลือกดูมุมมองของโมเดล*/
		ckselectmeridian=false;
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		if(urltop.indexOf("poit=")!=-1){
			viewALL.addEventListener('mousedown',onviewALLDown,false);
			inSelectOneToSelectBlack.addEventListener('mousedown',oninSelectOneToBlackDown,false);
			inSelectOneToSelectBody.addEventListener('mousedown',onselectpoitbody,false);
			inSelectOneToSelectHead.addEventListener('mousedown',onselectpoithead,false);
			inSelectOneToSelectArm.addEventListener('mousedown',onselectpoitarm,false);
			inSelectOneToSelectLeg.addEventListener('mousedown',onselectpoitfoot,false);
			showdescliptionpoit.style.display = "none";
			statesendpoiturl=false;
		}
		
		selectOne.removeEventListener('mouseup',onselectOneUp);
	}	
/*ทำงานเมื่อ กดปุ๋มมุมมองเส้นลมปราณ*/
	function onselectTwoDown(){
		selectTwo.addEventListener('mouseup',onselectTwoUp,false);
	}
	function onselectTwoUp(){		 
		selectOne.style.display = "block";
		selectTwo.style.display = "none";
		selectThree.style.display = "block";
 		inSelectOne.style.display = "none";
		inSelectTwo.style.display = "block";
		inSelectThree.style.display = "none";
		selectThree.style.marginTop = "470px";
		selectdiv.style.height = "570px";		
	/*ถ้าหากมีการส่งค่าฝังเข็มมาให้ทำการปรับตำแหน่ง div แสดงชื่อจุดด้วย*/
	/*ทำการลงทะเบียนอีเว้นท์เพื่อดักจับเหตุการณ์ของ ปุ่มการเลือกดูมุมมองของโมเดล*/
		buttonInSelectTwoBlack.addEventListener('mousedown',oninSelectOneToBlackDown,false);
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.addEventListener('mousedown',onButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTMLDown,false);
<?php
	}
?>
		
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		if(urltop.indexOf("poit=")!=-1){
			statesendpoiturl=false;
			showdescliptionpoit.style.display = "none";
		}
		selectTwo.removeEventListener('mouseup',onselectTwoUp,false);
	}
/*ทำงานเมื่อ กดปุ๋มมุมมองโรค*/
	function onselectThreeDown(){
		selectThree.addEventListener('mouseup',onselectThreeUp,false);
	}
	function onselectThreeUp(){		 
		selectOne.style.display = "block";
		selectTwo.style.display = "block";
		selectThree.style.display = "none";
 		inSelectOne.style.display = "none";
		inSelectTwo.style.display = "none";
		inSelectThree.style.display = "block";
		selectdiv.style.height = "720px";
		selectTwo.style.marginTop="55px";
		ckselectmeridian=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		
		if(urltop.indexOf("poit=")!=-1){
			statesendpoiturl=false;
			showdescliptionpoit.style.display = "none";
		}
	/*ถ้าหากมีการส่งค่าฝังเข็มมาให้ทำการปรับตำแหน่ง div แสดงชื่อจุดด้วย*/
		backdisease.addEventListener('mousedown',oninSelectOneToBlackDown,false);
		selectThree.removeEventListener('mouseup',onselectThreeUp,false);
	}
	function onhiddinselectdivdown(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		showdatapoit.style.display = 'none';
		selectdiv.style.display = "block";
		hiddinselectdiv.style.display = "none";
		hiddinselectpoitdiv.style.display = "block";
		selectpoitdiv.style.display = "none";
		hiddinselectpoitdiv.style.top = "720px";
		hiddinselectdiv.removeEventListener('mousedown',onhiddinselectdivdown);
		hiddinselectpoitdiv.addEventListener('mousedown',onhiddinselectpoitdivdown,false);
	}
	function onhiddinselectpoitdivdown(){
		selectdiv.style.display = "none";
		hiddinselectdiv.style.display = "block";
		hiddinselectdiv.style.marginLeft = "20px";
		hiddinselectpoitdiv.style.display = "none";
		selectpoitdiv.style.display = "block";
		ckselectmeridian=false;
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		if(urltop.indexOf("poit=")!=-1){ 
			statesendpoiturl=false;
			showdescliptionpoit.style.display = "none"; 
		}
		hiddinselectdiv.style.top = "720px";
		hiddinselectpoitdiv.removeEventListener('mousedown',onhiddinselectpoitdivdown);
		hiddinselectdiv.addEventListener('mousedown',onhiddinselectdivdown,false);		
	}
	function onselectdivbackdown(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		showdatapoit.style.display = 'none';
		selectdiv.style.display = "none";
		selectpoitdiv.style.display = "none";
		hiddinselectdiv.style.display = "block";
		hiddinselectpoitdiv.style.display = "block";
		hiddinselectdiv.style.marginLeft = "20px";
		hiddinselectdiv.style.top = "710px";
		hiddinselectpoitdiv.style.display = "block";
		hiddinselectpoitdiv.style.marginLeft = "20px";
		hiddinselectpoitdiv.style.top = "760px";
		hiddinselectpoitdiv.addEventListener('mousedown',onhiddinselectpoitdivdown,false);
		hiddinselectdiv.addEventListener('mousedown',onhiddinselectdivdown,false);	
		if(urltop.indexOf("poit=")!=-1){
			statesendpoiturl=false;
			showdescliptionpoit.style.display = "none";
		}
	}
/*ทำงานกดปุ่มย้อนกลับ*/	
	function oninSelectOneToBlackDown(){
		inSelectOneToSelectBlack.addEventListener('mouseup',oninSelectOneToBlackUp,false);
		buttonInSelectTwoBlack.addEventListener('mouseup',oninSelectOneToBlackUp,false);
		backdisease.addEventListener('mousedown',oninSelectOneToBlackUp,false);
	}
/*ทำงานเมื่อปล่อยเมาส์เมื่อกดปุ่มย้อนกลับ*/
	function oninSelectOneToBlackUp(){
		selectOne.style.display = "block";
		selectTwo.style.display = "block";
		selectThree.style.display = "block";
		inSelectOne.style.display = "none";
		inSelectTwo.style.display = "none";
		inSelectThree.style.display = "none";
		selectTwo.style.marginTop = "55px";
		selectThree.style.marginTop = "100px";
		selectdiv.style.height = "200px";
		ckselectmeridian=false;
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
			
		
		inSelectOneToSelectBlack.removeEventListener('mouseup',oninSelectOneToBlackUp);
		buttonInSelectTwoBlack.removeEventListener('mouseup',oninSelectOneToBlackUp);
	}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){		
?>
/*เมื่อกดปุ๋มตัวเลือกที่ 1 ของมุมมองเส้นลมปราณ*/
	function onButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTMLDown(){
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.addEventListener('mouseup',onButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTMLUp,false);		
	}
	function onButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTMLUp(){
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.style.height = "240px";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.style.display = "none";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.display = "block";		
		
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On.addEventListener('mousedown',oninButtonInSelectTwoBlackDown,false);
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.removeEventListener('mouseup',onButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTMLUp);	
		ckmeridian<?php echo $resultmeridian["meridianID"]; ?> = true;
		ckselectmeridian = true;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		for(var i = 0;i<acMeridian<?php echo $resultmeridian["meridianID"]; ?>.length;i++){
			poitleft[acMeridian<?php echo $resultmeridian["meridianID"]; ?>[i]].material.color.set(0xff0000);
		}	
<?php 	
		$meridian2 = "SELECT * FROM meridian ORDER BY meridianID";
		$querymeridian2 =  mysql_query($meridian2) or die ("Error Query [".$meridian2."]");
		while($resultmeridian2 = mysql_fetch_array($querymeridian2)){
			if($resultmeridian["meridianID"]!=$resultmeridian2["meridianID"]){
?>		
		ckmeridian<?php echo $resultmeridian2["meridianID"]; ?> = false;
		buttonInSelectTwo<?php echo $resultmeridian2["meridianID"]; ?>.style.height = "50px";
		ButtonInSelectTwo<?php echo $resultmeridian2["meridianID"]; ?>InnerHTML.style.display = "block";
		ButtonInSelectTwo<?php echo $resultmeridian2["meridianID"]; ?>ButtonOut.style.display = "none";	
<?php
			}
			
		}
?>		
	}
<?php		
	}
?>
/*เมื่อกดปุ๋มย้อนกลับภายในตัวเลือกที่ 1 ของมุมมองเส้นลมปราณ*/
	function oninButtonInSelectTwoBlackDown(){	
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>On.addEventListener('mouseup',oninButtonInSelectTwoBlackUp,false);
<?php
	}
?>		
	}
	function oninButtonInSelectTwoBlackUp(){
		ckselectmeridian=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>		
		buttonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>.style.height = "50px";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>InnerHTML.style.display = "block";
		ButtonInSelectTwo<?php echo $resultmeridian["meridianID"]; ?>ButtonOut.style.display = "none";	
<?php
		$meridian4 = "SELECT * FROM acupuncture INNER JOIN acupuncture_body ON acupuncture.AcupunctureID = acupuncture_body.acupunctureID WHERE acupuncture.meridianID = '".$resultmeridian["meridianID"]."' ORDER BY acupuncture.AcupunctureID";
		$querymeridian4 =  mysql_query($meridian4) or die ("Error Query [".$meridian4."]");	
		$nummeridian4 = 0;
		while($resultmeridian4 = mysql_fetch_array($querymeridian4)){
			if($nummeridian4%2==0){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian4; ?>].className = "divMeridian1";
<?php
			}else if($nummeridian4%2==1){
?>
		divMeridian<?php echo $resultmeridian["meridianID"]; ?>[<?php echo $nummeridian4; ?>].className = "divMeridian2";
<?php
			}

			$nummeridian4++;
		}	
	}
?>			
	}
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
?>
	function onmaindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>Down(){
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.addEventListener('mouseup',onmaindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>Up,false);	
	}
	function onmaindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>Up(){
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.style.height = "350px";
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.style.display = "none";
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.display = "block";		
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.addEventListener('mousedown',onmaindiseasebackDown,false);
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.removeEventListener('mouseup',onmaindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>Up);	
		
<?php 	
		$disease2 = "SELECT * FROM main_disease";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
			if($resultdisease["Main_ID"]!=$resultdisease2["Main_ID"]){
?>	
		maindisease<?php echo $resultdisease2["Main_ID"]; ?>.style.height = "50px";
		maindiseaseinnerHTML<?php echo $resultdisease2["Main_ID"]; ?>.style.display = "block";
		maindiseaseOut<?php echo $resultdisease2["Main_ID"]; ?>.style.display = "none";	
<?php
			}
		}
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.addEventListener('mousedown',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLDown,false);			
<?php
		}
?>
	}
<?php
	}
	$numquerydisease2=0;
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
	function onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLDown(){
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.addEventListener('mouseup',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp,false);	
	}
	function onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLDown(){
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.addEventListener('mouseup',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp,false);	
	}
	function onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp(){
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "none";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "block";
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>.style.height = "250px";
		ckdeseas<?php echo $resultdisease2["Result_ID"]; ?> = true;
		ckselectdeseas=true;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
			poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
		}
		
<?php
			$disease3 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 1;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($resultdisease2["Result_ID"]!=$resultdisease3["Result_ID"]){
?>
		subdisease<?php echo $resultdisease3["Result_ID"]; ?>innerHTML.style.display = "block";
		subdisease<?php echo $resultdisease3["Result_ID"]; ?>Out.style.display = "none";
		subdisease<?php echo $resultdisease3["Result_ID"]; ?>.style.height = "70px";
		ckdeseas<?php echo $resultdisease3["Result_ID"]; ?> = false;
<?php
				}
			}
?>
		
		subdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.removeEventListener('mouseup',onsubdisease<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp);	
	}
	function onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp(){
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.style.display = "none";
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>Out.style.display = "block";
		subdiseasetwo<?php echo $numquerydisease2; ?>.style.height = "250px";
		
		ckdeseas<?php echo $resultdisease2["Result_ID"]; ?> = true;
		ckselectdeseas=true;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		for(var i = 0;i<sumdeac<?php echo $resultdisease2["Result_ID"]; ?>.length;i++){
			poitleft[sumdeac<?php echo $resultdisease2["Result_ID"]; ?>[i]].material.color.set(0xff0000);
		}
		
<?php
			$disease3 = "SELECT * FROM result_disease WHERE noResult = '0'";
			$querydisease3 =  mysql_query($disease3) or die ("Error Query [".$disease3."]");
			$numdisease3 = 1;
			$numquerydisease3 = 0;
			while($resultdisease3 = mysql_fetch_array($querydisease3)){
				if($resultdisease2["Result_ID"]!=$resultdisease3["Result_ID"]){
?>
		subdiseasetwo<?php echo $resultdisease3["Result_ID"]; ?>innerHTML.style.display = "block";
		subdiseasetwo<?php echo $resultdisease3["Result_ID"]; ?>Out.style.display = "none";
		ckdeseas<?php echo $resultdisease3["Result_ID"]; ?> = false;
		
<?php
				}
				if($numquerydisease2!=$numquerydisease3){
?>
		subdiseasetwo<?php echo $numquerydisease3; ?>.style.height = "70px";
<?php
				}
				$numquerydisease3++;
			}
?>
		
		subdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTML.removeEventListener('mouseup',onsubdiseasetwo<?php echo $resultdisease2["Result_ID"]; ?>innerHTMLUp);	
	}
<?php 
			$numquerydisease2++;
		}
	}
?>
	function onmaindiseasebackDown(){	
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
?>
		maindiseaseback<?php echo $resultdisease["Main_ID"]; ?>.addEventListener('mouseup',onmaindiseasebackUp,false);
<?php
	}
?>			
	}
	function onmaindiseasebackUp(){
		ckselectdeseas=false;
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
?>		
		maindisease<?php echo $resultdisease["Main_ID"]; ?>.style.height = "50px";
		maindiseaseinnerHTML<?php echo $resultdisease["Main_ID"]; ?>.style.display = "block";
		maindiseaseOut<?php echo $resultdisease["Main_ID"]; ?>.style.display = "none";
		
<?php
	}
?>
			
	}
	
	function onselectpoitallalldivdown(){
		ckgroupfindnow = false;
		for(var i =0;i<findpoitallshowdiv.length;i++){
			if(i%2==0){
				findpoitallshowdiv[i].style.display = "block";
				findpoitallshowdiv[i].className = "divMeridian1";
			}else{
				findpoitallshowdiv[i].style.display = "block";
				findpoitallshowdiv[i].className = "divMeridian2";
			}
		
		}
	}
	function onselectpoitallfinddivdown(){
		ckgroupfindnow = true;
		var selectqfindouttext = $('#selectqfindout').find(":selected").text();
		if(selectqfindouttext=="รหัสจุดฝังเข็ม"){
			var groupfindnow2 = Array();
			var strbackup = $("#findtextq").val();			
			for(var i =0;i<findpoitallshowdiv.length;i++){
				findpoitallshowdiv[i].style.display = "none";
			}
			var ipassshow = 0;
			for(var i = 0;i<acpasssend.length;i++){
				if(acpasssend[i].indexOf(strbackup.trim())!=-1||acpasssmallsend[i].indexOf(strbackup.trim())!=-1){
					if(ipassshow%2==0){
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian1";
					}else{
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian2";
						
					}
					groupfindnow2[ipassshow] = i;
					ipassshow++;
				}
			}
			groupfindnow = groupfindnow2;
		}else if(selectqfindouttext=="ชื่อภาษาไทย"){
			var groupfindnow2 = Array();
			var strbackup = $("#findtextq").val();			
			for(var i =0;i<findpoitallshowdiv.length;i++){
				findpoitallshowdiv[i].style.display = "none";
			}
			var ipassshow = 0;
			for(var i = 0;i<acnamesend.length;i++){
				if(acnamesend[i].indexOf(strbackup.trim())!=-1){
					if(ipassshow%2==0){
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian1";
					}else{
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian2";
						
					}
					groupfindnow2[ipassshow] = i;
					ipassshow++;
				}
			}
			groupfindnow = groupfindnow2;
		}else if(selectqfindouttext=="พินอิน"){
			var groupfindnow2 = Array();
			var strbackup = $("#findtextq").val();			
			for(var i =0;i<findpoitallshowdiv.length;i++){
				findpoitallshowdiv[i].style.display = "none";
			}
			var ipassshow = 0;
			for(var i = 0;i<acnameengsend.length;i++){
				if(acnameengsend[i].indexOf(strbackup.trim())!=-1||acnameengsmallsend[i].indexOf(strbackup.trim())!=-1){
					if(ipassshow%2==0){
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian1";
					}else{
						findpoitallshowdiv[i].style.display = "block";
						findpoitallshowdiv[i].className = "divMeridian2";
						
					}
					groupfindnow2[ipassshow] = i;
					ipassshow++;
				}
			}
			groupfindnow = groupfindnow2;
		}
			
		
	}
	function onselectpoitbody(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		var i2 = 0;
		for(var i = 0;i<divacupuncture.length;i++){
			var ckpoitbody = false;
			for(var j = 0;j<selectpoitbodyac.length;j++){
				if(i==selectpoitbodyac[j]){
					ckpoitbody = true;
					break;					
				}														
			}
			if(ckpoitbody){
				divacupuncture[i].style.display = 'block';
				if(i2%2==0){
					divacupuncture[i].className = "divMeridian1";
				}else if(i2%2==1){
					divacupuncture[i].className = "divMeridian2";
				}
				i2++;
			}else {
				divacupuncture[i].style.display = 'none';
			}
		}
		divToppicmodelviewHTML.innerHTML = "จุดฝั่งเข็มส่วนลำตัว";
		showdatapoit.style.display = 'none';
		showbody();
		ckallac = false;
		ckbody2 = true;
		ckhand2 = false;
		ckhead2 = false;
		ckleg2 = false;
	}	
	function onselectpoithead(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		
		var i2 = 0;
		for(var i = 0;i<divacupuncture.length;i++){
			var ckpoitbody = false;
			for(var j = 0;j<selectpoitheadac.length;j++){
				if(i==selectpoitheadac[j]){
					ckpoitbody = true;
					break;					
				}														
			}
			if(ckpoitbody){
				divacupuncture[i].style.display = 'block';
				if(i2%2==0){
					divacupuncture[i].className = "divMeridian1";
				}else if(i2%2==1){
					divacupuncture[i].className = "divMeridian2";
				}
				i2++;
			}else {
				divacupuncture[i].style.display = 'none';
			}
		}		
		divToppicmodelviewHTML.innerHTML = "จุดฝั่งเข็มส่วนหัว";
		showdatapoit.style.display = 'none';
		showhead();
		ckallac = false;
		ckbody2 = false;
		ckhand2 = false;
		ckhead2 = true;
		ckleg2 = false;
	}	
	function onselectpoitarm(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		var i2 = 0;
		for(var i = 0;i<divacupuncture.length;i++){
			var ckpoitbody = false;
			for(var j = 0;j<selectpoitarmac.length;j++){
				if(i==selectpoitarmac[j]){
					ckpoitbody = true;
					break;					
				}														
			}
			if(ckpoitbody){
				divacupuncture[i].style.display = 'block';
				if(i2%2==0){
					divacupuncture[i].className = "divMeridian1";
				}else if(i2%2==1){
					divacupuncture[i].className = "divMeridian2";
				}
				i2++;
			}else {
				divacupuncture[i].style.display = 'none';
			}
		}
		divToppicmodelviewHTML.innerHTML = "จุดฝั่งเข็มส่วนแขน";
		showdatapoit.style.display = 'none';
		showhand();
		ckallac = false;
		ckbody2 = false;
		ckhand2 = true;
		ckhead2 = false;
		ckleg2 = false;
	}
	function onselectpoitfoot(){
		for(var i = 0;i<poitleft.length;i++){
			poitleft[i].material.color.set(0x000000);											
		}
		var i2 = 0;
		for(var i = 0;i<divacupuncture.length;i++){
			var ckpoitbody = false;
			for(var j = 0;j<selectpoitfootac.length;j++){
				if(i==selectpoitfootac[j]){
					ckpoitbody = true;
					break;					
				}														
			}
			if(ckpoitbody){
				divacupuncture[i].style.display = 'block';
				if(i2%2==0){
					divacupuncture[i].className = "divMeridian1";
				}else if(i2%2==1){
					divacupuncture[i].className = "divMeridian2";
				}
				i2++;
			}else {
				divacupuncture[i].style.display = 'none';
			}
		}
		divToppicmodelviewHTML.innerHTML = "จุดฝั่งเข็มส่วนเท้า";
		showdatapoit.style.display = 'none';
		showleg();
		ckallac = false;
		ckbody2 = false;
		ckhand2 = false;
		ckhead2 = false;
		ckleg2 = true;
	}
/*ทำงานเมื่อต้องการดู มุมมองร่างกายทั้งหมด เป็นค่าเริ่มต้น*/
	function showbody(){
		notshowextrapoit();
		ckbody = true;
		ckleg = false;
		ckhand = false;
		ckhead = false;
		camera.position.x = 0;
		camera.position.y = 300;
		camera.position.z = 800;	
		positionpoitbody();	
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
		ckzoompoitbody=false;
		for(var i = 0;i<poitleft.length;i++){						
			poitleft[i].material.color.set(0x000000);		
		}
		showdatapoit.style.display = 'none';
		ckselectpoittoshow = false;
	}
/*ทำงานเมื่อต้องการดู มุมมองข้อแขนและข้อมือ*/
	function showhand(){
		notshowextrapoit();
		ckhand = true;
		ckleg = false;
		ckbody = false;
		ckhead = false;
		ckarm = 1;	
		camera.position.x = 13;
		camera.position.y = 400;
		camera.position.z = 800;
		objecthand.rotation.y = 0;
		objecthand.rotation.x =0;		
		light1.position.y = 300;
		light1.position.z = 500;
		light2.position.x = 500;
		light2.position.y = -100;
		light2.position.z = 0;
		light3.position.x = -500;
		light3.position.y = -100;
		light3.position.z = 0;
		light4.position.x = 0;
		light4.position.y = 500;
		light4.position.z = 400;	
		ckzoompoitbody=false;
		positionpoithand();	
		for(var i = 0;i<poitleft.length;i++){						
			poitleft[i].material.color.set(0x000000);		
		}
		showdatapoit.style.display = 'none';
		ckselectpoittoshow = false;
	}
/*ทำงานเมื่อต้องการดู มุมมองศีรษะ*/
	function showhead(){
		notshowextrapoit();
		ckhead = true;
		ckleg = false;
		ckhand = false;
		ckbody = false;					
		camera.position.x = 0;
		camera.position.y = 510;
		camera.position.z = 200;		
		objecthead.rotation.x = 0;
		light1.position.x = 0;
		light1.position.y = 520;
		light1.position.z = 1000;
		light2.position.x = 300;
		light2.position.y = 300;
		light2.position.z = 0;
		light3.position.x = -300;
		light3.position.y = 300;
		light3.position.z = 0;
		light4.position.x = 0;
		light4.position.y = 1500;
		light4.position.z = 600;
		ckviewhead=1;	
		ckzoompoitbody=false;
		positionpoithead();
		for(var i = 0;i<poitleft.length;i++){						
			poitleft[i].material.color.set(0x000000);		
		}
		showdatapoit.style.display = 'none';
		ckselectpoittoshow = false;		
	}
/*ทำงานเมื่อต้องการดู มุมมองขาและเท้า*/
	function showleg(){
		notshowextrapoit();
		ckleg = true;
		ckhand = false;
		ckbody = false;
		ckhead = false;	
		camera.position.x = 30;
		camera.position.y = 180;
		camera.position.z = 600;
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
		ckzoompoitbody=false;	
		positionpoitfoot();
		for(var i = 0;i<poitleft.length;i++){						
			poitleft[i].material.color.set(0x000000);		
		}
		showdatapoit.style.display = 'none';
		ckselectpoittoshow = false;
	}
/*ตัวแปรการดักจับอีเว้นท์ของปุ่มควบคุมเมื่อมีการแดรกเมาส์*/
	function onzoomindown(event){
		ckzoomin = true;
	}
	function onzoominup(event){
		ckzoomin = false;
	}
	function onzoomoutdown(event){
		ckzoomout = true;
	}
	function onzoomoutup(event){
		ckzoomout = false;
	}
	function onupdown(event){
		ckup = true;
	/*ตรวจสอบเมื่อเลือดูมุมมองของศีรษะและกด ปุ่มเลื่อนขึ้น*/
		if(ckhead){
			if(ckviewhead==1){
				light1.position.x = 0;
				light1.position.y = -200;
				light1.position.z = 800;
				light2.position.x = 300;
				light2.position.y = 150;
				light2.position.z = 300;
				light3.position.x = -300;
				light3.position.y = 150;
				light3.position.z = 300;
				light4.position.x = 0;
				light4.position.y = 600;
				light4.position.z = 800;
				objecthead.rotation.x = 1.3;
				objecthead.rotation.y = 0;
				camera.position.x = 0;
				camera.position.y = 140;
				camera.position.z = 800;
				ckviewhead = 2; 
			}
		}
	}
	function onupup(event){
		ckup = false;
	}
	function ondowndown(event){
		ckdown = true;
		/*ตรวจสอบเมื่อเลือดูมุมมองของศีรษะและกด ปุ่มเลื่อนลง*/
		if(ckhead){
			if(ckviewhead==2){
				light1.position.x = 0;
				light1.position.y = 520;
				light1.position.z = 1000;
				light2.position.x = 300;
				light2.position.y = 300;
				light2.position.z = 0;
				light3.position.x = -300;
				light3.position.y = 300;
				light3.position.z = 0;
				light4.position.x = 0;
				light4.position.y = 1500;
				light4.position.z = 600;
				objecthead.rotation.x = 0;
				camera.position.x = 0;
				camera.position.y = 510;
				camera.position.z = 200;	
				ckviewhead = 1; 
			}
		}
	}
	function ondownup(event){
		ckdown = false;
	}
/*ทำงานเมื่อมีการแดรกเมาส์หรือกดเมาส์*/
	function onMousedown(event){
	/*ถ้าหากต้องการโชว์โมเดลร่างกายทุกส่วนและมุมมองของศีรษะ*/
		if(ckbody){
			ckbodymove = true;
			event.preventDefault();
			mouseXOnMouseDown = event.clientX - HW;
			targetRotationOnMouseDown = targetRotation;
			ray.setFromCamera(mouse,camera);		
			var intersectleft = ray.intersectObjects(poitleft);
			var intersectright = ray.intersectObjects(poitright);
			if((indexleft>=0&&indexleft<=1)||(indexleft>=25&&indexleft<=28)
						||(indexleft>=39&&indexleft<=61)||(indexleft>=87&&indexleft<=96)
						||(indexleft>=114&&indexleft<=121)||(indexleft>=134&&indexleft<=159)
						||(indexleft>=165&&indexleft<=178)||(indexleft>=202&&indexleft<=219)
						||(indexleft>=241&&indexleft<=243)||(indexleft>=270&&indexleft<=280)
						||(indexleft>=304&&indexleft<=308)||(indexleft>=309&&indexleft<=324)||(indexleft>=338&&indexleft<=359)
			||(indexright>=0&&indexright<=1)||(indexright>=25&&indexright<=28)
						||(indexright>=40&&indexright<=61)||(indexright>=87&&indexright<=96)
						||(indexright>=114&&indexright<=121)||(indexright>=134&&indexright<=159)
						||(indexright>=165&&indexright<=178)||(indexright>=202&&indexright<=219)
						||(indexright>=241&&indexright<=243)||(indexright>=270&&indexright<=280)
						||(indexright>=304&&indexright<=308)||(indexright>=309&&indexright<=324)||(indexright>=338&&indexright<=359)){
				if(ckclicktochange){	
					if(intersectleft.length>0){
						ckbodymove = false;
						indexleft = poitleft.indexOf(intersectleft[0].object);				
						window.top.open("showdatapoit.php?id="+(indexleft+1));	
					}else if(intersectright.length>0){
						ckbodymove = false;
						indexright = poitright.indexOf(intersectright[0].object);				
						window.top.open("showdatapoit.php?id="+(indexright+1));	
					}					
				}
			}
		/*ถ้าหากต้องการโชว์โมเดล ข้อมือข้อแขน*/
		}else if(ckhead){
			ckbodymove = true;
			event.preventDefault();
			mouseXOnMouseDown = event.clientX - HW;
			targetRotationOnMouseDown = targetRotation;
			ray.setFromCamera(mouse,camera);
			var intersectleft = ray.intersectObjects(poitleft);
			var intersectright = ray.intersectObjects(poitright);
			if((indexleft>=29&&indexleft<=38)||(indexleft>=122&&indexleft<=133)
				||(indexleft>=244&&indexleft<=269)||(indexleft>=325&&indexleft<=335)
				||(indexleft==360)||(indexright>=29&&indexright<=38)||(indexright>=122&&indexright<=133)
				||(indexright>=244&&indexright<=269)||(indexright>=325&&indexright<=335)
				||(indexright==360)){
				if(ckclicktochange){	
					if(intersectleft.length>0){
						ckbodymove = false;
						indexleft = poitleft.indexOf(intersectleft[0].object);				
						window.top.open("showdatapoit.php?id="+(indexleft+1));	
					}else if(intersectright.length>0){
						ckbodymove = false;
						indexright = poitright.indexOf(intersectright[0].object);				
						window.top.open("showdatapoit.php?id="+(indexright+1));	
					}					
				}
			}
		}else if(ckhand){
			ckbodymove = true;
			event.preventDefault();
			mouseXOnMouseDown = event.clientX - HW;
			targetRotationOnMouseDown = targetRotation;
			ray.setFromCamera(mouse,camera);
			var intersectleft = ray.intersectObjects(poitleft);
			if((indexleft>=2&&indexleft<=24)||(indexleft>=97&&indexleft<=113)||(indexleft>=220&&indexleft<=240)){
				if(ckclicktochange){	
					if(intersectleft.length>0){
						indexleft = poitleft.indexOf(intersectleft[0].object);				
						window.top.open("showdatapoit.php?id="+(indexleft+1));	
					}					
				}
			}
		}else if(ckleg){
			ckbodymove = true;
			event.preventDefault();
			mouseXOnMouseDown = event.clientX - HW;
			targetRotationOnMouseDown = targetRotation;
			ray.setFromCamera(mouse,camera);
			var intersectright = ray.intersectObjects(poitright);
			if((indexright>=61&&indexright<=86)||(indexright>=160&&indexright<=164)
			||(indexright>=179&&indexright<=191)||(indexright>=193&&indexright<=201)||(indexright>=281&&indexright<=303)){
				if(ckclicktochange){	
					if(intersectright.length>0){
						indexright = poitright.indexOf(intersectright[0].object);				
						window.top.open("showdatapoit.php?id="+(indexright+1));	
					}					
				}
			}
		}
	}
	function armandfootconleftdown(){
		if(ckhand){
			ckarm=1;
			objecthand.rotation.y = 0;
			objecthand.rotation.x =0;
			camera.position.x = 13;
			camera.position.y = 400;
			camera.position.z = 800;
			light1.position.y = 300;
			light1.position.z = 500;
			light2.position.x = 500;
			light2.position.y = -100;
			light2.position.z = 0;
			light3.position.x = -500;
			light3.position.y = -100;
			light3.position.z = 0;
			light4.position.x = 0;
			light4.position.y = 500;
			light4.position.z = 400;
		}else if(ckleg){
			ckviewleg=2;
			objectleg.rotation.y = Math.PI/2;
			camera.position.x = 0;
			camera.position.y = 180;
			camera.position.z = 600;
		}
	}
	function armandfootconrightdown(){
		if(ckhand){
			ckarm=2;
			objecthand.rotation.y = 9.5;
			objecthand.rotation.x = 0;
			camera.position.x = -35;
			camera.position.y = 400;
			camera.position.z = 0;
			light1.position.y = 350;
			light1.position.z = 1100;
			light2.position.x = 800;
			light2.position.y = -100;
			light2.position.z = 0;
			light3.position.x = -800;
			light3.position.y = -100;
			light3.position.z = 0;
			light4.position.x = -20;
			light4.position.y = 800;
			light4.position.z = -50;
		}else if(ckleg){
			ckviewleg=4;
			objectleg.rotation.y = (3*Math.PI)/2;
			camera.position.x = 0;
			camera.position.y = 180;
			camera.position.z = 600;
		}	
	}
	function armandfootcondowndown(){
		if(ckhand){
			ckarm=3;
			objecthand.rotation.y = 0;
			objecthand.rotation.x = 5;
			camera.position.x = 20;
			camera.position.y = 500;
			camera.position.z = 100;
			light1.position.y = 350;
			light1.position.z = 1100;
			light2.position.x = 800;
			light2.position.y = -100;
			light2.position.z = 0;
			light3.position.x = -800;
			light3.position.y = -100;
			light3.position.z = 0;
			light4.position.x = -20;
			light4.position.y = 800;
			light4.position.z = -50;
		}else if(ckleg){
			ckviewleg=3;
			objectleg.rotation.y = Math.PI;
			camera.position.x = -40;
			camera.position.y = 180;
			camera.position.z = 600;
		}
	}
	function armandfootconupdown(){
		if(ckhand){
			ckarm=4;
			objecthand.rotation.y = 0;
			objecthand.rotation.x = -4.7;
			camera.position.x = -5;
			camera.position.y = -360;
			camera.position.z = 800;
			light1.position.x = 10;
			light1.position.y = -320;
			light1.position.z = 1200;
			light2.position.x = 150;
			light2.position.y = -480;
			light2.position.z = 400;	
			light3.position.x = -150;
			light3.position.y = -480;
			light3.position.z = 400;
			light4.position.x = 0;
			light4.position.y = 420;
			light4.position.z = 400;
		}else if(ckleg){
			ckviewleg=1;
			objectleg.rotation.y = 0;
			camera.position.x = 30;
			camera.position.y = 180;
			camera.position.z = 600;
		}
	}
	function displayscroll(){
		showhelpscrolldiv.style.display = "block";
	}
	function hildscroll(){
		showhelpscrolldiv.style.display = "none";
	}
/*ทำงานเมื่อเลื่อนเมาส์*/
	function onMousemove(event){
		showhelpscrolldiv.style.top = (event.clientY+30)+"px";
		showhelpscrolldiv.style.left = (event.clientX+30)+"px";		
		mouseX = (event.clientX) - HW;
		targetRotation = targetRotationOnMouseDown + ( mouseX - mouseXOnMouseDown ) * 0.02;
		mouse.x = ((event.clientX-200)/W)*2-1;
		mouse.y = -((event.clientY-15)/H)*2+1;
		
	/*ตรวจสอบเมื่อเมาส์มาชี้ที่จุด*/
		ray.setFromCamera(mouse,camera);
		
		if(ckselectpoittoshow==false){
			var intersectleft = ray.intersectObjects(poitleft);
			var intersectright = ray.intersectObjects(poitright);
			if(ckzoompoitbody==false){
				if(ckbody){
					if(intersectleft.length>0){				
						indexleft = poitleft.indexOf(intersectleft[0].object);
						if((indexleft>=0&&indexleft<=1)||(indexleft>=25&&indexleft<=28)
						||(indexleft>=39&&indexleft<=61)||(indexleft>=87&&indexleft<=96)
						||(indexleft>=114&&indexleft<=121)||(indexleft>=134&&indexleft<=159)
						||(indexleft>=165&&indexleft<=178)||(indexleft>=202&&indexleft<=219)
						||(indexleft>=241&&indexleft<=243)||(indexleft>=270&&indexleft<=280)
						||(indexleft>=304&&indexleft<=308)||(indexleft>=309&&indexleft<=324)||(indexleft>=338&&indexleft<=359)){									
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitleft[indexleft].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitleft[indexleft].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexleft]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexleft]+")";
							indexright = -1;	
							if(ckzoominandout==true){
								ckzoompoitbody = true;
							}else{
								ckzoompoitbody = false;
							}
						}											
					}else if(intersectright.length>0){
						indexright = poitright.indexOf(intersectright[0].object);
						if((indexright>=0&&indexright<=1)||(indexright>=25&&indexright<=28)
						||(indexright>=40&&indexright<=61)||(indexright>=87&&indexright<=96)
						||(indexright>=114&&indexright<=121)||(indexright>=134&&indexright<=159)
						||(indexright>=165&&indexright<=178)||(indexright>=202&&indexright<=219)
						||(indexright>=241&&indexright<=243)||(indexright>=270&&indexright<=280)
						||(indexright>=304&&indexright<=308)||(indexright>=309&&indexright<=324)||(indexright>=338&&indexright<=359)){
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitright[indexright].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitright[indexright].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexright]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexright]+")";
							indexleft = -1;
							if(ckzoominandout==true){
								ckzoompoitbody = true;
							}else{
								ckzoompoitbody = false;
							}
						}											
					}
				}else if(ckhead){
					if(intersectleft.length>0){
						indexleft = poitleft.indexOf(intersectleft[0].object);
						if((indexleft>=29&&indexleft<=38)||(indexleft>=122&&indexleft<=133)
						||(indexleft>=244&&indexleft<=269)||(indexleft>=325&&indexleft<=335)
						||(indexleft==360)){
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitleft[indexleft].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitleft[indexleft].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexleft]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexleft]+")";
							indexright = -1;	
							if(ckviewhead==1){
								if((indexleft==360) ||(indexleft==335) ||(indexleft==  334)||(indexleft== 333 ) 
								||(indexleft==332 ) ||(indexleft==127 ) ||(indexleft==126)||(indexleft== 125) 
								||(indexleft==  29 ) ||(indexleft==34 ) ||(indexleft==33)||(indexleft== 30 ) 
								||(indexleft==32 ) ||(indexleft==31) ||(indexleft== 264 ) ||(indexleft==128 ) 
								||(indexleft==263)||(indexleft==250 ) ||(indexleft==251) ||(indexleft== 123) 
								||(indexleft== 35 ) ||(indexleft==38) ||(indexleft== 254 ) ||(indexleft==255 ) 
								||(indexleft==256 ) ||(indexleft==249 ) ||(indexleft==253) ||(indexleft== 37) ||(indexleft== 252 ) 
								||(indexleft==124 ) ||(indexleft==248) ||(indexleft== 257) ||(indexleft== 36 ) ||(indexleft==122)
								||(indexleft==258 ) ||(indexleft==259) ||(indexleft== 260 ) ||(indexleft==261 ) 
								||(indexleft==262 ) ||(indexleft==247  ) ||(indexleft==246) ||(indexleft== 245 ) ||(indexleft==265 )
								||(indexleft== 244 )||(indexleft==325 ) ||(indexleft==133 ) ||(indexleft==269 ) ||(indexleft==326 ) ||(indexleft==327)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}else if(ckviewhead==2){
								if((indexleft==268)||(indexleft==131 )||( indexleft== 329)||( indexleft==  267)||( indexleft==  130 )||( indexleft== 330 )||( indexleft== 266 )||( indexleft== 129  )||( indexleft== 331)||( indexleft==  265)||(indexleft==328 )||(indexleft== 132 )){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}
						}
					}else if(intersectright.length>0){
						indexright = poitright.indexOf(intersectright[0].object);
						if((indexright>=29&&indexright<=38)||(indexright>=122&&indexright<=133)
						||(indexright>=244&&indexright<=269)||(indexright>=325&&indexright<=335)
						||(indexright==360)){
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitright[indexright].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitright[indexright].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexright]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexright]+")";
							indexleft = -1;
							if(ckviewhead==1){
								if((indexright==360) ||(indexright==335) ||(indexright==  334) ||(indexright== 333 )
								||(indexright==332 ) ||(indexright==127 ) ||(indexright==126) ||(indexright== 125) 
								||(indexright==  29 ) ||(indexright==34 ) ||(indexright==33) ||(indexright== 30 ) 
								||(indexright==32 ) ||(indexright==31) ||(indexright== 264 ) ||(indexright==128 ) 
								||(indexright==263)||(indexright==250 ) ||(indexright==251) ||(indexright== 123) 
								||(indexright== 35 ) ||(indexright==38) ||(indexright== 254 ) ||(indexright==255 ) 
								||(indexright==256 ) ||(indexright==249 ) ||(indexright==253) ||(indexright== 37)
								||(indexright== 252 ) ||(indexright==124 ) ||(indexright==248) ||(indexright== 257 ) 
								||(indexright==36 ) ||(indexright==265)
								||(indexright==122)||(indexright==258 ) ||(indexright==259) ||(indexright== 260 )
								||(indexright==261 ) ||(indexright==262 ) ||(indexright==247  ) ||(indexright==246)
								||(indexright== 245 ) ||(indexright== 244 )||(indexright==325 ) ||(indexright==133 ) ||(indexright==269 ) ||(indexright==326 ) ||(indexright==327)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}else if(ckviewhead==2){
								if((indexright==268)||(indexright==131 )||( indexright== 329)||( indexright==  267)||( indexright==  130 )||( indexright== 330 )||( indexright== 266 )||( indexright== 129  )||( indexright== 331)||( indexright==  265)||(indexright==328 )||(indexright== 132 )){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}	
						}
					}					
				}else if(ckhand){
					if(intersectleft.length>0){
						indexleft = poitleft.indexOf(intersectleft[0].object);
						if((indexleft>=2&&indexleft<=24)||(indexleft>=97&&indexleft<=113)||(indexleft>=220&&indexleft<=240)){
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitleft[indexleft].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitleft[indexleft].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexleft]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexleft]+")";
							indexright = -1;
							if(ckarm==1){
								if((indexleft==2)||( indexleft==3)||( indexleft== 4 )||( indexleft==18)
								||( indexleft== 19)||( indexleft== 20 )||( indexleft==21)
								||( indexleft== 5 )||( indexleft==6)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							
							}else if(ckarm==2){							
								if((indexleft==107)||( indexleft== 108 )||( indexleft==109 )||( indexleft==110  )
								||( indexleft==112)||( indexleft==113)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							
							}else if(ckarm==3){
								if((indexleft==7 )||( indexleft== 8)||( indexleft==  9 )||( indexleft== 100)
								||( indexleft==  101 )||( indexleft== 102)||( indexleft==  103)||( indexleft==  104 )
								||( indexleft== 222 )||( indexleft== 223)||( indexleft==  224 )||( indexleft== 225 )
								||( indexleft== 226 )||( indexleft== 227 )||(indexleft==97)||( indexleft==  98)
								||( indexleft==  99)||( indexleft==  220 )||( indexleft== 221)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							
							}else if(ckarm==4){
								if((indexleft==10)||( indexleft==   11)||( indexleft==   12 )||( indexleft==  13)
								||( indexleft==   14)||( indexleft==   15 )||( indexleft==  16 )||( indexleft==  17 )
								||( indexleft==  105 )||( indexleft==  106)||( indexleft==   111)||( indexleft==   228 )
								||( indexleft==  229)||( indexleft==   230 )||( indexleft==  231 )||( indexleft==  232)
								||( indexleft==   233)||( indexleft==   234 )||( indexleft==  235)||( indexleft==   236)
								||(indexleft==22)||( indexleft==    23 )||( indexleft==   24)||( indexleft==    237)
								||( indexleft==    238 )||( indexleft==   239 )||( indexleft==   240)){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}							
							}	
						}
					}
							
				
				}else if(ckleg){
					if(intersectright.length>0){
						indexright = poitright.indexOf(intersectright[0].object);
						if((indexright>=61&&indexright<=86)||(indexright>=160&&indexright<=164)
						||(indexright>=179&&indexright<=191)||(indexright>=193&&indexright<=201)
						||(indexright>=281&&indexright<=303)){
							beforemousex = mouse.x;
							beforemousey = mouse.y;
							if(ckselectmeridian==false&&ckselectdeseas==false){
								poitright[indexright].material.color.set(0xff0000);
							}else if(ckselectmeridian==true||ckselectdeseas==true){
								poitright[indexright].material.color.set(0xff7c00);
							}
							showdatapoit.style.display = 'block';
							showdatapoit.style.top = (event.clientY+10)+"px";
							showdatapoit.style.left = (event.clientX+10)+"px";
							showdatapoit.innerHTML = acnameengsend[indexright]+"&nbsp;&nbsp;:&nbsp;("+acpasssend[indexright]+")";
							indexleft = -1;
							if(ckviewleg==1){
								if((indexright==61) ||(indexright== 62)||(indexright== 63 ) ||(indexright== 64)
								||(indexright==71 ) ||(indexright== 72 ) ||(indexright== 73) ||(indexright==  74 ) 
								||(indexright== 75) ||(indexright==  76)||(indexright==85)||(indexright==86)
								||(indexright==295) ||(indexright==  296) ||(indexright==  297 ) ||(indexright== 298)
								){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}else if(ckviewleg==4){
								if((indexright==65) ||(indexright==   66)||(indexright==67) 
								||(indexright==    68)||(indexright==   69) ||(indexright==   70)
								||(indexright==   182)||(indexright==   183) ||(indexright==   184)
								||(indexright==   185 )||(indexright== 186 )||(indexright==   187) 
								||(indexright==   188 )||(indexright==   189)||(indexright==    190)
								||(indexright==    191)||(indexright==   281)||(indexright==     282)
								||(indexright==283)||(indexright==      284)||(indexright==285)
								||(indexright== 286 )||(indexright== 287 )||(indexright== 288 )
								||(indexright== 289)||(indexright==290)||(indexright==  291 )
								||(indexright== 292 )||(indexright== 293 )||(indexright== 294)
								){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}else if(ckviewleg==2){
								if((indexright==77)||(indexright==  78)||(indexright==  79)
								||(indexright==  80 )||(indexright== 81 )||(indexright== 82 )
								||(indexright== 83)||(indexright==84)||(indexright==193)
								||(indexright==   194 )||(indexright==  195 )||(indexright==  196)
								||(indexright==   197 )||(indexright==  198 )||(indexright==  199 )
								||(indexright==  200)||(indexright==  299 )||(indexright==  300)
								||(indexright==  301 )||(indexright==  302)||(indexright==  303)
								){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}else if(ckviewleg==3){
								if((indexright==160)||(indexright==   161)||(indexright==  162)
								||(indexright==   163)||(indexright==   164)||(indexright==   179)
								||(indexright==   180 )||(indexright==   181)||(indexright==   201)
								){
									if(ckzoominandout==true){
										ckzoompoitbody = true;
									}else{
										ckzoompoitbody = false;
									}
								}
							}
						}
					}
				
				}
			}
		}
	}
/*ทำงานเมื่อปล่อยเมาส์*/
	function onMouseUp(event){
		ckbodymove = false;	
	}
 			
</script>