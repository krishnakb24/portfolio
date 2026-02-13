<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Initialize response array
$response = [
    'success' => false,
    'message' => ''
];

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate input data
    $name = isset($_POST['name']) ? trim(htmlspecialchars($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim(htmlspecialchars($_POST['email'])) : '';
    $subject = isset($_POST['subject']) ? trim(htmlspecialchars($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? trim(htmlspecialchars($_POST['message'])) : '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // If there are validation errors
    if (!empty($errors)) {
        $response['message'] = implode(', ', $errors);
        echo json_encode($response);
        exit;
    }
    
    // Prepare email
    $to = 'kumarkrishna7999@gmail.com'; // Your primary email
    $cc = 'krishnakb24@iitk.ac.in'; // Your academic email
    
    $email_subject = "Portfolio Contact: " . $subject;
    
    $email_body = "You have received a new message from your portfolio website.\n\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Subject: $subject\n\n";
    $email_body .= "Message:\n$message\n";
    
    // Email headers
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "CC: $cc\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Attempt to send email
    if (mail($to, $email_subject, $email_body, $headers)) {
        $response['success'] = true;
        $response['message'] = 'Thank you for your message! I will get back to you soon.';
        
        // Optional: Log the submission
        $log_entry = date('Y-m-d H:i:s') . " - Message from: $name ($email)\n";
        file_put_contents('contact_log.txt', $log_entry, FILE_APPEND);
        
    } else {
        $response['message'] = 'Sorry, there was an error sending your message. Please try again or email me directly.';
    }
    
} else {
    $response['message'] = 'Invalid request method';
}

// Return JSON response
echo json_encode($response);

// Alternative: Save to database instead of sending email
// Uncomment and configure if you want to store messages in a database
/*
try {
    // Database configuration
    $db_host = 'localhost';
    $db_name = 'portfolio_db';
    $db_user = 'your_username';
    $db_pass = 'your_password';
    
    // Create PDO connection
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Prepare SQL statement
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message, created_at) 
        VALUES (:name, :email, :subject, :message, NOW())
    ");
    
    // Execute with parameters
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);
    
    $response['success'] = true;
    $response['message'] = 'Thank you for your message! I will get back to you soon.';
    
} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
*/
?>
