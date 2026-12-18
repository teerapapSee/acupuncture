

		
<?php	

		include("../main/connectdb.php");	
		conndb();	
		$bord ="INSERT INTO `main_disease`(`Group_ID`, `Main_Name`, `isanalyz`, `visitable`) VALUES ('".$_POST["selectmainbord1"]."','".$_POST["editbordtext"]."','0','0')";
		$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");	
		header("location:../../"."manageWeb.php");






?>