<?php
session_start();
require 'dbconn.php';

// Set JSON header FIRST
header('Content-Type: application/json');

// Increase PHP limits programmatically (as backup)
ini_set('upload_max_filesize', '100M');
ini_set('post_max_size', '100M');
ini_set('max_file_uploads', '50');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');
ini_set('memory_limit', '256M');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if POST data is received (might be truncated if too large)
    if (empty($_POST) && empty($_FILES)) {
        echo json_encode(['success' => false, 'message' => 'Request too large or no data received. Please try uploading fewer files or smaller files.']);
        exit;
    }

    // Text fields with null coalescing
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $project_url = trim($_POST['project_url'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $client = trim($_POST['client'] ?? '');
    $completion_date = trim($_POST['completion_date'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = isset($_POST['status']) ? 'published' : 'draft';
    $featured_image_index = isset($_POST['featured_image']) ? intval($_POST['featured_image']) : -1;

    // Validation
    if (empty($title) || empty($description) || empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        exit;
    }

    // Create uploads directory if it doesn't exist
    $uploadDir = '../uploads/portfolio/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            echo json_encode(['success' => false, 'message' => 'Could not create upload directory.']);
            exit;
        }
    }

    // Check if directory is writable
    if (!is_writable($uploadDir)) {
        echo json_encode(['success' => false, 'message' => 'Upload directory is not writable.']);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert portfolio item
        $stmt = $conn->prepare("INSERT INTO portfolio_items (title, description, category, project_url, technologies, client, completion_date, featured, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssssis", $title, $description, $category, $project_url, $technologies, $client, $completion_date, $featured, $status);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to add project: ' . $stmt->error);
        }
        
        $portfolio_id = $conn->insert_id;
        $uploaded_images = [];
        $featured_image_path = '';

        // Handle file uploads - with better error handling
        if (!empty($_FILES['project_images']['name'][0])) {
            $total_files = count($_FILES['project_images']['name']);
            $successful_uploads = 0;
            
            for ($i = 0; $i < $total_files; $i++) {
                // Skip if file upload had errors
                if ($_FILES['project_images']['error'][$i] !== UPLOAD_ERR_OK) {
                    $upload_error = getUploadError($_FILES['project_images']['error'][$i]);
                    error_log("File upload error for {$i}: {$upload_error}");
                    continue; // Skip this file but continue with others
                }
                
                $file_name = $_FILES['project_images']['name'][$i];
                $file_tmp = $_FILES['project_images']['tmp_name'][$i];
                $file_size = $_FILES['project_images']['size'][$i];
                $file_type = $_FILES['project_images']['type'][$i];
                
                // Generate unique filename
                $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $new_filename = 'portfolio_' . $portfolio_id . '_' . uniqid() . '.' . $file_extension;
                $upload_path = $uploadDir . $new_filename;
                
                // Validate file type
                $allowed_image_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                $allowed_doc_types = ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/pdf'];
                
                if (in_array($file_type, $allowed_image_types) || in_array($file_type, $allowed_doc_types)) {
                    // Move uploaded file
                    if (move_uploaded_file($file_tmp, $upload_path)) {
                        $is_featured = ($i === $featured_image_index) ? 1 : 0;
                        $file_type_category = in_array($file_type, $allowed_image_types) ? 'image' : 'document';
                        
                        // Insert file record
                        $file_stmt = $conn->prepare("INSERT INTO portfolio_files (portfolio_id, file_name, file_path, file_type, file_size, is_featured, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                        $file_stmt->bind_param("issssi", $portfolio_id, $file_name, $upload_path, $file_type_category, $file_size, $is_featured);
                        
                        if (!$file_stmt->execute()) {
                            error_log("Failed to save file record: " . $file_stmt->error);
                            // Delete the uploaded file if DB insert fails
                            if (file_exists($upload_path)) {
                                unlink($upload_path);
                            }
                        } else {
                            $file_stmt->close();
                            
                            if ($is_featured) {
                                $featured_image_path = $upload_path;
                            }
                            
                            $uploaded_images[] = $file_name;
                            $successful_uploads++;
                        }
                    } else {
                        error_log("Failed to move uploaded file: " . $file_name);
                    }
                } else {
                    error_log("Invalid file type: " . $file_name . " (" . $file_type . ")");
                }
            }
            
            // If no files were successfully uploaded but files were attempted
            if ($successful_uploads === 0 && $total_files > 0) {
                throw new Exception('No files were successfully uploaded. Please check file types and sizes.');
            }
        }
        
        // Update portfolio item with featured image if set
        if (!empty($featured_image_path)) {
            $update_stmt = $conn->prepare("UPDATE portfolio_items SET featured_image = ? WHERE id = ?");
            $update_stmt->bind_param("si", $featured_image_path, $portfolio_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
        
        // Commit transaction
        $conn->commit();
        
        $message = 'Portfolio project added successfully!';
        if (!empty($uploaded_images)) {
            $message .= ' Successfully uploaded ' . count($uploaded_images) . ' files.';
        }
        
        echo json_encode([
            'success' => true, 
            'message' => $message, 
            'portfolio_id' => $portfolio_id,
            'files_uploaded' => count($uploaded_images)
        ]);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
    if (isset($stmt)) {
        $stmt->close();
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

// Helper function to get upload error messages
function getUploadError($error_code) {
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE:
            return 'File size exceeds server limit.';
        case UPLOAD_ERR_FORM_SIZE:
            return 'File size exceeds form limit.';
        case UPLOAD_ERR_PARTIAL:
            return 'File was only partially uploaded.';
        case UPLOAD_ERR_NO_FILE:
            return 'No file was uploaded.';
        case UPLOAD_ERR_NO_TMP_DIR:
            return 'Missing temporary folder.';
        case UPLOAD_ERR_CANT_WRITE:
            return 'Failed to write file to disk.';
        case UPLOAD_ERR_EXTENSION:
            return 'A PHP extension stopped the file upload.';
        default:
            return 'Unknown upload error.';
    }
}
?>