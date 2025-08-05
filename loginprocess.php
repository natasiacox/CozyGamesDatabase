<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->


<!--PHP code to log in a user-->

<?php

 require_once 'dblogin.php';

  try
  {
    $pdo = new PDO($attr, $user, $pass, $opts);
  }
  catch (\PDOException $e)
  {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
  }

	if (isset($_POST['username']) && isset($_POST['password'])) {
	
		$un = htmlentities($_POST['username']);
		$pw = $_POST['password'];
	}
	
	$stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username');
    
    $stmt->bindParam(':username', $un, PDO::PARAM_STR); 
	$stmt->execute();
	
	
	// If the user's password is matched, redirect the user to the main menu
	
	if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
	
		if (password_verify($pw, $row['password'])) {
		
		 session_start();
		 
		 $_SESSION['username'] = $row['username'];
		 
		  header("Location: mainmenu.php");
   	 }
    
    }
    
    // If the user doesn't exist or the username and password are the same, redirect the user to log in again
    
    else {
    
    	echo ("<h2>Invalid username and password</h2>");
    
    	echo ("<p><a href='loginuser.php'>Log In</a></p>");
    }
    

	
?>