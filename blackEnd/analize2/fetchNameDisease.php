<?php
    header("content-type: text/html; charset=utf-8");
    header ("Expires: Wed, 21 Aug 2013 13:13:13 GMT");
    header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
    header ("Cache-Control: no-cache, must-revalidate");
    header ("Pragma: no-cache");
    include "../main/connectdb.php";
    conndb();
    $data = $_GET['data'];
    $val = $_GET['val'];
         if ($data=='MainGroup') { 
              echo "<select name='MainGroup' onChange=\"dochange('Desease', this.value)  \" id=\"MainGroupSelect\">";
              echo "<option value='0'>>> เลือกกลุ่มอาการ <<</option>\n";
              $result=mysql_query("SELECT * FROM group_disease");
              while($row = mysql_fetch_array($result)){
                   echo "<option value='$row[Group_ID]' >$row[Group_Name]</option>" ;
              }
			 echo "</select>\n";			  
         } else if ($data=='Desease') {
              echo "<select name='Desease' onChange=\"callblack(this.value,'0','0','0');onDeseaseSelectChange();\" id=\"DeseaseSelect\"> \n";
              echo "<option value='0'>>> เลือกกลุ่มโรค <<</option>\n";
              $result=mysql_query("SELECT * FROM `main_disease` WHERE Group_ID = '$val'");
              while($row = mysql_fetch_array($result)){
                   echo "<option value=\"$row[Main_ID]\" >$row[Main_Name]</option> \n" ;
              }
			  echo "</select>\n";
         }
        echo mysql_error();
        closedb();
?>
