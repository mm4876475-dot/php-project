<?php

include "../admin/fun/connect.php";

$name = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$msg = $_POST["msg"];

$stmt = $conn -> prepare("INSERT INTO contactmsgs (name, email, phone, msg) VALUES (?, ?, ?, ?)");
$stmt -> bind_param("ssis", $name, $email , $phone, $msg);
$stmt -> execute();

echo "Your message has been successfully sent!";