

document.getElementById("Date").onsubmit = function infFunc(e)
{
	if(document.getElementById("v").value == "2022-01-01" || document.getElementById("v").value ==null)
	{
		document.getElementById("message").innerHTML = "You havenot specified any Date" ; 
		e.preventDefault() ;
	}
	else
	{
		
		
		var xmlhttp = new XMLHttpRequest();
		xmlhttp.onreadystatechange = function() 
		{
		  if (this.readyState == 4 && this.status == 200) 
		  {
			document.getElementById("message").innerHTML += "<br>"+this.responseText;
			if(this.responseText[0]=="Y" && this.responseText[0]=="o" && this.responseText[0]=="u")
			{
				
			}
			else
			{
				e.preventDefault() ;
			}
		  }
		};
		xmlhttp.open("POST","test.php?setInfected=&setInfectedDay="+document.getElementById("v").value,true);
		xmlhttp.send();
	}
	
	
};