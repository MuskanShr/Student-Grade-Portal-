<?php
session_start();

if(!isset($_SESSION['logged_in'])){
	header("Location: login.php");
	exit();
}

if ($_SERVER['REQUEST_METHOD']=="POST"){
	$theme=$_POST['theme'];
	setcookie('theme',$theme,time()+86400*30);
	header("Location:dashboard.php");
	exit();
};
$currentTheme=$_COOKIE['theme']?? 'light';

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Theme preference</title>
</head>
<body>
	<form method="POST">
		 <label>
            <input type="radio" name="theme" value="light" <?php if($currentTheme=='light') echo 'checked'; ?>>
            Light Mode
        </label><br>
        <label>
            <input type="radio" name="theme" value="dark" <?php if($currentTheme=='dark') echo 'checked'; ?>>
            Dark Mode
        </label><br><br>
        <button type="submit">Save Preference</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

	</form>

</body>
</html>