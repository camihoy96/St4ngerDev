<?php
session_start();
require 'dbconn.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get the ID from POST data
$item_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($item_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();
    
    // First, delete associated files
    $files_sql = "SELECT file_path FROM portfolio_files WHERE portfolio_id = ?";
    $files_stmt = $conn->prepare($files_sql);
    $files_stmt->bind_param("i", $item_id);
    $files_stmt->execute();
    $files_result = $files_stmt->get_result();
    
    // Delete physical files
    while ($file = $files_result->fetch_assoc()) {
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }
    }
    
    // Delete file records from database
    $delete_files_sql = "DELETE FROM portfolio_files WHERE portfolio_id = ?";
    $delete_files_stmt = $conn->prepare($delete_files_sql);
    $delete_files_stmt->bind_param("i", $item_id);
    $delete_files_stmt->execute();
    
    // Delete portfolio item
    $delete_sql = "DELETE FROM portfolio_items WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $item_id);
    
    if ($delete_stmt->execute()) {
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Project deleted successfully']);
    } else {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Failed to delete project']);
    }
    
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error deleting portfolio: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>