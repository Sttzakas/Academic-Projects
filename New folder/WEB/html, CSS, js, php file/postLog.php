<?php
session_start() ;
$choise  ;
$cond ;

include("test.php");



if($_SESSION["userType"] == "user")
{
	
	include("PostLog.html") ;
	/*
	$_POST['Latitude']= 38.24558656570  ; 
	$_POST['Longitude']= 21.736023026348 ;
	*/
	if( isset($_POST['Latitude']) && isset($_POST['Longitude']))
	{
		
		$cond= true ;
		$Latitude=$_POST["Latitude"] ;
		$_SESSION["Latitude"] = $Latitude ;
		$Longitude=$_POST["Longitude"] ;
		$_SESSION["Longitude"] = $Longitude ;
		
		
		
		
		echo "</br>" ;
		//include("mapInit.html") ;
		
		
		echo "<script>
		var map ;
		
		function setView(Lat, Lot)
		{
			mapd = L.map('map').setView([Lat, Lot], 16) ;
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '© OpenStreetMap'
			}).addTo(map);
		}
		
		function setMarker(Lat, Lot, name)
		{
			let marker = L.marker([Lat, Lot]); 
			marker.addTo(map); 
			marker.bindPopup('<b>'+ name+'</b>');
		}
		
		function drawCircle(Lat, Lot, radius) //In meters
		{
			L.circle([Lat, Lot], radius).addTo(map);
		}
		
		function init()
		{
			map = L.map('map').setView(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 12) ;
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '© OpenStreetMap'
			}).addTo(map);
			 
			let marker = L.marker([$Latitude, $Longitude]); 
			marker.addTo(map); 
			marker.bindPopup('<b>Η θέση μου</b>');
		
			L.circle([$Latitude, $Longitude], 5000).addTo(map);
		}
		
		init() ;
		</script>" ;
		
		echo "<br><br>" ;		
	
		if($_SESSION["Longitude"] && $_SESSION["Latitude"])
		{
			if(isset($_POST['Choice']))
			{
				$choice = $_POST["Choice"] ;
						
				if($choice == 1)
				{
					include("searchPlaceOfInterest.html") ;
				}
				elseif($choice == 2) 
				{
					header("Location:uploadYourVisit.php") ;
				}
				elseif($choice == 3)
				{
					include("Infection Publication.html") ;
				}
				elseif($choice == 4)
				{
					include("possibleInfectionContact.html") ;
				}
				elseif($choice == 5) 
				{
					include("changeCredentialsForm.html") ;
				}
				else
				{
					echo "You have to make a choice" ;
				}
			}
		}
	}
	else
	{
		echo "you have failed to place your location " ;
	}
	
	include("logOut.html") ;
}
elseif($_SESSION["userType"] == "admin")
{
	echo "<h1> admin mode<h1><br>"; 
	include("admin.html") ;
	echo "<br>" ;
	
	
	if(isset($_POST["totalNumberVisits"])&& isset($_POST['totalNumberInfected']) && isset($_POST['totalNumberInfecedVisits']) && isset($_POST['table']))
	{
		
		$totalNumberVisits = $_POST['totalNumberVisits'] ;
		$totalNumberInfected = $_POST['totalNumberInfected'] ;
		$totalNumberInfecedVisits = $_POST['totalNumberInfecedVisits'] ;
		$categoryVisitorsAndInfected = $_POST['table'] ;	
		
		echo "<table border='1'>";
		echo "<tr>";
		echo "<td>Visits : " . $totalNumberVisits . "</td>\n";
		echo "</tr>";
		echo "<tr>";
		echo "<td>Infected : " . $totalNumberInfected . "</td>\n";
		echo "</tr>";
		echo "<tr>";
		echo "<td>Infected Visits : " . $totalNumberInfecedVisits . "</td>\n";
		echo "</tr>";
		echo "<tr>";
		echo $categoryVisitorsAndInfected ;
		echo "</table>";
		echo "<br>";
	}
	else
	{
		
	}
	
	
	
	if(isset($_POST["Choice"]))
	{
		$choice = $_POST["Choice"] ;
		if($choice == 1) //EXTRA
		{
			
		}
		elseif($choice == 2) //EXTRA
		{
			/*
			include("adminValidation.html");
			$filename = 'generic.json' ;
			$jsonObj = handleJsonData($filename) ;
			createMap("user",$jsonObj);
			*/
			
		}
		elseif($choice == 3) 
		{
			/*sxolia gia logous asfaleias
			deleteDb($mysql_con) ;
			*/
		}
		elseif($choice == 4) 
		{
			// && isset($_POST['totalNumberInfected']) && isset($_POST['totalNumberInfecedVisits'])
			if(isset($_POST["submitable"]))
			{
				echo "Yes" ;
				$totalNumberVisits = $_POST['totalNumberVisits'] ;
				$totalNumberInfected = $_POST['totalNumberInfected'] ;
				$totalNumberInfecedVisits = $_POST['totalNumberInfecedVisits'] ;
				
				echo $totalNumberVisits ;
				echo $totalNumberInfected ;
				echo $totalNumberInfecedVisits ;
			}
			else
			{
				echo "NOP" ;
			}
			// $totalNumberVisits = getTotVisits($_SESSION['mysql_con']);
			// $totalNumberInfected = getTotInfected($_SESSION['mysql_con']);
			// $totalNumberInfecedVisits = getTotInfectedVisits($_SESSION['mysql_con']);
			/*
			echo "<table border='1'>";
			echo "<tr>";
			echo "<td>Visits : " . $totalNumberVisits . "</td>\n";
			echo "</tr>";
			echo "<tr>";
			echo "<td>Infected : " . $totalNumberInfected . "</td>\n";
			echo "</tr>";
			echo "<tr>";
			echo "<td>Infected Visits : " . $totalNumberInfecedVisits . "</td>\n";
			echo "</tr>";
			echo "<tr>";
			getCategoryNumbers($_SESSION['mysql_con']) ;
			echo "</table>";
			echo "<br>";
			*/
		}
		elseif($choice == 5) 
		{
			include("showStatsPerDay.html");
		}
		elseif($choice == 6) 
		{
			include("showStatsPerHour.html");
		}
		else
		{
			echo "You have to make a choice" ;
		}
		
	}
	
	include("logOut.html") ;
}

?>