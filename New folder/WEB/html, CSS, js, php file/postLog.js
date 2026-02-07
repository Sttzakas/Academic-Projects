

function showPosition(position) {
  document.getElementById("toChange").innerHTML = "<br><label>Latitude : </label> " ;
  document.getElementById("toChange").innerHTML += "<input name='Latitude' value=" + position.coords.latitude + " />" ;
  document.getElementById("toChange").innerHTML += "<br><label>Longitude: </label>" ;
  document.getElementById("toChange").innerHTML += "<input name='Longitude' value=" + position.coords.longitude + " /><br>" ;
}

document.getElementById("Choice").onclick = function(e)
{
	if (navigator.geolocation) 
	{
		
		navigator.geolocation.getCurrentPosition(showPosition);
	} 
	else 
	{
		document.getElementById("toChange").innerHTML = "<p>Geolocation is not supported by this browser.<p>";
		e.preventDefault() ;
	}
	
};

