<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->


<!--Destroys the session and brings the user back to the log in page-->

<?php 
  session_start();

  destroy_session_and_data();
  
  header("Location: loginuser.php");
  
  exit();
	
  function destroy_session_and_data()
  {
    $_SESSION = array();
    setcookie(session_name(), '', time() - 2592000, '/');
    session_destroy();
  }
?>
