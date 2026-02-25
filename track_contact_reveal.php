<?php
require_once 'includes/db_connect.php';

header('Content-Type: application/json');

if (isset($_POST['company_id'])) {
    $company_id = intval($_POST['company_id']);
    $user_postcode = isset($_POST['postcode']) ? $_POST['postcode'] : '';
    $user_ip = $_SERVER['REMOTE_ADDR'];
    
    // Track the contact reveal
    $sql = "INSERT INTO website_clicks (company_id, click_type, user_ip, user_postcode) VALUES (?, 'contact_reveal', ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $company_id, $user_ip, $user_postcode);
    
    if ($stmt->execute()) {
        // Get the contact details
        $sql_company = "SELECT phone, email, website FROM companies WHERE id = ?";
        $stmt_company = $conn->prepare($sql_company);
        $stmt_company->bind_param("i", $company_id);
        $stmt_company->execute();
        $result = $stmt_company->get_result();
        $company = $result->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'phone' => $company['phone'],
            'email' => $company['email'],
            'website' => $company['website']
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>