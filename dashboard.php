<?php
session_start();

if(!isset($_SESSION['logged_in'])){
	header("Location: login.php");
	exit();
}
$theme=$_COOKIE['theme'] ?? 'light';

if($theme =='dark'){
	$bgColor='black';
	$textColor='white';

}
else{
	$bgColor='white';
	$textColor='black';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
	  <style>
        body {
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            font-size: 25px;
        }
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: <?php echo $textColor; ?>;


        }
        *{
        	text-align: center;
        }
        h2{
        	color: deepskyblue;
        }
    </style>
</head>
<body>

	<h2> Welcome, <?php echo $_SESSION['student_name']; ?>!</h2>

	<p>This is your student dashboard</p>

	<nav>
		<a href="preference.php">Theme Preference</a>
		<a href="logout.php">Logout</a>

	</nav>
	
</body>
</html>