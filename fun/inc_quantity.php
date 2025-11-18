<?php

include "../admin/fun/connect.php";

$id = $_POST['id'];
$quantity = ((int) $_POST['quantity']) + 1;

$stmt = $conn -> prepare(query: "UPDATE cart SET quantity=? WHERE id = ?");

$stmt -> bind_param("ii", $quantity, $id);

$stmt -> execute();

echo $quantity;