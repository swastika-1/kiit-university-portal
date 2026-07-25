<?php
$conn = new mysqli("localhost", "root", "", "website");
if ($conn->connect_error) die("DB Error");

// STEP 1: If roll number is passed via GET (fetch student)
if (isset($_GET['roll'])) {

    $roll = $_GET['roll'];

    $sql = "SELECT * FROM `student info` WHERE `Roll no` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $roll);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("No student found with this Roll Number");
    }

    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
body{font-family:Arial;padding:40px;background:#f8fafc}
form{background:white;padding:30px;border-radius:10px;width:500px}
input,textarea{width:100%;padding:10px;margin-bottom:15px}
button{background:#16a34a;color:white;padding:10px;border:none;border-radius:5px}
</style>
</head>
<body>

<h2>Edit Student Details</h2>

<form method="POST" action="edit_students.php">

<input type="hidden" name="roll" value="<?php echo $row['Roll no']; ?>">

<label>Name</label>
<input name="name" value="<?php echo $row['Name']; ?>" required>

<label>Section</label>
<input name="section" value="<?php echo $row['Section']; ?>">

<label>Department</label>
<input name="department" value="<?php echo $row['Department']; ?>">

<label>Email</label>
<input name="email" value="<?php echo $row['Email']; ?>">

<label>CGPA</label>
<input name="cgpa" value="<?php echo $row['Cgpa']; ?>">

<label>Address</label>
<textarea name="address"><?php echo $row['Address']; ?></textarea>

<button type="submit" name="update">Update Student</button>

</form>

</body>
</html>

<?php
// STEP 2: If update button clicked
if (isset($_POST['update'])) {

    $sql = "UPDATE `student info`
            SET Name=?, Section=?, Department=?, Email=?, Cgpa=?, Address=?
            WHERE `Roll no`=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssi",
        $_POST['name'],
        $_POST['section'],
        $_POST['department'],
        $_POST['email'],
        $_POST['cgpa'],
        $_POST['address'],
        $_POST['roll']
    );

    if ($stmt->execute()) {
        header("Location: index.html?updated=1&section=admin-dashboard");
        exit();
    } else {
        echo "Update Failed";
    }
}
?>
