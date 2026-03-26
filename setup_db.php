<?php
require_once 'db.php';

// Create tables if they don't exist
$tables = [
    "CREATE TABLE IF NOT EXISTS donations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        first_name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        amount DECIMAL(10, 2) NOT NULL,
        cause VARCHAR(255),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS volunteers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        first_name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        age INT,
        location VARCHAR(255),
        availability VARCHAR(255) NOT NULL,
        skills TEXT NOT NULL,
        experience TEXT,
        motivation TEXT NOT NULL,
        hear_about VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS contacts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        first_name VARCHAR(255) NOT NULL,
        last_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

try {
    foreach ($tables as $table) {
        $pdo->exec($table);
    }
    
    // Insert sample data if empty
    $donations_count = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    if ($donations_count == 0) {
        $sample_donations = [
            ['John', 'Doe', 'john@example.com', '555-0101', 500, 'Education', 'Great cause!'],
            ['Jane', 'Smith', 'jane@example.com', '555-0102', 1000, 'Healthcare', 'Happy to help'],
            ['Michael', 'Brown', 'michael@example.com', '555-0103', 250, 'Environment', 'Saving our planet'],
            ['Sarah', 'Johnson', 'sarah@example.com', '555-0104', 750, 'Poverty', 'Making a difference']
        ];

        $stmt = $pdo->prepare("INSERT INTO donations (first_name, last_name, email, phone, amount, cause, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_donations as $donation) {
            $stmt->execute($donation);
        }
    }

    $volunteers_count = $pdo->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
    if ($volunteers_count == 0) {
        $sample_volunteers = [
            ['Emma', 'Wilson', 'emma@example.com', '555-0201', 28, 'New York', 'Weekends', 'Teaching, Tutoring', '2 years', 'Love helping students', 'Friend'],
            ['David', 'Miller', 'david@example.com', '555-0202', 35, 'Los Angeles', 'Weekdays', 'Medical, Nursing', '10 years', 'Want to serve community', 'Website'],
            ['Lisa', 'Taylor', 'lisa@example.com', '555-0203', 22, 'Chicago', 'Flexible', 'Social Media, Writing', '1 year', 'Passionate about causes', 'Social Media']
        ];

        $stmt = $pdo->prepare("INSERT INTO volunteers (first_name, last_name, email, phone, age, location, availability, skills, experience, motivation, hear_about) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_volunteers as $volunteer) {
            $stmt->execute($volunteer);
        }
    }

    $contacts_count = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    if ($contacts_count == 0) {
        $sample_contacts = [
            ['Robert', 'Anderson', 'robert@example.com', 'Partnership Inquiry', 'Interested in collaboration'],
            ['Patricia', 'Thomas', 'patricia@example.com', 'Feedback', 'Your website is amazing!'],
            ['James', 'Moore', 'james@example.com', 'Support Request', 'Need help with donation']
        ];

        $stmt = $pdo->prepare("INSERT INTO contacts (first_name, last_name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        foreach ($sample_contacts as $contact) {
            $stmt->execute($contact);
        }
    }
} catch(PDOException $e) {
    die("Setup error: " . $e->getMessage());
}
?>
