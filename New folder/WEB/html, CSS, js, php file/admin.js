
document.getElementById("Choice").onchange = function (e)
{
	var Choice = document.getElementById("ChoiceVal").value ;
	
	console.log(Choice);
	if(Choice == 1)
	{
		
	}
	else if(Choice == 2)
	{
		
	}
	else if(Choice == 3)
	{
		alert("Submition will be prevented");
		e.preventDefault() ;
	}
	else if(Choice == 4)
	{
		alert(4);
		var totalNumberVisits ;
		var totalNumberInfected ;
		var totalNumberInfecedVisits ;
		var table ;
		var xmlhttp = new XMLHttpRequest();
		xmlhttp.onreadystatechange = function() 
		{
		  if (this.readyState == 4 && this.status == 200) 
		  {
			console.log(this.responseText) ;
			totalNumberVisits = this.responseText ;
			
			var xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() 
			{
			  if (this.readyState == 4 && this.status == 200) 
			  {
				console.log(this.responseText) ;
				totalNumberInfected = this.responseText ;
				
				var xmlhttp = new XMLHttpRequest();
				xmlhttp.onreadystatechange = function() 
				{
				  if (this.readyState == 4 && this.status == 200) 
				  {
					console.log(this.responseText) ;
					totalNumberInfecedVisits = this.responseText ;
					var xmlhttp = new XMLHttpRequest();
					xmlhttp.onreadystatechange = function() 
					{
					  if (this.readyState == 4 && this.status == 200) 
					  {
						 table = this.responseText;
						document.getElementById("toChange").innerHTML = "<form method='POST' action='postLog.php' id='submitable' name='submitable'><input name='totalNumberVisits' value='"+totalNumberVisits +"'></input><input name='totalNumberInfected' value='"+ totalNumberInfected+"'></input><input name='totalNumberInfecedVisits' value='"+ totalNumberInfecedVisits+"'></input><input name='table' value='"+table+"'/><input type='submit'/></form>" ;
						document.getElementById("submitable").submit ;
					  }
					};
					xmlhttp.open("POST","test.php?categoryVisitorsAndInfected=",true);
					xmlhttp.send();
					
					
				  }
				};
				xmlhttp.open("POST","test.php?getTotInfectedVisits=",true);
				xmlhttp.send();
			  }
			};
			xmlhttp.open("POST","test.php?getTotInfected=",true);
			xmlhttp.send();
		  }
		};
		xmlhttp.open("POST","test.php?getTotVisits=",true);
		xmlhttp.send();
		
			
	}
	else if(Choice == 5)
	{
		
	}
	else if(Choice == 6)
	{
		
	}
	else
	{
		e.preventDefault() ;
	}
	
}