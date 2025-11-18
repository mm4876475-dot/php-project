<?php

include "connect.php";

$id = $_GET["id"];

$stmt = $conn -> prepare("DELETE FROM contactmsgs WHERE id=?");
$stmt -> bind_param("i", $id);
$stmt -> execute();

header("location:../messages.php");
exit;