<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->

<?php 

session_start();

if(!isset($_SESSION['username'])) {

	header("Location: loginuser.php");
	
	exit();
}

?>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Games</title>
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');
table, th, td {
  border: 1px solid black;
  text-align: center;
}

body {
	background-image: url("bcs350images/pastelgradient.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	text-align: left;
	
#listtitle {
	font-family: "Abril Fatface", serif;
	font-size: 2.5em;
}

a:hover {
  color: black;
  background-color: transparent;
}

.center {
  margin-left: auto;
  margin-right: auto;
  margin-top: 150px;
  margin-bottom: 50px;
}

}

</style>
</head>

<body>

<div id="listtitle">List of Games</div>

<!--PHP code for listing each game in the table-->

<?php 
  require_once 'dblogin.php';

  try
  {
    $pdo = new PDO($attr, $user, $pass, $opts);
  }
  catch (PDOException $e)
  {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
  }

  $query  = "SELECT * FROM cozygames";
  $result = $pdo->query($query);
  
   echo "<table class=center><tr><th>Game ID</th><th>Title</th><th>Publisher</th><th>Platform</th><th>Genre</th><th>Price</th></tr>";
	
	
  while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
	
		$gameid = htmlspecialchars($row['gameid']);
		$title = htmlspecialchars($row['title']);
		$publisher = htmlspecialchars($row['publisher']);
		$platform = htmlspecialchars($row['platform']);
		$genre = htmlspecialchars($row['genre']);
		$price = htmlspecialchars($row['price']);
	
	
  	echo '<tr>
  		 <td>' . $gameid . '</td> 
         <td>' . $title . '</td> 
       	 <td>' . $publisher .'</td> 
         <td>' . $platform  . '</td> 
         <td>' . $genre . '</td> 
         <td>' . $price . '</td> 
     </tr>';
    
     
     }
     

  echo "</table>";
  
  $pdo = null;
?>

<!--Link to return back to the main menu-->

	<a href="mainmenu.php"><br>Back to Main Menu</br></a>


</body>
</html>
