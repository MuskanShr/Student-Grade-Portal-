<?php
include 'db.php';

session_start();

if($_SERVER['REQUEST_METHOD']=="POST"){

	$student_id=$_POST['student_id'];
	$password=$_POST['password'];

	$stmt=$pdo->prepare(
		"SELECT password_hash, full_name FROM students WHERE student_id=?"
	);

	$stmt->execute([$student_id]);
	
	$student = $stmt->fetch();

	if($student && password_verify($password, $student['password_hash'])){
	
			$_SESSION['logged_in'] = true;
      $_SESSION['student_name'] = $student['full_name'];
      header("Location: dashboard.php");
      exit();
	}

  echo "Invalid login details";
}
?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
</head>
<body>
	<form method="POST">
		<label>Student ID</label><br>
		<input type="text" name="student_id"><br>

		<label>Password</label><br>
		<input type="password" name="password"><br>

		<button type="submit">Login</button>

	</form>
</body>
</html>