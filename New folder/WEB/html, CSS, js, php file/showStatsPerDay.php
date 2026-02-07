<?php

session_start();
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
include("admin.html") ;
include("test.php");

if(isset($_POST["Date1"]) && isset($_POST["Date2"]))
{
	$date1= $_POST["Date1"] ;
	$date2= $_POST["Date2"] ;
	$counter = abs(dateDifference($date1,$date2)) ;
	echo "<table border='1'>";
	if($date1>$date2)
	{
		for($i=0; $i < $counter ; $i++)
		{
			$day = date("y-m-d", strtotime($date1 . " -$i day")); //ROLL 1 DAY
			echo "<tr>";
			echo "<td>Day : ".$day."</td><td>Publiced Visits : " . getTotVisitPerDay($_SESSION['mysql_con'],$day) . "</td><td>Publiced Infected Visits : " . getTotInfectedVisitPerDay($_SESSION['mysql_con'],$day) . "</td>\n";
			echo "</tr>";
		}
	}
	elseif($date2>$date1)
	{
		for($i=0; $i < $counter ; $i++)
		{
			$day = date("y-m-d", strtotime($date2 . " -$i day"));
		
			echo "<tr>";
			echo "<td>Day : ".$day."</td><td>Publiced Visits : " . getTotVisitPerDay($_SESSION['mysql_con'],$day) . "</td><td>Publiced Infected Visits : " . getTotInfectedVisitPerDay($_SESSION['mysql_con'],$day) . "</td>\n";
			echo "</tr>";
		}
		
	}
	else
	{
		getTotVisitPerDay($_SESSION['mysql_con'],$date1);
	}
	echo "<table>" ;
	
}
elseif(isset($_POST["val"]))
{
	
	$month=$_POST["val"] ;
	$date = date("y-m-d",time());
	$exploded = explode('-',$date) ;
	$date2 = $exploded[0].'-'.$month.'-'.$exploded[2] ;
	$day =  date("y-m-d", strtotime($date2 . " last day of this month"));
	$exploded2 = explode('-',$day);
	$counter = $exploded2[2] ;
	echo "<table border='1'>";
	for($i=0; $i < $counter ; $i++)
	{
		$date = date("y-m-d", strtotime($day . " -$i day"));
		
		echo "<tr>";
		echo "<td>Day : ".$date."</td><td>Publiced Visits : " . getTotVisitPerDay($_SESSION['mysql_con'],$date) . "</td><td>Publiced Infected Visits : " . getTotInfectedVisitPerDay($_SESSION['mysql_con'],$date) . "</td>\n";
		echo "</tr>";
	}
	echo "<table>" ;
	
}
else
{
	echo "<br>You failed to specify a date/month<br>" ;
}
?>