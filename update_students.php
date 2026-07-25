<?php
$conn = new mysqli("localhost","root","","website");
if ($conn->connect_error) {
    die("DB Error");
}

$sql = "UPDATE `student info`
        SET Name=?, Section=?, Department=?, Email=?, Cgpa=?, Address=?
        WHERE `Roll no`=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sissdss",
    $name,        // s
    $roll,        // i
    $section,     // s
    $department,  // s
    $email,       // s
    $cgpa,        // d 
    $address      // s
);


$stmt->execute();

header("Location: index.html?updated=1&section=admin-dashboard");
exit();
