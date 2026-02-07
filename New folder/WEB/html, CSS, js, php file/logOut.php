<?php


if(isset($_POST["logOut"]))
{
	session_unset() ;
	session_start() ;
	$_SESSION["logged"] = false ;
	header("Location:welcomePage.php");
}

?>