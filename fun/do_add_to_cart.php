<?php

session_start();
include "../admin/fun/connect.php";

if ( !isset($_SESSION['login']) ) { // customer isn't logged in
    $_SESSION['return_to'] = "do_add_to_cart";
    $_SESSION['pro_id'] = $_GET["pro_id"];
    header("location:../login.php");
    exit;
}
 
if ( isset($_GET["pro_id"]) ) { // customer was already logged in
    $pro_id = $_GET["pro_id"];

} else { // customer has been redirected here after logging in successfully
    $pro_id = $_SESSION['pro_id'];
    unset($_SESSION['pro_id']);
}

$user_id = $_SESSION["login"];

$select = "SELECT * FROM cart WHERE user_id = '$user_id' AND pro_id = '$pro_id'";

$result = mysqli_query($conn, $select);

$num = $result -> num_rows;

$pro = $result -> fetch_assoc();

if ($num > 0) { // product is already in cart
    $q = $pro['quantity'] + 1;
    $id = $pro['id'];

    $stmt = $conn -> prepare(query: "UPDATE cart SET quantity=? WHERE id = ?");

    $stmt -> bind_param("ii", $q, $id);

    $stmt -> execute();

} else { // adding product to cart database
    $q = 1;

    $stmt = $conn -> prepare("INSERT INTO cart (user_id, pro_id, quantity) VALUES (?, ?, ?)");

    $stmt -> bind_param("iii", $user_id, $pro_id , $q);

    $stmt -> execute();

}

header("location:../cart.php");