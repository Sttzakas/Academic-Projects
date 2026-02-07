<?php

session_start() ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
$number=0 ;
$Latitude=$Longitude= "" ;
$currentTime ; 

include ("test.php") ;
include("PostLog.html") ;
$Latitude;
$Longitude;
$number;

if($_SESSION["Latitude"] && $_SESSION["Longitude"] )
{
	$Latitude = $_SESSION["Latitude"] ;
	$Longitude = $_SESSION["Longitude"] ;
	$number = $_POST["number"] ;
	$_SESSION["estimatedNumber"] = $number ;
	
	include("uploadYourVisit.html") ;
	include("mapInit.html") ;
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
			map = L.map('map').setView(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 20) ;
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '© OpenStreetMap'
			}).addTo(map);
			 
			let marker = L.marker(['$_SESSION[Latitude]', '$_SESSION[Longitude]']); 
			marker.addTo(map); 
			marker.bindPopup('<b>Η θέση μου</b>');
		
			L.circle(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 20).addTo(map);
		}
		
		init() ;
		</script>" ;
		
		echo "<br><br>" ;		
		
		addAllPlacesToMap20($_SESSION['mysql_con']);
		
		
		for( $i = 0 ; $i<1000; $i++)
		{
			if(isset($_POST['line'.$i]))
			{
				
				$counter = 1 ;
				
				$place_id = $i ;
				$user_id ;
				
				
				$my_query = "SELECT id FROM user WHERE username='". $_SESSION['username']."';";
				$result = $mysql_con->query($my_query);
				while($row = $result->fetch_array())
				{
					$user_id = $row['id'] ;
				}
				
				useraddVisitOnPlace($_SESSION['mysql_con'],$user_id,$i,$_POST['line'.$i]) ;
				
				echo "<p>You successfully placed your visit</p>" ;
				break ;
			}
			else
			{
				
				// addVisit($_SESSION['mysql_con']);
			}
		}
		
		
		include("logOut.html") ;
}
else
{
	echo "You failed to place your location" ;
}

?>
