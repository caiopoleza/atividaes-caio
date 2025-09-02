<?php
require_once '../src/config/database.php';
require_once '../src/routes.php';

// Start the session
session_start();

// Initialize the application
$app = new App();

// Handle the request
$app->run();
?>