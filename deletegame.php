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
    <title>Delete Games</title>
    
<style>
@import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');

table, th, td {
  border: 1px solid black;
  text-align: center; 
}

body {

	background-image: url("bcs350images/negative-space-abstract-soft-gradient-background.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	
	a:hover {
	
	color: black;
	
	}
	
}
	
#deletetitle {
	font-family: "Abril Fatface", serif;
	font-size: 2.5em;
	}
	
</style>

</head>

<body>

<div id="deletetitle">Delete A Game</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<script type="text/javascript">

// This function is used to ask the user if they wish to delete a specific record from the table

function confirmDelete() {

	return confirm("Do you want to delete this record?");
}

</script>

<?php

// Connecting to the database using PDO

require_once 'dblogin.php';

  try
  {
    $pdo = new PDO($attr, $user, $pass, $opts);

  }
  catch (PDOException $e)
  {
  
    throw new PDOException($e->getMessage(), (int)$e->getCode());
  }
  
  // Implements the deletion of a record in the table
  
  if (isset($_POST['deletegame'])) 
  {
    $deletegameid = htmlentities($_POST['titledelete']);
		
	$stmt = $pdo->prepare("DELETE FROM cozygames WHERE gameid = :gameid"); 
	
	$stmt->bindValue(':gameid', $deletegameid, PDO::PARAM_INT);	
	
	if ($stmt->execute()) {
	
		echo "The game with ID " . htmlspecialchars($deletegameid) . " was successfully deleted.<br>";
	}
	
	
	else {
	
		echo "Game was not deleted.";
	
	}
	
	}
	
 // Selects and prints all the records in the table with a corresponding delete button
  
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
         <td> <form action="deletegame.php" method="post">
  			 	<input type="hidden" name="titledelete" value="'. $gameid. '">
  				<input type="submit" name="deletegame" value="Delete Record" onClick="return confirmDelete();" id="delete">
  			</form>
  		</td>
     </tr>';  

     }
     
     echo "</table>";
    
   
  
//}
   
// Close the connection to the database
  		
$pdo = null;

?>

<a href="mainmenu.php"><br>Back to Main Menu</br></a>

</body>
</html>
