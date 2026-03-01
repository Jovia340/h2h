<?php
session_start();
require_once 'babyconnection.php';

$result = $baby_conn->query("
    SELECT b.baby_id, b.first_name, b.surname, b.date_of_birth,
           m.first_name as mother_firstname, m.surname as mother_surname,
           a.district, a.village
    FROM baby b
    JOIN mother m ON b.mother_id = m.mother_id
    JOIN address a ON b.address_id = a.address_id
    ORDER BY b.baby_id DESC
");

echo "<h2>Enrolled Babies</h2>";
echo "<table border='1'>
        <tr>
            <th>Baby ID</th>
            <th>Baby Name</th>
            <th>Date of Birth</th>
            <th>Mother's Name</th>
            <th>District</th>
            <th>Village</th>
        </tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>BABY-" . $row['baby_id'] . "</td>
            <td>" . $row['first_name'] . " " . $row['surname'] . "</td>
            <td>" . $row['date_of_birth'] . "</td>
            <td>" . $row['mother_firstname'] . " " . $row['mother_surname'] . "</td>
            <td>" . $row['district'] . "</td>
            <td>" . $row['village'] . "</td>
          </tr>";
}
echo "</table>";
?>