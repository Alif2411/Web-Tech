<?php
// document_controller.php (Enhanced)
require_once '../model/db_functions.php';

function handleDocumentActions()
{
    // Check if user is logged in (standardized to use 'uid')
    if (!isset($_SESSION['uid'])) {
        header('Location: ../view/login.php');
        exit();
    }

    $userId = $_SESSION['uid'];
    $error = '';
    $success = '';
    $documents = [];

    try {
        // Get documents for user
        $documents = getUserDocuments($userId);

        // Handle file upload
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
            $file = $_FILES['document'];

            // Validate file
            $maxSize = 5 * 1024 * 1024; // 5MB
            $allowedTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'image/jpeg',
                'image/png',
                'text/plain'
            ];

            // Check for errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('File upload error: ' . $file['error']);
            }

            // Check file size
            if ($file['size'] > $maxSize) {
                throw new Exception('File size exceeds 5MB limit');
            }

            // Check file type
            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception('Invalid file type. Allowed: PDF, DOC/DOCX, JPG, PNG, TXT');
            }

            // Create upload directory if not exists
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
                throw new Exception('Failed to create upload directory');
            }

            // Generate unique filename
            $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._\-]/', '', $file['name']);
            $filepath = $uploadDir . $filename;

            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $filepath)) {
                throw new Exception('Failed to move uploaded file');
            }

            // Save to database
            if (!saveDocument($userId, $file['name'], $filepath, $file['size'], $file['type'])) {
                unlink($filepath); // Remove file if DB save fails
                throw new Exception('Failed to save document to database');
            }

            $success = 'File uploaded successfully!';
            $documents = getUserDocuments($userId); // Refresh document list
        }

        // Handle document download
        if (isset($_GET['action']) && $_GET['action'] === 'download' && isset($_GET['id'])) {
            $documentId = (int) $_GET['id'];
            $document = getDocument($documentId, $userId);

            if (!$document || !file_exists($document['filepath'])) {
                throw new Exception('File not found');
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($document['filepath']) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($document['filepath']));
            readfile($document['filepath']);
            exit();
        }

        // Handle document deletion
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $documentId = (int) $_GET['id'];
            $document = getDocument($documentId, $userId);

            if (!$document || !file_exists($document['filepath'])) {
                throw new Exception('File not found');
            }

            if (!deleteDocument($documentId, $userId)) {
                throw new Exception('Failed to delete document from database');
            }

            if (!unlink($document['filepath'])) {
                throw new Exception('Failed to delete file from server');
            }

            $success = 'Document deleted successfully';
            $documents = getUserDocuments($userId); // Refresh document list
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    return [
        'documents' => $documents,
        'error' => $error,
        'success' => $success
    ];
}