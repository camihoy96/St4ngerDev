<?php
require 'dbconn.php';
header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'No project ID provided']);
    exit;
}

$project_id = intval($_GET['id']);

try {
    // Get project details
    $stmt = $conn->prepare("SELECT * FROM portfolio_items WHERE id = ? AND status = 'published'");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $project = $result->fetch_assoc();
        
        // Get featured image
        $featured_stmt = $conn->prepare("
            SELECT file_path, file_name FROM portfolio_files 
            WHERE portfolio_id = ? AND is_featured = 1 
            LIMIT 1
        ");
        $featured_stmt->bind_param("i", $project_id);
        $featured_stmt->execute();
        $featured_result = $featured_stmt->get_result();
        
        if ($featured_result->num_rows > 0) {
            $featured_file = $featured_result->fetch_assoc();
            $project['featured_image'] = $featured_file['file_path'];
            $project['featured_image_name'] = $featured_file['file_name'];
        }
        $featured_stmt->close();
        
        // Get all project files
        $files_stmt = $conn->prepare("
            SELECT file_path, file_type, file_name 
            FROM portfolio_files 
            WHERE portfolio_id = ? 
            ORDER BY is_featured DESC, created_at ASC
        ");
        $files_stmt->bind_param("i", $project_id);
        $files_stmt->execute();
        $files_result = $files_stmt->get_result();
        
        $project['files'] = [];
        while ($file = $files_result->fetch_assoc()) {
            $project['files'][] = $file;
        }
        $files_stmt->close();
        
        echo json_encode(['success' => true, 'project' => $project]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Project not found']);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    error_log("Get Project Details Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error loading project details']);
}

$conn->close();
?>