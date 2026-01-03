<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD']=="POST"){

$name = $student_id = $password = "";
$error = [];


	$student_id=trim($_POST['student_id']);
	$name=trim($_POST['name']);
	$password=trim($_POST['password']);


	if(empty($student_id)){
		$error['student_id'] = "Student id is required";
	}


    if (empty($name)) {
        $error['name'] = "Name is required";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $error['name'] = "Name should contain only letters";
    }

   if (empty($password)){
		$error['password']="Please enter the password";	
	}
	elseif(strlen($password)<8){
		$error['password']="Password must be atleast 8 characters";
	}
	elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)){
		$error['password']="Password must contain atleast 1 special character";
	}

if(empty($error)){
$hashed_password=password_hash($password, PASSWORD_BCRYPT);
// var_dump($hashed_password);

$stmt=$pdo->prepare(
"INSERT INTO students (student_id,full_name,password_hash) VALUES(:student_id, :full_name, :password_hash)");


$stmt->execute([
	':student_id' => $student_id,
    ':full_name' => $name,
    ':password_hash' => $hashed_password

]);
	header("Location: login.php");
	exit();
}

}

?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method="POST">
		<label>Student ID</label><br>
		<input type="text" name="student_id" placeholder="Enter your student id"><br>

		<label>Name</label><br>
		<input type="text" name="name" placeholder="Enter your name"><br>

		<label>Password</label><br>
		<input type="password" name="password" placeholder="Enter your Password"><br>

		<button type="submit">Submit</button>


	</form>
</body>
</html>