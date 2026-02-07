
function showPosition(position) {
  document.getElementById("mForm").innerHTML = "<input name='Latitude' value=" + position.coords.latitude + " />" ;
  document.getElementById("mForm").innerHTML += "<input name='Longitude' value=" + position.coords.longitude + " /><br>" ;
  document.getElementById("mForm").innerHTML += "<input type='submit' name='mForm'/>" ;
}

document.getElementById("Concern").onclick  = function(e)
{
	if (navigator.geolocation) 
	{
		navigator.geolocation.getCurrentPosition(showPosition);
		document.getElementById("mForm").submit() ;
	} 
	else 
	{
			document.getElementById("mForm").innerHTML = "<p>Geolocation is not supported by this browser.<p>";
			e.preventDefault() ;
	} 
	
	
	
};