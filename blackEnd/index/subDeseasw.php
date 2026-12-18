<?php
if(!isset($_GET["main_desease"])){
	$numsub = 0;
	$subDe = "SELECT * FROM result_disease WHERE Main_ID = '1' AND noResult <> '1'";
	$querysubDe =  mysql_query($subDe) or die ("Error Query [".$subDe."]");
	while($resultsubDe = mysql_fetch_array($querysubDe)){
		if($numsub%2==0){
?>
<div class="deseasBe">
	<a href="lerndesese.php?iddesesforview=<?php echo($resultsubDe["Result_ID"]); ?>" style="text-decoration:none"><font><?php echo($resultsubDe["Result_Name"]); ?></font></a>
</div>
<?php
		}else{
?>
<div class="deseasLast">
     <a href="lerndesese.php?iddesesforview=<?php echo($resultsubDe["Result_ID"]); ?>" style="text-decoration:none"><font><?php echo($resultsubDe["Result_Name"]); ?></font></a>            
</div>
<?php
		}
		$numsub++;
	}
}else if(isset($_GET["main_desease"])){
	include("../main/connectdb.php");	
	conndb();
	$numsub = 0;
	$subDe = "SELECT * FROM result_disease WHERE Main_ID = '".$_GET["main_desease"]."' AND noResult <> '1'";
	$querysubDe =  mysql_query($subDe) or die (mysql_error());
	while($resultsubDe = mysql_fetch_array($querysubDe)){
		if($numsub%2==0){
?>
<div class="deseasBe">
	<a href="lerndesese.php?iddesesforview=<?php echo($resultsubDe["Result_ID"]); ?>" style="text-decoration:none"><font><?php echo($resultsubDe["Result_Name"]); ?></font></a>
</div>
<?php
		}else{
?>
<div class="deseasLast">
     <a href="lerndesese.php?iddesesforview=<?php echo($resultsubDe["Result_ID"]); ?>" style="text-decoration:none"><font><?php echo($resultsubDe["Result_Name"]); ?></font></a>           
</div>
<?php
		}
		$numsub++;
	}
}
?>