<?php
$conn = new mysqli("localhost","root","","website");
$result = $conn->query("SELECT * FROM `student info`");
?>

<!DOCTYPE html>
<html>
<body>
<table>
<tr>
<th>Name</th><th>Roll</th><th>Section</th><th>Department</th>
<th>Email</th><th>CGPA</th><th>Address</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['Name'] ?></td>
<td><?= $row['Roll no'] ?></td>
<td><?= $row['Section'] ?></td>
<td><?= $row['Department'] ?></td>
<td><?= $row['Email'] ?></td>
<td><?= $row['Cgpa'] ?></td>
<td><?= $row['Address'] ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
