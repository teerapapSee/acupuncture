<form name="editToppicbord" action="blackEnd/manageWeb/deletepoitmainpoitde.php" method="post">
<select style="width:300px;margin-left:180px;" name="selectmainbord"  id="selectmainbord">
<?php 
	include("../main/connectdb.php");	
conndb();
	$numfrist = 0;
	$getStringdes2 = "";
	$bord = "SELECT * FROM  main_disease WHERE visitable = '0' AND Group_ID ='".$_GET["id"]."'";
	$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
	while($resultBord = mysql_fetch_array($querybord)){
	$checkac = false;
		$bord2 = "SELECT * FROM `disease_acupuncture` WHERE Main_ID = '".$resultBord["Main_ID"]."'";
		$querybord2 =  mysql_query($bord2) or die ("Error Query [".$bord2."]");
		while($resultBord2 = mysql_fetch_array($querybord2)){
			$checkac = true;
			break;
		}		
		if($checkac){
			if($numfrist==0){
				$getStringdes2=$resultBord["Main_Name"];				
			}
?>
	<option value="<?php echo($resultBord["Main_ID"]); ?>"><?php echo($resultBord["Main_Name"]); ?></option>         	
<?php
		$numfrist++;
		}
	}
	if($numfrist==0){
?>
	<option value="0">ยังไม่มีข้อมูลจร้า</option>
<?php
	}
?>
</select>
<br />
<?php 
if($numfrist!=0){
?>
<a class="submit" style="margin-left:200px;margin-left:180px;" onclick="dialogdelete32()">ลบข้อมูล</a>
<?php
	}
?>
</form>