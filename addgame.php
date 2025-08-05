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
<body>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Games</title>
</head>


<style type= "text/css">

@import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');

body {
	background-image: url("bcs350images/Neon_Gaming_Background.png");
	background-repeat: no-repeat;
	background-size: cover;
	text-align: left;
	
	font-family: "Abril Fatface", serif;
	text-align: center;
	font-weight: bold;


#contentwrap {
	border: 8px #06f4bb solid;
	background-color: #340c3c;
	border-radius: 20px;
	padding: 15px;
	width: 700px;
	margin: 20px auto 0px auto;
}

#title {
	font-size: 2.0em;
	border-bottom: 8px #fb4cfb solid;
	padding: 10px 0px 10px 0px;
	color: #06f4bb;
}

#formdiv {
	height: 510px;
	padding-top: 10px;
}

.gameform {
	font-size: 1.5em;
	margin-top: 20px;
	color: #06f4bb;
}

	
a:hover {
  color: white;
  background-color: transparent;
  text-decoration: none;
  margin-bottom: 15px;
}

}


</style>

<div id="contentwrap">
	
	<div id="title">
		Add A New Game
	</div>
	
	<!--Form to add a new game to the cozygames table-->
	
	<div id="formdiv">

		<form method="post" action="addgame.php">
		
			<div class="gameform">Game Title</div>
			<input type="text" name="title" size="30" />
		
			<div class="gameform">Publisher</div>
			<input type="text" size="25" name="publisher"/>
			
			<div class="gameform">Platform</div>
			<input type="text" size="25" name="platform"/>
			
			<div class="gameform">Genre</div>
			<input type="text" size="25" name="genre"/>
			
			<div class="gameform">Price</div>
			<input type="text" size="20" name="price"/>
			
			<div style="margin-top: 15px;">
				<input type="submit" style="border-radius: 15px; font-family: Abril Fatface;, serif>";
				 value="Add New Game"/>
			</div>
			

		</form>

	<div id="output" style = "margin-top: 35px;"></div>

<!--Link for going back to the main menu-->  

	<a href="mainmenu.php"><br>Back to Main Menu</br></a>
	
	<!--PHP code for adding a new game into the table-->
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

	 if(isset($_POST['title'])   &&
      isset($_POST['publisher'])    &&
      isset($_POST['platform']) &&
      isset($_POST['genre'])     &&
      isset($_POST['price']))
  {
    $title = $_POST['title'];
    $publisher = $_POST['publisher'];
    $platform = $_POST['platform'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM cozygames WHERE title = :title');
    $stmt->bindParam(':title', $title); 
    $stmt->execute();
    
    if ($stmt->fetchColumn() > 0) {
    	
    	echo '<p style="color: white; font-size: 1.2em; margin-top: 10px;">Error: A game with the title "' . htmlspecialchars($title). '" already exists in the table</p>';
    
    }
    
    else {
    
      $stmt = $pdo->prepare('INSERT INTO cozygames (title, publisher, platform, genre, price) VALUES(:title, :publisher, :platform, :genre, :price)');
    
      $stmt->bindParam(':title', $title); 
      $stmt->bindParam(':publisher', $publisher); 
      $stmt->bindParam(':platform', $platform); 
      $stmt->bindParam(':genre', $genre);
      $stmt->bindParam(':price', $price);
    
      $stmt->execute([$title, $publisher, $platform, $genre, $price]);

	echo '<p style="color: white; font-size: 1.2em; margin-top: 10px;">New game added to the table</p>';

    }
  
  }

	$pdo = null;
	
	?>

</body>
<html>