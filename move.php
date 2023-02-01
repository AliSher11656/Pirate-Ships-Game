<?php
// Start session
session_start();

// Update user's location
if (isset($_POST['x']) && isset($_POST['y'])) {
    // Add the previous location to the list of visited locations
    if (!isset($_SESSION['visited'])) {
        $_SESSION['visited'] = array();
    }
    $_SESSION['visited'][] = $_SESSION['x'] . "," . $_SESSION['y'];
    // Update the user's current location
    $_SESSION['x'] = $_POST['x'];
    $_SESSION['y'] = $_POST['y'];
}

// Return user's location and visited locations in JSON format
echo json_encode(array(
    "x" => $_SESSION['x'],
        "y" => $_SESSION['y'],
        "visited" => $_SESSION['visited']
    ));

?>
