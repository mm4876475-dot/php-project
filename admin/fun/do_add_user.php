<?php

include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$genderId = $_POST['gender'];
$prId = $_POST['pr'];

$stmt = $conn -> prepare("INSERT INTO users(username, password, email, gender, pr) VALUES (?, ?, ?, ?, ?)");
$stmt -> bind_param("sssss", $username,$password, $email, $genderId, $prId);
$stmt -> execute();
$newId = $stmt -> insert_id;

$stmt = $conn -> prepare("SELECT name FROM gender WHERE id=?");
$stmt -> bind_param("i", $genderId);
$stmt -> execute();
$result = $stmt -> get_result();
$row = $result -> fetch_assoc();
$gender = $row['name'];

$stmt = $conn -> prepare("SELECT name FROM pr WHERE id=?");
$stmt -> bind_param("i", $prId);
$stmt -> execute();
$result = $stmt -> get_result();
$row = $result -> fetch_assoc();
$pr = $row['name'];

$response = [
    'id' => $newId,
    'gender' => $gender,
    'pr' => $pr
];

echo json_encode($response);