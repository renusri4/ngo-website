<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM donations");

echo "<h2>Donations List</h2>";

if ($stmt->rowCount() == 0) {
    echo "No data found";
} else {
    while ($row = $stmt->fetch()) {
        echo "<b>Name:</b> " . $row['first_name'] . " " . $row['last_name'] . "<br>";
        echo "<b>Email:</b> " . $row['email'] . "<br>";
        echo "<b>Amount:</b> " . $row['amount'] . "<br>";
        echo "<hr>";
    }
}
?>