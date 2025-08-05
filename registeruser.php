<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->


<!--PHP code for registering and adding the user to the database-->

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

	 if(isset($_POST['email']) &&
       isset($_POST['username']) &&
       isset($_POST['password']) &&
       isset($_POST['confirmpassword']))
  {
    $email = htmlentities($_POST['email']);
    $username = htmlentities($_POST['username']);
    $password = ($_POST['password']);
    $confirmpassword = ($_POST['confirmpassword']);
    
   $fail = "";
  
   $fail .= validateEmail($email);
   $fail .= validateUsername($username);
   $fail .= validatePassword($password);
   $fail .= validateConfirmPassword($password, $confirmpassword);
  
 
  if ($fail == "")
  
  {
   		$stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
    	$stmt->bindParam(':username', $username); 
    	$stmt->execute();
  	
  	
    	if ($stmt->fetchColumn() > 0) {
    	
    		echo '<h3>Username is already taken. Please enter another one.</h3>';
        	echo '<p><a href="registrationform.php">Click here to go back to registration</a></p>';
    	}
    	
    	else {
    	
    	 $user_password = password_hash($password, PASSWORD_DEFAULT);
    	
    	 $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES(:username, :email, :password)');
    
    	 $stmt->bindParam(':username', $username); 
         $stmt->bindParam(':email', $email); 
         $stmt->bindParam(':password', $user_password); 
   
       if ($stmt->execute()) {
       
       		echo '<br>';
       		echo "You've been successfully registered!";
       		echo '<p><a href="loginuser.php">Log In</a></p>';
       }
       
       else {
       	
     	 echo "User already exists. Try again!";
     	 
     	 echo '<p><a href="registrationform.php">Click here to go back to registration</a></p>';
       
       }
       
       }
	
    }
    	   	
}
    
	$pdo = null;
	
	  // The PHP functions to validate user input of each field in the registration form

     function validateEmail($email)
  {
    if ($email == "") return "Email address was not entered<br>";
      else if (!((strpos($email, ".") > 0) &&
                 (strpos($email, "@") > 0)) ||
                  preg_match("/[^a-zA-Z0-9.@_-]/", $email))
        return "Email address is invalid<br>";
    return "";
  }

  
  function validateUsername($username)
  {
    if ($username == "") return "Username was not entered<br>";
    else if (strlen($username) < 6)
      return "Username must be at least 6 characters<br>";
    else if (preg_match("/[^a-zA-Z0-9_-]/", $username))
      return "Only letters, numbers, - and _ in usernames<br>";
    return "";		
  }
  
  function validatePassword($password)
  {
    if ($password == "") return "Password was not entered<br>";
    else if (strlen($password) < 8)
      return "Passwords must be at least 8 characters<br>";
    else if (!preg_match("/[a-z]/", $password) ||
             !preg_match("/[A-Z]/", $password) ||
             !preg_match("/[0-9]/", $password))
      return "Passwords require 1 each of a-z, A-Z and 0-9<br>";
    return "";
  }
  
  function validateConfirmPassword($password, $confirmpassword)
  {
    if ($confirmpassword === "") return "Confirm password was not entered.\n";
    else if ($confirmpassword !== $password)
		 return "Passwords do not match<br>";
   else return "";
  }
	
	?>