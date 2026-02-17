<?php
session_start();
require_once(__DIR__ . '/../db/database.php');

// Get logged in customer ID from session
$customer_id = $_SESSION['customer_id'] ?? null;

// Get selected product from form
$product_code = trim(filter_input(INPUT_POST, 'product_code', FILTER_SANITIZE_FULL_SPECIAL_CHARS));

// If customer not logged in, go back to login page
if (!$customer_id) {
    header('Location: login.php');
    exit;
}

// If no product selected, go back with error
if (!$product_code) {
    header('Location: register_product.php?error=Please select a product.');
    exit;
}

try {
    // Insert registration into database
    $sql = "INSERT INTO registrations (customerID, productCode, registrationDate)
            VALUES (:cid, :pcode, NOW())";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':cid', $customer_id, PDO::PARAM_INT);
    $stmt->bindValue(':pcode', $product_code);
    $stmt->execute();
    $stmt->closeCursor();

    // Redirect back with success message
    header("Location: register_product.php?success=Product ($product_code) registered successfully.");
    exit;

} catch (PDOException $e) {

    // If product already registered
    header('Location: register_product.php?error=Product already registered.');
    exit;
}
