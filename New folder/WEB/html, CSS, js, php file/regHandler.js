


document.getElementById("userRegisterButton").onsubmit = document.getElementById("userRegisterButton").onclick = function(e)
{
	var a,b,c,d ;
	a=b=c=d=0 ;
	var email = document.getElementById("emailReg").value ;
	var username = document.getElementById("usernameReg").value ;
	var password = document.getElementById("passwordReg").value ;
	
	if( email =="" || username =="" || password =="" )
	{
		alert("You have to fill every blank") ;
		e.preventDefault() ;
	}
	
	if(password.length <= 7)
	{
		alert("Password must be more than 7 digits and contain Upercase,Number and a symbol") ;
		e.preventDefault() ;
	}
	
	if(password.length > 7)
	{
		
		for(var i = 0 ; i < password.length ; i++)
		{
			if(password.charAt(i) == "#" || password.charAt(i) == "$" || password.charAt(i) == "@" || password.charAt(i) == "*" || password.charAt(i) == "&")
			{
				a++ ;
				if(a != 0 && b != 0 && d != 0)
				{
					break ;
				}
			}
			else if(password.charAt(i)=="0" || password.charAt(i) == "1" || password.charAt(i) == "2" || password.charAt(i) == "3" || password.charAt(i) == "4" || password.charAt(i) == "5" || password.charAt(i) == "6" || password.charAt(i) == "7" || password.charAt(i) == "8" || password.charAt(i) == "9" )
			{
				b++ ;
				if(a != 0 && b != 0 && d != 0)
				{
					break ;
				}
			}
			else if(password.charAt(i) == "A" || password.charAt(i) == "B" || password.charAt(i) == "C" || password.charAt(i) == "D" || password.charAt(i) == "E" || password.charAt(i) == "F" || password.charAt(i) == "H" || password.charAt(i) == "I" || password.charAt(i) == "J" || password.charAt(i) == "K" || password.charAt(i) == "L" || password.charAt(i) == "M" || password.charAt(i) == "N" || password.charAt(i) == "O" || password.charAt(i) == "P" || password.charAt(i) == "Q" || password.charAt(i) == "R" || password.charAt(i) == "S" || password.charAt(i) == "T" || password.charAt(i) == "U" || password.charAt(i) == "V" || password.charAt(i) == "W" || password.charAt(i) == "X" || password.charAt(i) == "Y" || password.charAt(i) == "Z" )
			{
				d++ ;
				if(a != 0 && b != 0 && d != 0)
				{
					break ;
				}
			}
			else
			{
				c++ ;
			}
		}
		
		if(a == 0 || b == 0 || d == 0)
		{
			alert("Password must contain Upercase,Number and a symbol") ;
			e.preventDefault() ;
		}
		else
		{
			
	
			var xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function()
			{
				if (this.readyState == 4 && this.status == 200)
				{
					alert("User Managed to Register Successfully");
					console.log(this.responseText);
				}
			};
			
			xmlhttp.open("POST","test.php?register=&username="+username+"&password="+password+"&email="+email,true);
			xmlhttp.send();
		}
	}
	
	
	
};


document.getElementById("userLogInButton").onsubmit = document.getElementById("userLogInButton").onclick = function(e)
{
	
	var username = document.getElementById("unameLog").value ;
	var password = document.getElementById("passLog").value ; 
		
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.onreadystatechange = function()
	{
		if (this.readyState == 4 && this.status == 200)
		{
			var response = xmlhttp.responseText ;
			if(response == username+password)
			{
				
			}
			else
			{
				document.getElementById("txtHint").innerHTML = " Wrong password " ;
				
				e.preventDefault();
			}
		}
	};
			
	xmlhttp.open("POST","test.php?getUserCreds=&username="+username+"&password="+password,true);
	xmlhttp.send();
	
	
};

