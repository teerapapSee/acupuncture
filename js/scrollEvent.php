<script>
$(
	function() {
		$("#allInoneSelect").mousewheel(
			function(event, delta) {
	   			this.scrollLeft -= (delta * 30);
  				event.preventDefault();
	  		}
		);
 	}
);
<?php 	
	$meridian = "SELECT * FROM meridian ORDER BY meridianID";
	$querymeridian =  mysql_query($meridian) or die ("Error Query [".$meridian."]");
	while($resultmeridian = mysql_fetch_array($querymeridian)){
?>
$(
	function() {
		$("#allselectmodelmer<?php echo $resultmeridian["meridianID"]; ?>").mousewheel(
			function(event, delta) {
	   			this.scrollLeft -= (delta * 30);
  				event.preventDefault();
	  		}
		);
 	}
);
<?php
	}
?>
<?php 	
	$disease = "SELECT * FROM main_disease";
	$querydisease =  mysql_query($disease) or die ("Error Query [".$disease."]");
	while($resultdisease = mysql_fetch_array($querydisease)){
		$disease2 = "SELECT * FROM result_disease WHERE Main_ID = '".$resultdisease["Main_ID"]."' AND noResult = '0'";
		$querydisease2 =  mysql_query($disease2) or die ("Error Query [".$disease2."]");
		while($resultdisease2 = mysql_fetch_array($querydisease2)){
?>
$(
	function() {
		$("#subdiselectmodelOut<?php echo $resultdisease2["Result_ID"]; ?>").mousewheel(
			function(event, delta) {
	   			this.scrollLeft -= (delta * 30);
  				event.preventDefault();
	  		}
		);
 	}
);
$(
	function() {
		$("#subdiselectmodelOuttwo<?php echo $resultdisease2["Result_ID"]; ?>").mousewheel(
			function(event, delta) {
	   			this.scrollLeft -= (delta * 30);
  				event.preventDefault();
	  		}
		);
 	}
);
<?php
		}
	}
?>
</script>