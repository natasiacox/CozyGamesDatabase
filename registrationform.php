<!--Natasia Cox-->
<!--BCS 350-->
<!--Capstone Project-->
<!--"I certify that this submission is my own original work"-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Users</title>

<script src='validatefunctions.js'></script>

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

}

#contentwrap {
	border: 8px #06f4bb solid;
	background-color: #340c3c;
	border-radius: 20px;
	padding: 15px;
	width: 700px;
	margin: 50px auto 0px auto;
}

#title {
	font-size: 2.0em;
	border-bottom: 8px #fb4cfb solid;
	padding: 10px 0px 10px 0px;
	color: #06f4bb;
}

#formdiv {
	height: 450px;
	padding-top: 10px;
}

.userfields {
	font-size: 1.5em;
	margin-top: 20px;
	color: #06f4bb;
}

#signin a {
	color: #06f4bb;
}

a:link {
  color: white;
  background-color: transparent;
  text-decoration: none;
  font-size: 1.5em;
}

}


</style>
 
</head>

<body>

<div id="contentwrap">
	
	<div id="title">
		Register As A New User
	</div>
	
	<!--Registration form to register a new user-->
	
	<div id="formdiv">

		<form method="post" action="registeruser.php" onSubmit="return validate(this)">
		
			<div class="userfields">Email</div>
			<input type="text" size="30" name="email"/>
			
			<div class="userfields">Username</div>
			<input type="text" name="username" size="30"/>
			
			<div class="userfields">Password</div>
			<input type="password" size="30" name="password"/>
			
			<div class="userfields"> Confirm Password</div>
			<input type="password" size="30" name="confirmpassword"/>
			
			<div style="margin-top: 15px;">
				<input type="submit"  value="Register" style="border-radius: 15px; font-family: Abril Fatface;, serif"/>
			</div>
			
		</form>
		
<!--Link for the user to sign in if they are already registered-->

<div id="signin">
	<a href="loginuser.php">Sign In</a>
</div>

</div>
	

</body>

</html>
	