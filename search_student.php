<?php

$conn = new mysqli("localhost","root","","website");

$roll = $_GET['roll'];

$sql = "SELECT * FROM `student info` WHERE `Roll no`='$roll'";

$result = $conn->query($sql);

if($result->num_rows > 0){

$row = $result->fetch_assoc();

echo "<h3>Student Details</h3>";

echo "Name: ".$row['Name']."<br>";
echo "Roll No: ".$row['Roll no']."<br>";
echo "Section: ".$row['Section']."<br>";
echo "Department: ".$row['Department']."<br>";
echo "Email: ".$row['Email']."<br>";
echo "CGPA: ".$row['Cgpa']."<br>";
echo "Address: ".$row['Address']."<br>";

}else{
echo "No student found.";
}

?>