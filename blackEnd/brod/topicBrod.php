<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
<link href="../../css/brod.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div  id="contentToppicBrod" class="scrollCss">
<div>
   	<table>
  		<tr>
  			<th width="90">เลขที่</th>
  			<th width="120">วันที่แก้ไขล่าสุด</th>
  			<th width="100">เวลา</th>
  			<th width="330">เรื่อง</th>
  			<th width="150">ผู้ตั้งหัวข้อ</th>
  			
  		</tr>
        <?php
		include("../main/connectdb.php");	
		conndb();
		if($_POST["search"]=="allBord"){
			if($_POST["Sort"]=="SortDate"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  brod.mainBrodID = '".$_POST["mainBrod"]."' AND brod.vsitable = '0' ORDER BY brod.date  DESC,brod.time DESC";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr>
        <?php
				}
			}else if($_POST["Sort"]=="SortName"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.topicName";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}
			
		}else if($_POST["search"]=="keyWord"){
			if($_POST["Sort"]=="SortDate"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  (brod.topicName LIKE '%".$_POST["textKeyWord"]."%' || brod.content LIKE '%".$_POST["textKeyWord"]."%') AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.date  DESC,brod.time DESC";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}else if($_POST["Sort"]=="SortName"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  (brod.topicName LIKE '%".$_POST["textKeyWord"]."%' || brod.content LIKE '%".$_POST["textKeyWord"]."%') AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.topicName";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}
		}else if($_POST["search"]=="byID"){
			if($_POST["Sort"]=="SortDate"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  brod.brodID = '".$_POST["textByID"]."' AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.date  DESC,brod.time DESC";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}else if($_POST["Sort"]=="SortName"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  brod.brodID = '".$_POST["textByID"]."' AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.topicName";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}
		}else if($_POST["search"]=="byAuthor"){
			if($_POST["Sort"]=="SortDate"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  user.name = '".$_POST["textbyAuthor"]."' AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.date  DESC,brod.time DESC";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}else if($_POST["Sort"]=="SortName"){
				$bord = "SELECT * FROM brod INNER JOIN user ON brod.userID = user.user_ID INNER JOIN user_image ON user.user_ID = user_image.userID WHERE  user.name = '".$_POST["textbyAuthor"]."' AND brod.mainBrodID = '".$_POST["mainBrod"]."'  AND brod.vsitable = '0' ORDER BY brod.topicName";
				$querybord =  mysql_query($bord) or die ("Error Query [".$bord."]");
				while($resultbord = mysql_fetch_array($querybord)){
		?>
        <tr class="rowData" 
        onClick="window.top.open('../../bord.php?brod=<?php echo($_POST["mainBrod"]); ?>&id=<?php echo($resultbord["brodID"]); ?>','_self',false);">
			<td><?php echo($resultbord["brodID"]); ?></td>
			<td><?php echo($resultbord["date"]); ?></td>
			<td><?php echo($resultbord["time"]); ?> น.</td>
			<td>
            <div style="text-align:left;width:200px;height:150px;overflow:hidden;">
            <font style="position:relative;top:65px;">
			<?php 
					if(strlen($resultbord["topicName"])>400){
						echo(substr($resultbord["topicName"],0,390)."......."); 
					}else {
						echo($resultbord["topicName"]); 
					}
			?>
            </font>
            </div></td>
			<td><img src="../../imagesUser/<?php echo($resultbord["imageName"]); ?>" width="100px" 
             height="100px"><br><br><?php echo($resultbord["name"]); ?></td>
			
		</tr> 
        <?php
				}
			}
		}
		?>                                          
	</table>
    </div>
    <div class="force-overflow"></div>
</div>

</body>
</html>