<?php
// Start session
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'auction_platform');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get bid data from POST request
$username = $conn->real_escape_string($_POST['username']);
$item = $conn->real_escape_string($_POST['item']);
$bidAmount = (int)$_POST['bidAmount'];
$currentBid = (int)$_POST['currentBid'];
$timestamp = $conn->real_escape_string($_POST['timestamp']);

// Check if the bid amount is valid
if ($bidAmount > $currentBid) {
    // Update bid in the database
    $sql = "INSERT INTO bids (username, itemName, bidAmount, timestamp) VALUES ('$username', '$item', $bidAmount, '$timestamp')";
    if ($conn->query($sql) === TRUE) {
        echo "Bid placed successfully";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Bid amount must be greater than the current bid.";
}

$conn->close();
?>
