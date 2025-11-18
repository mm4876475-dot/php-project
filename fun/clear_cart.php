<?php

session_start();

$user_id = $_SESSION["login"];

include "../admin/fun/connect.php";

$delete = "DELETE FROM cart WHERE user_id = '$user_id'";

$conn -> query($delete);

header("location:../cart.php");