<?php

$choise = 4 ;
$date ;
$year ;
$month ;
$day ;

include ("test.php") ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;

include("PostLog.html") ;


if(isset($_POST["date"]) && $_POST["date"]!="2022-01-01")
{
	$date = $_POST["date"] ;
	echo "Date you got infected is $date " ;
	echo "<br>You placed your infection date successfully" ;
	
}
else
{
	echo "You havenot specified any Date" ;
}



?>
