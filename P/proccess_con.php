<?php
// Include database connection
include 'db/db_conn.php';

// Initialize response array
$response = array(
    'status' => 'error',
    'message' => 'An error occurred while processing your message.'
);

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

    // Validate data
    if (empty($name) || empty($email) || empty($message)) {
        $response['message'] = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } else {
        // Store message in database
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

        if ($conn->query($sql) === TRUE) {
            // Redirect back with success message
            header("Location: contact.php?status=success");
            exit();
        } else {
            // If database error occurred
            $response['message'] = 'Database error: ' . $conn->error;
            header("Location: contact.php?status=error&message=" . urlencode($response['message']));
            exit();
        }
    }

    // If there was an error, redirect back with error message
    header("Location: contact.php?status=error&message=" . urlencode($response['message']));
    exit();
}

// If not a POST request, redirect to contact page
header("Location: contact.php");
exit();
?>