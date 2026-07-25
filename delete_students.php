<?php
$conn = new mysqli("localhost","root","","website");
if($conn->connect_error) die("DB Error");

$sql = "DELETE FROM `student info` WHERE `Roll no`=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_POST['roll']);
$stmt->execute();

header("Location: index.html?deleted=1&section=admin-dashboard");
exit();

