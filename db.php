<?php
// Database configuration for MySQL
$host = 'localhost';
$db_name = 'hoperoots_db';
$db_user = 'root';
$db_password = '';

// Create database connection
try {
    $pdo = new PDO("mysql:host=$host", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name");
    
    // Select the database
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create tables if they don't exist
$create_donations_table = "
CREATE TABLE IF NOT EXISTS donations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    amount REAL NOT NULL,
    cause TEXT,
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

$create_volunteers_table = "
CREATE TABLE IF NOT EXISTS volunteers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT,
    age INTEGER,
    location TEXT,
    availability TEXT NOT NULL,
    skills TEXT NOT NULL,
    experience TEXT,
    motivation TEXT NOT NULL,
    hear_about TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

$create_contacts_table = "
CREATE TABLE IF NOT EXISTS contacts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email TEXT NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

try {
    $pdo->exec($create_donations_table);
    $pdo->exec($create_volunteers_table);
    $pdo->exec($create_contacts_table);
} catch(PDOException $e) {
    die("Table creation failed: " . $e->getMessage());
}

// Insert sample/test data if tables are empty
try {
    // Check if donations table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    if ($count == 0) {
        $sample_donations = [
            ['John', 'Doe', 'john@example.com', '555-0101', 500, 'Education', 'Great cause!'],
            ['Jane', 'Smith', 'jane@example.com', '555-0102', 1000, 'Healthcare', 'Happy to help'],
            ['Michael', 'Brown', 'michael@example.com', '555-0103', 250, 'Environment', 'Saving our planet'],
            ['Sarah', 'Johnson', 'sarah@example.com', '555-0104', 750, 'Poverty', 'Making a difference']
        ];

        $stmt = $pdo->prepare("INSERT INTO donations (first_name, last_name, email, phone, amount, cause, message) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_donations as $donation) {
            $stmt->execute($donation);
        }
    }

    // Check if volunteers table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
    if ($count == 0) {
        $sample_volunteers = [
            ['Emma', 'Wilson', 'emma@example.com', '555-0201', 28, 'New York', 'Weekends', 'Teaching, Tutoring', '2 years', 'Love helping students', 'Friend'],
            ['David', 'Miller', 'david@example.com', '555-0202', 35, 'Los Angeles', 'Weekdays', 'Medical, Nursing', '10 years', 'Want to serve community', 'Website'],
            ['Lisa', 'Taylor', 'lisa@example.com', '555-0203', 22, 'Chicago', 'Flexible', 'Social Media, Writing', '1 year', 'Passionate about causes', 'Social Media']
        ];

        $stmt = $pdo->prepare("INSERT INTO volunteers (first_name, last_name, email, phone, age, location, availability, skills, experience, motivation, hear_about) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_volunteers as $volunteer) {
            $stmt->execute($volunteer);
        }
    }

    // Check if contacts table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    if ($count == 0) {
        $sample_contacts = [
            ['Robert', 'Anderson', 'robert@example.com', 'Partnership Inquiry', 'Interested in collaboration'],
            ['Patricia', 'Thomas', 'patricia@example.com', 'Feedback', 'Your website is amazing!'],
            ['James', 'Moore', 'james@example.com', 'Support Request', 'Need help with donation']
        ];

        $stmt = $pdo->prepare("INSERT INTO contacts (first_name, last_name, email, subject, message) 
                              VALUES (?, ?, ?, ?, ?)");
        foreach ($sample_contacts as $contact) {
            $stmt->execute($contact);
        }
    }
} catch(PDOException $e) {
    die("Sample data insertion failed: " . $e->getMessage());
}
?>