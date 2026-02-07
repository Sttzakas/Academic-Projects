<?php

session_start() ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
include ("test.php") ;
include ("postLog.html") ;


if(isset($_POST["getList"]))
{
	//contactWithInfected($_SESSION['mysql_con'],$_SESSION['username']);
}
else
{
	echo "List was not called" ;
}
include("logOut.html") ;

?>