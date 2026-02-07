
document.getElementById("message").onsubmit = function(e)
{
	if(document.getElementById("number").value > 0)
	{
		
	}
	else
	{
		document.getElementById("message").innerHTML += "<p>You have to enter a positive Integer</p>" ;
		e.preventDefault() ;
	}
};


/*
document.getElementById("message").onload = function change(e)
{
	alert("i work");

	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function() 
	{
		if (this.readyState == 4 && this.status == 200) 
		{
			document.getElementById("message").innerHTML = this.responseText;
			document.getElementById("message").innerHTML += "<input type='number'></input>" ;
		}
	};
		
	xmlhttp.open("POST","test.php?placeChoice20=",true);
	xmlhttp.send();
	
	e.preventDefault() ;
};


document.getElementById("line").onsubmit = function addVisit(val1,val2,line,val4,val3,val5)
{
	if(confirm('Upload your Visit on Place?'))
	{
		document.getElementById('message').innerHTML = '<form action=uploadYourVisit.php  method="POST" id='+val1+' name='+val2+'><input value='+line+'  name='+val4+' /><input type='+val3+' id='+val5+'/></form> ';
		document.getElementById(val4).submit() ;
	}
	else
	{
		document.getElementById('message').innerHTML = '<p>You pressed Cancel, another place will be poping soon</br> as long as you are in less than 20 metres radius</p></br>' ;
	}
};
*/