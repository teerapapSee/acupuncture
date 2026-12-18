<?php
    $host = "localhost";
    $user = "root";
    $pass = ""; 
    $dbname = "disease_analyze";
    function conndb() {
        global $conn;
        global $host;
        global $user;
        global $pass;
        global $dbname;
        $conn = mysql_connect($host,$user,$pass);
    mysql_query("SET NAMES 'utf8'");
    mysql_select_db($dbname) ;
      if (!$conn)
        die(error());
      mysql_select_db($dbname,$conn)
        or die(error());
		
    }
    function closedb() {
      global $conn;
      mysql_close($conn);
    }
?>
