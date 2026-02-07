<?php

session_start();
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
include("admin.html") ;
include("test.php");

if(isset($_POST["Date1"]))
{
	$date = $_POST["Date1"] ;
	echo "<table border='1'>";
	for($i=0; $i < 23 ; $i++)
	{
		
		echo "<tr>";
		echo "<td>Time : ".$i.":00-". $i+1 .":00</td><td>Publiced Visits : " . getTotVisitPerHour($_SESSION['mysql_con'],$date,$i . ":00",$i+1 . ":00") . "</td><td>Publiced Infected Visits : " . getTotInfectedVisitPerHour($_SESSION['mysql_con'],$date,$i.":00",$i+1 . ":00") . "</td>\n";
		echo "</tr>";
	}
	echo "<tr>";
	echo "<td>Time : 23:00-24:00</td><td>Publiced Visits : " . getTotVisitPerHour($_SESSION['mysql_con'],$date,"23:00","24:00") . "</td><td>Publiced Infected Visits : " . getTotInfectedVisitPerHour($_SESSION['mysql_con'],$date,"23:00","24:00") . "</td>\n";
	echo "</tr>";
	echo "<table>" ;
}
else
{
	echo "<br>You failed to specify a date/month<br>" ;
}
?>