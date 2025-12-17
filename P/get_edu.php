<?php
// Set content type to JSON
header('Content-Type: application/json');

// Include database connection
include 'db/db_conn.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);

    // Get education data
    $sql = "SELECT * FROM education WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Return education data as JSON
        $education = $result->fetch_assoc();
        echo json_encode($education);
    } else {
        // Return error if education not found or query failed
        echo json_encode(['error' => 'Education not found or database error']);
    }
} else {
    // Return error if ID is not provided
    echo json_encode(['error' => 'ID is required']);
}

// Close connection
$conn->close();
?>