
	
		
<?php	

	
		include("../main/connectdb.php");	
		conndb();	
		$bord ="INSERT INTO `group_disease`(`Group_Name`, `isanalyz`, `visitable`) VALUES ('".$_POST["editbordtext"]."','0','0')";
		$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
		header("location:../../"."manageWeb.php");
	



?>