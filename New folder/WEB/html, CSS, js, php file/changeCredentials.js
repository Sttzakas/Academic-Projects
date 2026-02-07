
alert("changeCredentials Script") ;

document.getElementById("changeCredentials").onsubmit = function changeCreds(e)
{
	var cond ;
	var oldUsername = document.getElementById("oldUsername").value ;
	var oldPassword = document.getElementById("oldPassword").value ;
	var newUsername = document.getElementById("newUsername").value ;
	var newPassword = document.getElementById("newPassword").value ;

	
	if( oldUsername =="" || oldPassword =="" || newUsername =="" || newPassword =="" || oldUsername ==null || oldPassword ==null || newUsername ==null || newPassword ==null)
	{
		alert("You have to fill every blank") ;
		e.preventDefault() ;
	}
	else
	{
		var xmlhttp = new XMLHttpRequest();
		xmlhttp.onreadystatechange = function() 
		{
		  if (this.readyState == 4 && this.status == 200) 
		  {
			if(this.responseText == oldUsername+oldPassword)
			{
				cond = true ;
				console.log(this.responseText) ;
				
				if(cond)
				{
					var xmlhttp = new XMLHttpRequest();
					xmlhttp.onreadystatechange = function() 
					{
						if (this.readyState == 4 && this.status == 200) 
						{
							console.log("Your Credentials Changed") ;
							e.preventDefault() ;
						}
					};
					xmlhttp.open("POST","test.php?setUserCreds&username="+newUsername+"&password="+newPassword,true);
					xmlhttp.send();
				}
				else
				{
					console.log("cond is false") ;
				}
			}
			else
			{
				console.log("No") ;
			}
		  }
		};
		xmlhttp.open("POST","test.php?checkHim&username="+oldUsername+"&password="+oldPassword,true);
		xmlhttp.send();
	}
	
};

document.getElementById("ListForVisits").onsubmit= function visitList(e)
{
	alert("wrok");
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function() 
	{
		if (this.readyState == 4 && this.status == 200) 
		{
			console.log(this.responseText) ;
			e.preventDefault() ;
		}
	};
	xmlhttp.open("POST","test.php?getUserInfo",true);
	xmlhttp.send();
	e.preventDefault() ;
};

document.getElementById("visitBut").onclick = function visitList2(e)
{
	
	alert("wrok");
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function() 
	{
		if (this.readyState == 4 && this.status == 200) 
		{
			console.log(this.responseText) ;
			e.preventDefault() ;
		}
	};
	xmlhttp.open("POST","test.php?getUserInfo",true);
	xmlhttp.send();
	e.preventDefault() ;

};


document.getElementById("ListForInfections").onsubmit= function visitListinfected(e)
{
	alert("wrok");
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function() 
	{
		if (this.readyState == 4 && this.status == 200) 
		{
			console.log(this.responseText) ;
			e.preventDefault() ;
		}
	};
	xmlhttp.open("POST","test.php?getUserInfectedInfo",true);
	xmlhttp.send();
	e.preventDefault() ;
};

document.getElementById("ListForInfectionsBut").onclick = function visitListinfected2(e)
{
	alert("wrok");
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function() 
	{
		if (this.readyState == 4 && this.status == 200) 
		{
			console.log(this.responseText) ;
			e.preventDefault() ;
		}
	};
	xmlhttp.open("POST","test.php?getUserInfectedInfo",true);
	xmlhttp.send();
	e.preventDefault() ;

};