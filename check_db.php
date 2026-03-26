<?php
require_once 'db.php';

echo "<h2>Database Diagnostic Check</h2>";

// Check if database file exists
$db_file = __DIR__ . '/hoperoots.db';
if (file_exists($db_file)) {
    echo "<p style='color: green;'><strong>✓ Database file exists:</strong> " . $db_file . "</p>";
    echo "<p><strong>File size:</strong> " . filesize($db_file) . " bytes</p>";
} else {
    echo "<p style='color: red;'><strong>✗ Database file NOT found:</strong> " . $db_file . "</p>";
}

echo "<hr>";

// Check tables and row counts
echo "<h3>Tables in Database:</h3>";

try {
    // Check donations
    $count = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    echo "<p><strong>Donations table:</strong> " . $count . " records</p>";
    
    if ($count > 0) {
        $stmt = $pdo->query("SELECT * FROM donations LIMIT 5");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Amount</th><th>Date</th></tr>";
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>$" . $row['amount'] . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    
    // Check volunteers
    $count = $pdo->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
    echo "<p><strong>Volunteers table:</strong> " . $count . " records</p>";
    
    echo "<hr>";
    
    // Check contacts
    $count = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    echo "<p><strong>Contacts table:</strong> " . $count . " records</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.html'>Back to Home</a></p>";
?>
