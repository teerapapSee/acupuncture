<?php
if(isset($_GET["select"])){
	if($_GET["select"]=="font"){
		if(($_GET["font"]-4)<1){
			$i = 1;
			$font = 1;
			$numi = 0;
			for($j=$_GET["font"];$j>1;$j--){
				$numi++;
			}
			$last = $_GET["last"]-$numi;
		}else{
			$i = $_GET["font"]-4;
			$font = $_GET["font"]-4;
			$last = $_GET["last"]-4;
		}	
		
		if($font!=1){
?>		
		<a id="before" onClick="changPage('font','<?php echo($_GET["id"]); ?>','<?php echo($_GET["numPage"]); ?>'
        ,'<?php echo($font); ?>','<?php echo($last); ?>');onTop();" style="display:inline-block;" >...</a>
<?php
		}
?>
		<div id="pageNum" style="display:inline-block;">
<?php		
		$num = 1;	
		while($i<=$_GET["numPage"]&&$num<=8){
?>        
        	<a onclick="sendPage('<?php echo($i); ?>','<?php echo($_GET["id"]); ?>');Aactive('a<?php echo($i); ?>');setcurrnet('a<?php echo($i); ?>');onTop();" id="a<?php echo($i); ?>"  >
<?php
    			echo($i);	
?>
       		</a>       
<?php
			$i++;
			$num++;
		}
?>
		</div>
		<a id="next" onClick="changPage('last','<?php echo($_GET["id"]); ?>','<?php echo($_GET["numPage"]); ?>'
        ,'<?php echo($font); ?>','<?php echo($last); ?>');onTop();" style="display:inline-block;" >...</a>
<?php	
		
		
	}else if($_GET["select"]=="last"){
		if($_GET["numPage"]-$_GET["last"]>4){
			$last = $_GET["last"]+4;
			$i = $_GET["font"]+4;
			$font = $_GET["font"]+4;
		}else{
			$last = $_GET["numPage"];
			$i = $_GET["font"]+($_GET["numPage"]-$_GET["last"]);
			$font = $_GET["font"]+($_GET["numPage"]-$_GET["last"]);
		}	
?>	
		<a id="before" onClick="changPage('font','<?php echo($_GET["id"]); ?>','<?php echo($_GET["numPage"]); ?>'
        ,'<?php echo($font); ?>','<?php echo($last); ?>');onTop();" style="display:inline-block;" >...</a>
		<div id="pageNum" style="display:inline-block;text-decoration:none;">
<?php		
		$num = 1;	
		while($i<=$_GET["numPage"]&&$num<=8){
?>        
        	<a onclick="sendPage('<?php echo($i); ?>','<?php echo($_GET["id"]); ?>');Aactive('a<?php echo($i); ?>');setcurrnet('a<?php echo($i); ?>');onTop();" id="a<?php echo($i); ?>"  >
<?php
    			echo($i);	
?>
       		</a>       
<?php
			$i++;
			$num++;
		}
?>
		</div>
<?php
		if($last!=$_GET["numPage"]){
?>
		<a id="next" onClick="changPage('last','<?php echo($_GET["id"]); ?>','<?php echo($_GET["numPage"]); ?>'
        ,'<?php echo($font); ?>','<?php echo($last); ?>');onTop();" style="display:inline-block;" >...</a>
<?php	
		}
	}
}else{
		$numPage = 1;
    	$commentPage = "SELECT * FROM `comment_bord` WHERE brodID = '".$_GET["id"]."' AND visitable = '0' GROUP BY page ORDER BY page";
		$querycommentPage =  mysql_query($commentPage) or die ("Error Query [".$commentPage."]");
		while($resultcommentPage = mysql_fetch_array($querycommentPage)){
			$numPage = $resultcommentPage["page"];
		}
	if($numPage>8){
		$last = 8;
	}else if($numPage<=8){
		$last = $numPage;
	}	
?>	
	<div id="pageNum" style="display:inline-block;text-decoration:none;">
    
<?php		
	
		$i = 1;
		$num = 1;	
		while($i<=$numPage&&$num<=8){
			if($i==1){
			
?>        
        	<a onclick="sendPage('<?php echo($i); ?>','<?php echo($_GET["id"]); ?>');
            Aactive('a<?php echo($i); ?>');setcurrnet('a<?php echo($i); ?>');onTop();" style="color: yellow;" id="a<?php echo($i); ?>"
             >
<?php
    			echo($i);	
?>
       		</a>       
<?php		
			}else{
?>        
        	<a onclick="sendPage('<?php echo($i); ?>','<?php echo($_GET["id"]); ?>');
            Aactive('a<?php echo($i); ?>');setcurrnet('a<?php echo($i); ?>');onTop();" id="a<?php echo($i); ?>"  >
<?php
    			echo($i);	
?>
       		</a>       
<?php
			}
			$i++;
			$num++;
		}
?>
	</div>
<?php
	if($numPage>8){
?>
		<a id="next" onClick="changPage('last','<?php echo($_GET["id"]); ?>','<?php echo($numPage); ?>','<?php echo("1"); ?>','<?php echo($last); ?>');onTop();" style="display:inline-block;"  >...</a>        
<?php
	}
}
?>
        
        
        
        
           
            
            