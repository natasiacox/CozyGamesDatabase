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
    <title>Search Games</title>
    
<style>
@import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');
	table, th, td {
    border: 1px solid black;
}

body {
	background-image: url("bcs350images/blurred-pink-tones-background.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	text-align: left;
	
#searchtitle {
	font-family: "Abril Fatface", serif;
	font-size: 2.5em;
}

	
	a:hover {
		color: white;
	}
	
	}
</style>
</head>

<body>

<div id="searchtitle">Search For Games</div>

<!--Form to search for a game based on the criteria-->

<form method="post" action="searchgames.php">

<br>
 <label for="search_box">Choose a field to search for:</label>
 <select name="gamerecords" id="gamerecords" required>
 	<option value="gameid">Game ID</option>
	<option value="title">Title</option>
	<option value="publisher">Publisher</option>
	<option value="platform">Platform</option>
	<option value="genre">Genre</option>
	<option value="price">Price</option>
</select>
</br>

<br><label for="valuesearch">Enter a value to search for:</label> <input type="text" name="valuesearch" id="valuesearch" required></br>

<br><input type="submit" value="Search Record"></br>
</form>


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

	// Checking if the drop-down choices and search box values are set

	if (isset($_POST['gamerecords']) && isset($_POST['valuesearch'])) {
	
		$gameoptions = htmlentities($_POST['gamerecords']);

		$searchvalue = htmlentities($_POST['valuesearch']);
		
		// Validating each column choice
		
		$gamechoices = ($gameoptions == 'gameid'|| $gameoptions == 'title' || $gameoptions == 'publisher' || $gameoptions == 'platform' || $gameoptions == 'genre' || $gameoptions == 'price'|| $gameoptions == 'all'); 
		
		if (!$gamechoices) {
		
			echo "Invalid column choice!";
		}
		
		else {
		
			if ($gameoptions == 'all') {
			
			$stmt = $pdo->prepare("SELECT * FROM cozygames WHERE gameid LIKE :searchvalue
			
				OR title LIKE :searchvalue
				OR publisher LIKE :searchvalue
				OR platform LIKE :searchvalue
				OR genre LIKE :searchvalue
				OR price LIKE :searchvalue
				");
			
			}	
	
		// Execute the prepared statement and return the amount of matching records
		
		else {
		
			$stmt = $pdo->prepare("SELECT * FROM cozygames WHERE $gameoptions LIKE :searchvalue"); 
			
		}
		
			$stmt->bindValue(':searchvalue', '%' . $searchvalue . '%');	
		
			$stmt->execute();
		
			$count = $stmt->rowCount();
		
			echo "<br>$count record(s) were found.</br><br>";
					
		
	// If the number of records found is greater than 0, print the table with the record(s) found
	
	if ($count > 0) {
	
    echo "<table class=center><tr><th>Game ID</th><th>Title</th><th>Publisher</th><th>Platform</th><th>Genre</th><th>Price</th></tr>";

	while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
	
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
     
   }
   
   else {
  
	 echo "<br>No record was found.</br>";
  	
  }
  	
}

}

// Close the connection to the database
  		
$pdo = null;

?>

<a href="mainmenu.php"><br>Back to Main Menu</br></a>

</body>
</html>
