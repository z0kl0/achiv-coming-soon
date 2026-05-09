<?php
// Tell the browser to expect a JSON response
header('Content-Type: application/json');

// process-email.php

// 1. Database Credentials (loaded from config.php — never committed to git)
require_once __DIR__ . '/config.php';

// 2. Establish the PDO Connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

// 3. Process the Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize the input
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    
    // Check 1: Is it formatted like a real email?
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // Check 2: Does the domain actually have an active mail server? (The DNS Check)
        $domain = substr(strrchr($email, "@"), 1);
        if (!checkdnsrr($domain, 'MX')) {
            echo json_encode(['status' => 'error', 'message' => 'That email domain cannot receive mail. Please check for typos.']);
            exit;
        }

        try {
            // Check 3: Is this email already in our database?
            $checkStmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = :email");
            $checkStmt->execute(['email' => $email]);
            
            if ($checkStmt->rowCount() > 0) {
                echo json_encode(['status' => 'error', 'message' => 'You are already on the list!']);
                exit;
            }

            // Final Step: It's valid and new. Insert it.
            $insertStmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (:email)");
            $insertStmt->execute(['email' => $email]);
            
            echo json_encode(['status' => 'success', 'message' => 'You are on the list! Keep an eye out for the drop.']);
            exit;
            
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'A database error occurred. Please try again.']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
        exit;
    }
} else {
    // Block direct browser access to this file
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}
?>