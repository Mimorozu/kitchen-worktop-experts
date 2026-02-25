<?php
require_once 'includes/db_connect.php';

if (isset($_GET['company_id']) && isset($_GET['redirect'])) {
    $company_id = intval($_GET['company_id']);
    $redirect_url = $_GET['redirect'];
    $user_postcode = isset($_GET['postcode']) ? $_GET['postcode'] : '';
    
    // Get user IP
    $user_ip = $_SERVER['REMOTE_ADDR'];
    
    // Track the click
    $sql = "INSERT INTO website_clicks (company_id, user_ip, user_postcode) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $company_id, $user_ip, $user_postcode);
    $stmt->execute();
    
    // Redirect to the company website
    header("Location: " . $redirect_url);
    exit;
} else {
    // Invalid request
    header("Location: index.php");
    exit;
}
?>