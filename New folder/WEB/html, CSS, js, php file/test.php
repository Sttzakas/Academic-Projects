<?php


session_start() ;

$db_server["host"] = "localhost"; //database server
$db_server["username"] = "root"; // DB username
$db_server["password"] = ""; // DB password
$db_server["database"] = "webdb1";// database name

$mysql_con = mysqli_connect($db_server["host"], $db_server["username"], $db_server["password"], $db_server["database"]);

$mysql_con->query ('SET CHARACTER SET utf8');
$mysql_con->query ('SET COLLATION_CONNECTION=utf8_general_ci');

$_SESSION['mysql_con'] = $mysql_con ;



//user Register

function regUserCreds($mysql_con,$username,$password,$email)
{
	$my_query = "INSERT INTO user(username,password,email) VALUES ('".$username."','".$password."','".$email."');";
	$result=$mysql_con->query($my_query);
}

if(isset($_GET['register']) AND isset($_GET['username']) AND isset($_GET['password']) AND isset($_GET['email']))
{
	regUserCreds($mysql_con,$_GET['username'], $_GET['password'], $_GET['email']);
	$_SESSION['username'] = $_GET['username'] ;
	$_SESSION['password'] = $_GET['password'] ;
	$_SESSION['email'] = $_GET['email'] ;
	$_SESSION['userType'] = "user" ;
}

//user Login

function getUserCreds($mysql_con,$username,$password)
{
	$userFound = false ;
	$my_query = "SELECT username FROM user ;";
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if($row[0] == $username)
		{
			$userFound = true ;
		}
	}
	
	if($userFound)
	{
		$my_query = "SELECT username,password FROM user WHERE username='". $username ."';";
		$result = $mysql_con->query($my_query);
		while($row = $result->fetch_array())
		{
			if($row[1] == $password)
			{
				echo "user authenticated" ;
				echo "<br>";
				return true ;
			}
			else
			{
				echo "wrong password" ;
				echo "<br>";
				return false ;
			}
		}
	}
	else
	{
		echo "user doesnot exist <br>" ;
		return false ;
	}
}

if(isset($_GET['getUserCreds']) AND isset($_GET['username']) AND isset($_GET['password'])) 
{
	$my_query = "SELECT username,password FROM user WHERE username='". $_GET['username'] ."' AND password='". $_GET['password'] ."';";
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		
	}
	else
	{
		while($row = $result->fetch_array())
		{
			echo $row[0].$row[1] ;
		}
	}
	
}


//just some php for MAP As AJAX

if(isset($_GET['searchPOI']) AND isset($_GET['category']))
{
	// addAllPlacesToMap($mysql_con);
	if($_GET['category']=="All")
	{
		$my_query = "SELECT name FROM place ;";
		$result = $mysql_con->query($my_query);
		while($row = $result->fetch_array())
		{
			echo $row[0] . "<br>";
		}
	}
	else
	{
		$my_query = "SELECT name FROM place WHERE category='". $_GET['category'] ."';";
		$result = $mysql_con->query($my_query);
		while($row = $result->fetch_array())
		{
			echo $row[0] . "<br>";
		}
	}
	
	
}

//Add place to map functions due to map problem php creates JS

//function for calculating place Range in metres
function placeInRange($userX, $userY, $PlaceLat, $PlaceLong,$Metres)
{
	$scale=0.0000089 ;
	$meter = $Metres ;
	$range = $scale * $meter ;
	$distance = sqrt(abs($PlaceLat-$userX)*abs($PlaceLat-$userX) + abs($PlaceLong-$userY)*abs($PlaceLong-$userY)) ;
	if($distance <= $range)
	{
		return true ;
	}
	else
	{
		return false ;
	}
	
}

function addAllPlacesToMapBar($mysql_con, $bar )
{
	$today = date("Y-m-d");
	$time = date("h:i:sa") ;
	$sum ;
	$count ;
	$total ;
	$my_query = "SELECT id,latitude,longtitude,name FROM place WHERE name LIKE '%". $bar . "%';" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],5000))
		{
			$id = $row["id"];
			$lat = $row["latitude"] ;
			$lot= $row["longtitude"] ;
			$name = $row["name"];
			
			$my_query1 = "SELECT SUM(number),count(*) FROM place INNER JOIN visit ON visit.place_id=place.id WHERE place.id=$id ;" ;
			$result1 = $mysql_con->query($my_query1);
			while($row1 = $result1->fetch_array())
			{
				$sum =$row1[0] ;
				$count=$row1[1];
			}
			if($count!=0)
			{
				$total = $sum/$count ;
				if($total <33 )
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
					
				}
				elseif($total >=33 && $total <66)
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Orange'); </script>";
				}
				else
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Red'); </script>";
				}
				
			}
			else
			{
				//green
				echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
			}
		}
		
		
	}
}

function addAllPlacesToMapCategory($mysql_con, $bar )
{
	$today = date("Y-m-d");
	$time = date("h:i:sa") ;
	$sum ;
	$count ;
	$total ;
	$my_query = "SELECT id,latitude,longtitude,name FROM place WHERE category LIKE '". $bar . "';" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],5000))
		{
			$id = $row["id"];
			$lat = $row["latitude"] ;
			$lot= $row["longtitude"] ;
			$name = $row["name"];
			
			$my_query1 = "SELECT SUM(number),count(*) FROM place INNER JOIN visit ON visit.place_id=place.id WHERE place.id=$id ;" ;
			$result1 = $mysql_con->query($my_query1);
			while($row1 = $result1->fetch_array())
			{
				$sum =$row1[0] ;
				$count=$row1[1];
			}
			if($count!=0)
			{
				$total = $sum/$count ;
				if($total <33 )
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
					
				}
				elseif($total >=33 && $total <66)
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Orange'); </script>";
				}
				else
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Red'); </script>";
				}
				
			}
			else
			{
				//green
				echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
			}
		}
		
		
	}
}

function addAllPlacesToMap($mysql_con )
{
	$today = date("Y-m-d");
	$time = date("h:i:sa") ;
	$sum ;
	$count ;
	$total ;
	$my_query = "SELECT id,latitude,longtitude,name FROM place ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],5000))
		{
			$id = $row["id"];
			$lat = $row["latitude"] ;
			$lot= $row["longtitude"] ;
			$name = $row["name"];
			
			$my_query1 = "SELECT SUM(number),count(*) FROM place INNER JOIN visit ON visit.place_id=place.id WHERE place.id=$id ;" ;
			$result1 = $mysql_con->query($my_query1);
			while($row1 = $result1->fetch_array())
			{
				$sum =$row1[0] ;
				$count=$row1[1];
			}
			if($count!=0)
			{
				$total = $sum/$count ;
				if($total <33 )
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
					
				}
				elseif($total >=33 && $total <66)
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Orange'); </script>";
				}
				else
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Red'); </script>";
				}
				
			}
			else
			{
				//green
				echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
			}
		}
		
		
	}
}

function addAllPlacesToMap20($mysql_con )
{
	$today = date("Y-m-d");
	$time = date("h:i:sa") ;
	$sum ;
	$count ;
	$total ;
	$my_query = "SELECT id,latitude,longtitude,name FROM place ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],20))
		{
			$id = $row["id"];
			$lat = $row["latitude"] ;
			$lot= $row["longtitude"] ;
			$name = $row["name"];
			
			$my_query1 = "SELECT SUM(number),count(*) FROM place INNER JOIN visit ON visit.place_id=place.id WHERE place.id=$id ;" ;
			$result = $mysql_con->query($my_query1);
			while($row1 = $result->fetch_array())
			{
				$sum =$row1[0] ;
				$count=$row1[1];
			}
			if($count!=0)
			{
				$total = $sum/$count ;
				if($total <33 )
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
					
				}
				elseif($total >=33 && $total <66)
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Orange'); </script>";
				}
				else
				{
					echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Red'); </script>";
				}
				
			}
			else
			{
				//green
				echo "<script> setMarker($lat,$lot, '$name ' + '$total' + ' Green'); </script>";
			}
		}
		
		
	}
}

if(isset($_GET['addVisit']))
{
	$my_query = "SELECT id,latitude,longtitude,name FROM place ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],20))
		{
			$name = $row["name"];
			$id= $row["id"] ;
			echo $id."Separator".$name."nextLine" ;
		}
	}
}

function useraddVisitOnPlace($mysql_con,$userID,$placeID,$num)
{
	$today = date("Y-m-d");
	$time = date("h:i:sa") ;
	
	$my_query = "INSERT INTO visit VALUES ('".$userID."','".$today."','".$time."','".$placeID."','".$num."');" ;
	$result=$mysql_con->query($my_query);
	
}

function dateDifference($date_1 , $date_2 , $differenceFormat = '%a' ) //$date1 = userVisit , $date2 = dayDiagnosed
{
	$datetime1 = date_create($date_1);
	$datetime2 = date_create($date_2);
	$interval = date_diff($datetime1, $datetime2);
	$interval->format($differenceFormat);
	
	return $interval->format($differenceFormat);
}

function setInfected($mysql_con,$username,$day)
{
	$cond=true ;
	$today=date("Y-m-d") ;
	$my_query = "SELECT * FROM infected  INNER JOIN user ON id=user_id WHERE username='". $username ."' ;";
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(dateDifference($row[1] , $day) < 14)
		{
			$cond = false ;
			echo "There is no update because 14 days havenot passed since you got diagnosed <br>" ;
			break ;
		}
	}
	
	if($cond)
	{
		$my_query = "SELECT id FROM user WHERE username='".$username."';" ;
		$result = $mysql_con->query($my_query);
		while($row = $result->fetch_array())
		{	
			$userId=$row[0] ;
		}
		$my_query = "INSERT INTO infected  VALUES ('".$userId."','".$day."');" ;
		$result = $mysql_con->query($my_query);
		echo " You successed in publishing your infection <br>" ;
	}
	
}

if(isset($_GET['setInfected']) AND isset($_GET['setInfectedDay']))
{
	setInfected($mysql_con,$_SESSION['username'],$_GET['setInfectedDay']);
}

function timeDifference($time_1 , $time_2 ) //$time_1 = userVisit , $time_2 = diagnosedVisit
{
	$time1 = strtotime($time_1);  
	$time2 = strtotime($time_2); 
	$diff = ($time1 - $time2)/3600;
	$diff = abs($diff) ;
	
	return $diff ;
	
}

function getList( $place, $date, $time)
{
	echo " <li> $place <br> " ; 
	echo " <label>Time</label> " ;
	echo " <time>$time</time> " ;
	echo " <br> " ;
	echo " <label>Date</label> " ;
	echo "<time>$date</time>" ; 
	echo " <br> " ;
	echo " </li> " ;
}

function contactWithInfected($mysql_con,$username)
{
	$today = date("Y-m-d");
	$counter=0 ;
	$hoursdiff1 = timeDifference("02:00","00:00") ;
	$hoursdiff2 = timeDifference("01:00","23:00") ;
	$cond=true ;
	for($i = 0 ; $i < 7 ; $i++)
	{
		$day = date("Y-m-d", mktime(0, 0, 0, date("m") , date("d")-$i,date("Y"))); //ROLL 1 DAY
		$my_query = "SELECT user_id,day,time,place_id FROM visit INNER JOIN user ON visit.user_id=user.id WHERE username='".$username."' AND visit.day='".$day."';" ;
		$result = $mysql_con->query($my_query);
		if(mysqli_num_rows($result) != 0)
		{
			while($row = $result->fetch_array())
			{	
				$userid[$counter]=$row[0] ;
				$placeId[$counter]=$row[3] ;
				$visitTime[$counter] = $row[2] ;
				$visitDay[$counter] = $row[1] ;
				$counter++ ;
			}
		}
		
	}
	if($counter == 0)
	{
		$cond = true ;
	}
	else
	{
		for($i=0 ; $i < $counter ; $i++)
		{
			
			$my_query = "SELECT visit.time FROM visit INNER JOIN user ON visit.user_id=user.id INNER JOIN infected ON infected.user_id=user.id WHERE DATEDIFF(visit.day,infected.day_diagnosed)<7 AND DATEDIFF(visit.day,infected.day_diagnosed)>-7 AND visit.day='".$visitDay[$i]."' AND visit.user_id!='".$userid[$i]."' AND FORMAT(TIMEDIFF(visit.time, '".$visitTime[$i]."'),'hh')<20000 AND FORMAT(TIMEDIFF(visit.time, '".$visitTime[$i]."'),'hh')>-20000; " ;
			$result = $mysql_con->query($my_query);
			if(mysqli_num_rows($result) > 0)
			{
				while($row = $result->fetch_array())
				{
					echo "</br>" ;
					getList($placeId[$i],$visitDay[$i],$visitTime[$i]) ;
					echo "<h4>Contact </h4><br>" ;
					$cond = false ;
				}
			}
			else
			{
				if($cond == false)
				{
					
				}
				else
				{
					$cond = true ;
				}
			}
		}
	}
	if($cond)
	{
		echo "<br>No possible Contact was found!!!<br>" ;
	}
}

if(isset($_GET['contactWithInfected']) )
{
	contactWithInfected($mysql_con,$_SESSION['username']) ;
}

//asfasgsfrrrrrrrr
function getUserInfectedInfo($mysql_con,$username)
{
	$my_query = "SELECT day_diagnosed FROM infected INNER JOIN user ON infected.user_id=user.id WHERE username='". $username ."'; ";
	$result = $mysql_con->query($my_query);
	echo "<table border='1'>";
	while($row = $result->fetch_array())
	{
	  echo "<tr>";
	  echo "<td>Infected at : " . $row[0] . "</td>\n";
	  echo "</tr>";
	}
	echo "</table>";
	echo "<br>";
}

if(isset($_GET['getUserInfectedInfo']))
{
	getUserInfectedInfo($mysql_con,$_SESSION['username']) ;
}


function getUserInfo($mysql_con,$username)
{
	$my_query = "SELECT place.name,visit.time,visit.day FROM user INNER JOIN visit ON visit.user_id=user.id INNER JOIN place ON place.id=visit.place_id WHERE username='".$username."';" ;
	$result = $mysql_con->query($my_query);
	echo "<table border='1'>";
	while($row = $result->fetch_array())
	{
	  echo "<tr>";
	  echo "<td>Place : " . $row[0] . "</td>";
	  echo "<td>Time : " . $row[1] . "</td>";
	  echo "<td>Day : " . $row[2] . "</td>\n";
	  echo "</tr>";
	 
	}
	echo "</table>";
	echo "<br>";
	
}

if(isset($_GET['getUserInfo']))
{
	getUserInfo($mysql_con,$_SESSION['username']) ;
}

if(isset($_GET['checkHim']) && isset($_GET['username']) && isset($_GET['password']) )
{
	$my_query = "SELECT username,password,email FROM user WHERE username='".$_GET['username']."' AND password='".$_GET['password']."' ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
		{
			echo $row[0].$row[1] ;
		}
}

if(isset($_GET['setUserCreds']) && isset($_GET['username']) && isset($_GET['password']))
{
	echo "new username ".$_GET['username']. " new password " .$_GET['password']. " <br>" ;
	setUserCreds($mysql_con,$_GET['username'],$_GET['password']) ;
}

function setUserCreds($mysql_con,$newUsername,$newPassword)
{
	$my_query = "SELECT id,email FROM user WHERE username='".$newUsername."' ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
		{
			$userId = $row[0] ;
			$userMail = $row[1] ;
		}
		
	$my_query = "DELETE FROM user WHERE id='".$userId."';";
		$result = $mysql_con->query($my_query);
		$my_query = "INSERT INTO user(id,username,password,email) VALUES (".$userId.",'".$newUsername."','".$newPassword."','".$userMail."');";
		$result = $mysql_con->query($my_query);
}

function setUserCreds1($mysql_con,$username,$password,$newUsername,$newPassword)
{
	$userFound = false ;
	$userId = 0;
	$userMail = "" ;
	$my_query = "SELECT id,username,password,email FROM user ;";
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if($row[1] == $username && $row[2]==$password)
		{
			$userId = $row[0] ;
			$userMail = $row[3] ;
			$userFound = true ;
		}
	}
	
	if($userFound)
	{
		$my_query = "DELETE FROM user WHERE id='".$userId."';";
		$result = $mysql_con->query($my_query);
		$my_query = "INSERT INTO user(id,username,password,email) VALUES (".$userId.",'".$newUsername."','".$newPassword."','".$userMail."');";
		$result = $mysql_con->query($my_query);
	}
	else
	{
		echo "Your old credentials doesnot match <br>" ;
		return false ;
	}
}

if(isset($_GET['placeChoice20']))
{
	$my_query = "SELECT id,latitude,longtitude,name FROM place ;" ;
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		if(placeInRange($_SESSION["Latitude"],$_SESSION["Longitude"],$row["latitude"],$row["longtitude"],20))
		{
			$id = $row["id"];
			$lat = $row["latitude"] ;
			$lot= $row["longtitude"] ;
			$name = $row["name"];
			
			echo $id ;
			echo $name ;
		}
		
	}
}



function getTotVisits($mysql_con)
{
	$my_query = "SELECT count(*) FROM visit ;";
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		echo 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			echo $row[0] ;
		}
	}
}

if(isset($_GET['getTotVisits']))
{
	 getTotVisits($_SESSION['mysql_con']) ;
}

function getTotInfected($mysql_con)
{
	$my_query = "SELECT count(*) FROM infected ;";
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		echo 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			echo $row[0] ;
		}
	}
}

if(isset($_GET['getTotInfected']))
{
	 getTotInfected($_SESSION['mysql_con']) ;
}

function getTotInfectedVisits($mysql_con)
{
	$my_query = "SELECT count(*) FROM visit INNER JOIN user ON visit.user_id=user.id INNER JOIN infected ON infected.user_id=user.id WHERE DATEDIFF(visit.day,infected.day_diagnosed)<7 AND DATEDIFF(visit.day,infected.day_diagnosed)>-7;";
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		echo 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			echo $row[0] ;
		}
	}
}

if(isset($_GET['getTotInfectedVisits']))
{
	 getTotInfectedVisits($_SESSION['mysql_con']) ;
}

function getCategoryNumbers($mysql_con)
{
	$count = 0 ;
	$categoryName ;
	$categoryNumber ;
	$categoryInfectedVisitors ;
	$bound ;
	$maxVisitors = 0 ;
	$maxInfectedVisitors = 0 ;
	$top1 = $top2 = 0 ;
	$my_query = "SELECT DISTINCT category FROM place ;";
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		$categoryName[$count] = $row[0] ;
		$count++ ;
	}
	
	
	for($i = 0 ; $i < $count; $i++)
	{
		$my_query = "SELECT SUM(number) FROM visit INNER JOIN place ON visit.place_id=place.id WHERE category='".$categoryName[$i]."';" ;
		$result = $mysql_con->query($my_query);
		if(mysqli_num_rows($result) == 0)
		{
			$categoryNumber[$i] = 0 ;
		}
		else
		{
			while($row = $result->fetch_array())
			{
				$categoryNumber[$i] = $row[0] ;
			}
		}
		
		$my_query = "SELECT count(*) FROM visit INNER JOIN user ON visit.user_id=user.id INNER JOIN infected ON infected.user_id=user.id INNER JOIN place ON place.id=visit.place_id WHERE DATEDIFF(visit.day,infected.day_diagnosed)<7 AND DATEDIFF(visit.day,infected.day_diagnosed)>-7 AND category='".$categoryName[$i]."';" ;
		$result = $mysql_con->query($my_query);
		while($row = $result->fetch_array())
		{
			$categoryInfectedVisitors[$i] = $row[0] ;
		}
		
		if($categoryInfectedVisitors[$i] >= $maxInfectedVisitors)
		{
			$maxInfectedVisitors = $categoryInfectedVisitors[$i];
			$top1 = $categoryName[$i] ;
		}
		
		if($categoryNumber[$i] >= $maxVisitors)
		{
			$maxVisitors = $categoryNumber[$i];
			$top2 = $categoryName[$i] ;
		}
		
		echo "<tr>" ;
		echo "<td>$categoryName[$i] Visitors : " . $categoryNumber[$i] . " Infected Visitors: ".$categoryInfectedVisitors[$i]."</td>\n";
		echo "</tr>" ;
	}
	
	echo "<tr>" ;
	echo "<td>$top2 Had The Most Visitors : " . $maxVisitors . "</td>\n";
	echo "</tr>" ;
	echo "<tr>" ;
	echo "<td>$top1 Had The Most Infected Visitors : ".$maxInfectedVisitors."</td>\n";
	echo "</tr>" ;
	
}

if(isset($_GET['categoryVisitorsAndInfected']))
{
	$maxVisitors = $maxInfectedVisitors = 0 ;
	$topVisitorsCat = $topInfectedVisitorsCat = 0 ;
	$my_query = "SELECT category,SUM(number) FROM place INNER JOIN visit on place.id=visit.place_id GROUP by category;";
	$result = $mysql_con->query($my_query);
	while($row = $result->fetch_array())
	{
		$categoryName = $row[0] ;
		$visitors = $row[1] ;
		
		if($maxVisitors < $visitors)
		{
			$maxVisitors = $visitors ;
			$topVisitorsCat = $categoryName ;
		}
				
		$my_query2 = "SELECT count(*) FROM place INNER JOIN visit on place.id=visit.place_id INNER JOIN user ON user.id=visit.user_id INNER JOIN infected ON infected.user_id=user.id WHERE category='".$categoryName."'GROUP by category; " ;
		$result2 = $mysql_con->query($my_query2);
		if(mysqli_num_rows($result2) == 0)
		{
			$infectedVisitors = 0 ;
		}
		else
		{
				while($row2 = $result2->fetch_array())
				{
					$infectedVisitors = $row2[0] ;
					
					if($maxInfectedVisitors < $infectedVisitors)
					{
						$maxInfectedVisitors = $infectedVisitors ;
						$topInfectedVisitorsCat = $categoryName ;
					}
				}
		}
		
		echo "<tr><td>". $categoryName . "</td><td> Visitors: ".$visitors . "</td><td> infected Visitors: " . $infectedVisitors ."</td></tr>" ;
	}
	echo "<tr><td>". $topVisitorsCat . "</td><td> Visitors: ".$maxVisitors . "</td></tr>" ;
	echo "<tr><td>". $topInfectedVisitorsCat . "</td><td> infected Visitors: " . $maxInfectedVisitors ."</td></tr>" ;
}
	
function getTotVisitPerDay($mysql_con,$day)
{
	$my_query = "SELECT count(*) FROM visit INNER JOIN place ON visit.place_id=place.id WHERE visit.day='".$day."' ;" ;
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		return 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			return $row[0] ;
		}
	}
}

function getTotInfectedVisitPerDay($mysql_con,$day)
{
	$my_query = "SELECT count(*) FROM visit INNER JOIN place ON place.id = visit.place_id INNER JOIN user ON visit.user_id=user.id INNER JOIN infected ON user.id=infected.user_id WHERE visit.day='".$day."';" ;
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		return 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			return $row[0] ;
		}
	}
}

function getTotVisitPerHour($mysql_con,$day,$time1,$time2)
{
	$my_query = "SELECT count(*) FROM visit INNER JOIN user ON visit.user_id=user.id WHERE day='".$day."' AND visit.time>='".$time1.":00' AND visit.time<='".$time2.":00';" ;
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		return 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			return $row[0] ;
		}
	}
}

function getTotInfectedVisitPerHour($mysql_con,$day,$time1,$time2)
{
	$my_query = "SELECT count(DISTINCT(visit.user_id)) FROM visit INNER JOIN user ON visit.user_id=user.id INNER JOIN infected ON infected.user_id=user.id INNER JOIN place ON place.id=visit.place_id WHERE visit.day='".$day."' AND visit.time>='".$time1.":00' AND visit.time<='".$time2.":00';";
	$result = $mysql_con->query($my_query);
	if(mysqli_num_rows($result) == 0)
	{
		return 0 ;
	}
	else
	{
		while($row = $result->fetch_array())
		{
			return $row[0] ;
		}
	}
}
?>