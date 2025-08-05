<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->

<?php 

session_start();

if(!isset($_SESSION['username'])) {

	header("Location:loginuser.php");
	
	exit();
}

?>


<html>
<body>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Main Menu</title>

<style type= "text/css">

@import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');

body {
	background-image: url("bcs350images/coffeetalkbackground.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	text-align: left;
	
	font-family: "Abril Fatface", serif;
	text-align: center;
	font-weight: bold;


#contentwrap {
	border: 8px #cdba95 solid;
	background-color: #7d6355;
	border-radius: 20px;
	padding: 15px;
	width: 325px;
	margin: 20px auto 0px auto;
}

#title {
	font-size: 2.0em;
	border-bottom: 8px #cdba95 solid;
	padding: 10px 0px 10px 0px;
	color: #261e1f;
}

#optiontitle {
	font-size: 2.0em;
	padding: 10px 0px 10px 0px;
	color: #261e1f;
}

#formdiv {
	height: 175px;
	padding-right: 25px;
	color: #261e1f;
}

.userfields {
	font-size: 1.5em;
	margin-top: 20px;
	color: #06f4bb;
}

.optionlist a {
	color: #261e1f;
}

	
a:link {
  background-color: transparent;
  text-decoration: none;
  font-size: 1.5em;
}

a:hover {
  color: white;
  background-color: transparent;
  text-decoration: none;
  font-size: 1.5em;
}

.topnav {
  overflow: hidden;
  background-color: #7d6355;
 
}

.topnav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

}
</style>
</head>

<div class="topnav">
  <a class="active" href="mainmenu.php">Home</a>
  <a href="logoutuser.php">Log Out</a>
  
</div>

<!--Main menu containing the four modules-->

<div id="contentwrap">
	
	<div id="title">
		Main Menu
	</div>
	
	<div id="optiontitle">
		Choose an option: 
	</div>
	
<div id="formdiv">

<div class="optionlist">
  <ul><a href="listgames.php">List Records</a></ul>
  <ul><a href="addgame.php">Add Records</a></ul>
  <ul><a href="searchgames.php">Search Records</a></ul>
  <ul><a href="deletegame.php">Delete Records</a></ul>
		
</div>
			
</div>

</body>
</html>