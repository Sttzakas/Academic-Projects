<?php

session_start() ;
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
$Latitude=$Longitude= "" ;

include ("test.php") ;
include("PostLog.html") ;

if(isset($_POST["mForm"]))
{
	if(isset($_POST["Latitude"]) && isset($_POST["Longitude"]))
	{
		echo "i work" ;
		$Latitude=$_POST["Latitude"] ;
		$_SESSION["Latitude"] = $Latitude ;
		$Longitude=$_POST["Longitude"] ;
		$_SESSION["Longitude"] = $Longitude ;
		echo "<br>" ;
		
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
			 map = L.map('map').setView([$Latitude, $Longitude], 12) ;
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
		
		setMarker(38.246242, 21.7350847, 'plateia') ;
		</script>" ;
		
		echo "<br><br>" ;
		
		function addAllPlacesToMap()
		{
			$my_query = "SELECT * FROM place ;";
			$result = $mysql_con->query($my_query);
			while($row = $result->fetch_array())
			{
				$lat = $row["latitude"] ;
				$lot= $row["longtitude"] ;
				$name = $row["name"];
				echo "<script> setMarker($lat,$lot, '$name'); </script>";
			}
		}
		
		
	}
}
else
{
	echo "you have failed to place your location " ;
}

?>