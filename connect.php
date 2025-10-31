<?php
$host = 'sql305.infinityfree.com'; // MySQL Host
$user = 'if0_38893454'; // MySQL Username
$pass = 'mKR8EtWRjFv2ZLE'; // MySQL Password
$db = 'if0_38893454_login'; // MySQL Database Name

// Establish connection
$conn = new mysqli($host, $user, $pass, $db);

// Check if the connection is successful
if ($conn->connect_error) {
    echo "Failed to connect to DB: " . $conn->connect_error;
}
?>