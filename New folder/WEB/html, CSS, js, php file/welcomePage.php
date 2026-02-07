<?php 



session_start() ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
$username=$password="" ;
include("test.php") ;

$_SESSION["logged"] = false ;
$cond=true ;

if( $_SESSION["logged"] == false)
{
	include("userLogRegForms.html") ;
	if(isset($_POST['usernameLog']) && isset($_POST['passwordLog']) )
	{
		$username = $_POST['usernameLog'] ;
		$password = $_POST['passwordLog'] ;
		$_SESSION['username'] = $_POST['usernameLog'] ;
		$_SESSION['password'] = $_POST['passwordLog'] ;
		if($cond)
		{
			if(getUserCreds($_SESSION['mysql_con'],$_SESSION['username'],$_SESSION['password']))
			{
				$_SESSION["logged"] = true ;
				if($_SESSION['username'] == "admin")
				{
					$_SESSION["userType"] = "admin" ;
				}
				else
				{
					$_SESSION["userType"] = "user" ;
				}
				
				header("Location:postLog.php");
				$cond=false ;
			}
			else
			{
				$logged = false ;
			}
		}
	}
	
	if(isset($_POST['usernameReg']) && isset($_POST['passwordReg']) && isset($_POST['email']))
	{
		$username = $_POST['usernameReg'] ;
		$password = $_POST['passwordReg'] ;
		$_SESSION['username'] = $_POST['usernameReg'] ;
		$_SESSION['password'] = $_POST['passwordReg'] ;
		$_SESSION['email'] = $_POST['email'] ;
		$_SESSION["logged"] = true ;
		$_SESSION['userType'] = "user" ;
		if($cond)
		{
			$cond=false ;
			echo "<h1>Welcome $username </h1>" ;
	
			header("Location:postLog.php");
		}
		
	}
	
	
}



?>