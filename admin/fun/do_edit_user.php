<?php
// echo "<pre>";
// print_r($_POST);

include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$pr = $_POST['pr'];
$id = $_GET['id'];

$stmt = $conn -> prepare(query: "UPDATE users SET username=?, password=?, email=?, gender=?, pr=? WHERE id = ?");

$stmt -> bind_param("sssiii", $username,$password, $email, $gender, $pr, $id);

$stmt -> execute();

header("location:../users.php");
exit;