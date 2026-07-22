<?php
require_once "../config/database.php";

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$gender = $_POST['gender']?? "";
$skills = $_POST['skills'] ?? [];
$city = $_POST['city'];
$dob = $_POST['dob'];


// Validation

if(empty($name) || empty($email) || empty($gender) || empty($skills) || empty($city) || empty($dob)){
    header("Location:add_student.php?msg=ALl fields are compulsopry");
    exit;
}

// Email validation

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    header("Location:add_student.php?msg=Email not valid");
    exit;
}

// Duplicate Email

$check = $conn->prepare("SELECT id FROM students WHERE email = ?");

$check->bind_param("s", $email);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){
    header("Location:add_student.php?msg=Email already exists");
    exit;
}

// Converting array to string
$skills = implode(",",$skills);

$stmt = $conn->prepare("INSERT INTO students (name,email,gender,skills,city,dob)VALUES(?,?,?,?,?,?)");

$stmt->bind_param("ssssss",$name,$email,$gender,$skills,$city,$dob);

if($stmt->execute()){
    header("Location:view_students.php");
    exit;
}else{
    echo "Insert failed";
}
?>