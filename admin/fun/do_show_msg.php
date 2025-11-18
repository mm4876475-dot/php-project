<?php

include "connect.php";

$msg_id = $_POST["msg_id"];

// fetches the button's message and client's name from the database
$stmt = $conn -> prepare("SELECT name, msg FROM contactmsgs WHERE id = ?");
$stmt -> bind_param("i", $msg_id);
$stmt -> execute();
$result = $stmt -> get_result();
$msg = $result -> fetch_assoc();

// updates message status in the database to read
$stmt = $conn -> prepare(query: "UPDATE contactmsgs SET status = 1 WHERE id = ?");
$stmt -> bind_param("i", $msg_id);
$stmt -> execute();

// counts number of unread messages for display in the dashboard header
$stmt = $conn -> prepare("SELECT COUNT(*) AS unread_msgs FROM contactmsgs WHERE status = 0");
$stmt -> execute();
$result = $stmt -> get_result();
$row = $result -> fetch_assoc();

$response = [
    'msg' => $msg['msg'],
    'name' => $msg['name'],
    'unreadMsgs' => $row['unread_msgs']
];

echo json_encode($response);