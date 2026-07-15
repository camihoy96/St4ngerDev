<?php
require 'dbconn.php'; // make sure this connects to st4nger

// Projects Completed
$projectsQuery = "SELECT COUNT(*) AS total_projects FROM projects";
$projectsResult = $conn->query($projectsQuery);
$projects = $projectsResult->fetch_assoc()['total_projects'];

// Happy Clients
$clientsQuery = "SELECT COUNT(*) AS total_clients FROM users WHERE role='client'";
$clientsResult = $conn->query($clientsQuery);
$clients = $clientsResult->fetch_assoc()['total_clients'];

// Years Experience (example: stored in analytics_data)
$expQuery = "SELECT experience_years FROM analytics_data LIMIT 1";
$expResult = $conn->query($expQuery);
$experience = $expResult->num_rows > 0 ? $expResult->fetch_assoc()['experience_years'] : 0;

// Support (static)
$support = "24/7";
?>
