<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->

<html>
<body>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Log In</title>


<style type= "text/css">

@import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap');

body {
	background-image: url("bcs350images/nintendobackground.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	text-align: left;
	font-family: "Abril Fatface", serif;
	text-align: center;
	font-weight: bold;

#databasetitle {
	font-size: 2.0em;
	margin: 20px auto 0px auto;
	padding: 10px 0px 10px 0px;
	color: #47aaa9;
	text-align: center;
}

#contentwrap {
	border: 8px #47aaa9 solid;
	background-color: #fbf6ec;
	border-radius: 20px;
	padding: 15px;
	width: 500px;
	margin: 80px auto 0px auto;
}

#title {
	font-size: 2.0em;
	border-bottom: 8px #d59dc8 solid;
	margin: 30px auto 0px auto;
	padding: 10px 0px 10px 0px;
	color: #47aaa9;
}

#formdiv {
	height: 280px;
	padding-top: 10px;
}

.userfields {
	font-size: 1.5em;
	margin-top: 20px;
	color: #47aaa9;
}

#signup a {
	color: #47aaa9;
}
	
a:link {
  color: #fbb7fb;
  background-color: transparent;
  text-decoration: none;
  font-size: 1.5em;
}

}


</style>

</head>

<!--Form to log in a user to the database-->

<div id="contentwrap">

<div id="databasetitle">Cozy Games Database</div>
	
	<div id="title">
		Log In
	</div>
	
	<div id="formdiv">

		<form method="post" action="loginprocess.php">
		
			<div class="userfields">Username</div>
			<input type="text" name="username" size="30" required/>
			
			<div class="userfields">Password</div>
			<input type="password" size="30" name="password" required/>
			
			<div style="margin-top: 15px;">
				<input type="submit" style="border-radius: 15px; font-family: Abril Fatface;, serif>";
				 value="Log In"/>
			</div>
			
		</form>
		
<!--Link for the user to sign up if they are not registered-->

<div id="signup">
	<a href="registrationform.php">Sign Up</a>
</div>

	</div>
	
</body>
</html>
	