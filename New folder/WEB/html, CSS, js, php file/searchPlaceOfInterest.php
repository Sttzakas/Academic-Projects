<?php

session_start();
echo "<link rel = 'stylesheet' type = 'text/css' href = 'csstest.css'/>" ;
$searchBoxAll=$searchBoxRestaurant=$searchBoxCafe=$searchBoxService=$searchBoxOther=false ;
$searchBar = "" ;

include("PostLog.html") ;
include("test.php") ;



if(isset($_POST["searchBar"]) && ($_POST["searchBar"] != "" || $_POST["searchBar"] != null) )
{
	$searchBar= $_POST["searchBar"] ;
	$_SESSION['searchBar'] = $searchBar ;
	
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
			map = L.map('map').setView(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 12) ;
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '© OpenStreetMap'
			}).addTo(map);
			 
			let marker = L.marker(['$_SESSION[Latitude]', '$_SESSION[Longitude]']); 
			marker.addTo(map); 
			marker.bindPopup('<b>Η θέση μου</b>');
		
			L.circle(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 5000).addTo(map);
		}
		
		init() ;
		</script>" ;
		
		echo "<br><br>" ;		
		
		addAllPlacesToMapBar($_SESSION['mysql_con'],$searchBar);
		
		include("logOut.html") ;
}
else if(isset($_POST['selector']) && ($_POST['selector'] != "" || $_POST['selector'] !=  null ))
{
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
			 
			let marker = L.marker(['$_SESSION[Latitude]', '$_SESSION[Longitude]']); 
			marker.addTo(map); 
			marker.bindPopup('<b>Η θέση μου</b>');
		
			L.circle(['$_SESSION[Latitude]', '$_SESSION[Longitude]'], 5000).addTo(map);
		}
		
		init() ;
		</script>" ;
		
		echo "<br><br>" ;	
	
	echo "<br><br>" ;		
	if($_POST['selector'] == "All")
	{
		addAllPlacesToMap($mysql_con ) ; 
	}
	else
	{
		addAllPlacesToMapCategory($mysql_con, $_POST['selector'] ) ;
	}
	
	include("logOut.html") ;
}
else if($_POST['selector']=="" || $_POST['selector']==null)
{
	echo "Search Bar OR category must be set " ;
	include("logOut.html") ;
}
else
{
	echo "Search Bar OR category must be set " ;
	include("logOut.html") ;
}

?>