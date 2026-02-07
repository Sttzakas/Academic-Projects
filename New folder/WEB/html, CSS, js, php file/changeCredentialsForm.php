<?php

session_start() ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
include("PostLog.html") ;
include("test.php");

if(isset($_POST["oldUsername"]) && isset($_POST["oldPassword"]) && isset($_POST["newUsername"]) && isset($_POST["newPassword"]))
{
	setUserCreds1($mysql_con,$_POST["oldUsername"],$_POST["oldPassword"],$_POST["newUsername"],$_POST["newPassword"]) ;
	$_SESSION["username"] = $_POST["newUsername"] ;
	$_SESSION["password"] = $_POST["newPassword"] ;
	echo "Your credentials have been changed <br>" ;
}
elseif(isset($_POST["visitsList"]))
{
	echo "Visit List was asked <br>" ;
	getUserInfo($mysql_con,$_SESSION['username']);
}
elseif(isset($_POST["publicationsList"]))
{
	echo "Publications List was asked <br>" ;
	getUserInfectedInfo($mysql_con,$_SESSION['username']);
}
else
{
	echo "You have to fill your old Credentials <br>" ;
}

echo "</br></br>" ;

include("logOut.html") ;
?>