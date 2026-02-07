
document.getElementById('possibleInfectionContact').onsubmit = function possFunc(e)
{
	
	
	var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() 
	{
      if (this.readyState == 4 && this.status == 200) 
	  {
		if(this.responseText[0]=="N" && this.responseText[0]=="o")
		{
			document.getElementById('message').innerHTML = "Thankfully " + this.responseText ;
		}
		else
		{
			document.getElementById('message').innerHTML = this.responseText ;
		}
      }
    };
    xmlhttp.open("POST","test.php?contactWithInfected=",true);
    xmlhttp.send();
	
	
};