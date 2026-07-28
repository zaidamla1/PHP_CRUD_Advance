<?php
require_once "../config/database.php";

if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid Student Id");
} 

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: view_students.php");
    exit;
}else{
    echo " Failed to delete students";
}

?>