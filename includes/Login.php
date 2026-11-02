<!DOCTYPE html>
<html lang="en">
<head>
	<title>easyCOM | VTM VN | Expeditors</title>

	<link rel="icon" href="css/favicon.ico" type="image/x-icon" />
	<link rel="shortcut icon" href="css/favicon.ico" type="image/x-icon" />
	<link href="css/font-awesome.css" rel="stylesheet"><!-- Font-awesome-CSS -->
	<link href="css/login_form.css" rel='stylesheet' type='text/css'/><!-- style.css -->
	<link href="//fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
<h1><img style="vertical-align:middle;" src="css/vtm.png" /></h1>
<div class="main-agile">
	<div class="content-wthree">
		<div class="circle-w3layouts"></div>
		<h2>Login</h2>
		<FORM action="<?php echo $_SERVER['PHP_SELF'];?>" name="loginform" method="post">
			<div class="inputs-w3ls">
				<i class="fa fa-user" aria-hidden="true"></i>
				<input type="text" name="UserNameEntryField" placeholder="Username" required=""/>
			</div>
			<div class="inputs-w3ls">
				<i class="fa fa-key" aria-hidden="true"></i>
				<input type="password" name="Password" placeholder="Password" required=""/>
			</div>
			<input type="submit" value="LOGIN">
		</form>
	</div>
</div>
</body>
</html>