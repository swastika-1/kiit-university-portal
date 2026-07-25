<?php
$conn = new mysqli("localhost", "root", "", "website");
if ($conn->connect_error) die("DB Error");

// Get data
$name = $_POST['name'];
$roll = $_POST['roll'];
$section = $_POST['semester'];
$department = isset($_POST['department']) 
    ? implode(", ", $_POST['department']) 
    : "";
$email = $_POST['email'];
$cgpa = $_POST['cgpa'];
$address = $_POST['address'];

$sql = "INSERT INTO `student info`
(`Name`, `Roll no`, `Section`, `Department`, `Email`, `Cgpa`, `Address`)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sisssss",
    $name,
    $roll,
    $section,
    $department,
    $email,
    $cgpa,
    $address
);

if ($stmt->execute()) {
    header("Location: index.html?success=1&section=admin-dashboard");
} else {
    echo "Error: Roll number already exists!";
}

$stmt->close();
$conn->close();
?>
