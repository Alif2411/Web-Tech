<?php
// documents.php (Debugging Version)

// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if user is logged in (standardized to use 'uid')
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit();
}

try {
    // Handle document actions
    require_once '../controller/document_controller.php';
    $data = handleDocumentActions();
    extract($data);
} catch (Exception $e) {
    $error = "System Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Vault - Employee Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="portalstyle.css">
    <script src="script.js" defer></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <main>
        <div class="container">
            <h2>Document Vault</h2>
            
            <?php if (isset($error) && $error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if (isset($success) && $success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="upload-section">
                <h3>Upload New Document</h3>
                <form action="documents.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="document">Select file (max 5MB):</label>
                        <input type="file" id="document" name="document" required 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
                        <p class="file-info">Allowed types: PDF, Word, JPG, PNG, TXT</p>
                    </div>
                    <button type="submit" class="btn btn-success">Upload Document</button>
                </form>
            </div>
            
            <?php if (isset($documents)): ?>
                <div class="document-list">
                    <h3>Your Documents</h3>
                    
                    <?php if (empty($documents)): ?>
                        <p>No documents found. Upload your first document!</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="document-table">
                                <thead>
                                    <tr>
                                        <th>Filename</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Uploaded</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($doc['filename']) ?></td>
                                            <td><?= getFileTypeIcon($doc['filetype'] ?? '') ?></td>
                                            <td><?= formatFileSize($doc['filesize'] ?? 0) ?></td>
                                            <td><?= date('M d, Y h:i A', strtotime($doc['uploaded_at'] ?? 'now')) ?></td>
                                            <td class="actions">
                                                <a href="documents.php?action=download&id=<?= $doc['id'] ?>" 
                                                   class="btn btn-download" 
                                                   title="Download">
                                                   Download
                                                </a>
                                                <a href="documents.php?action=delete&id=<?= $doc['id'] ?>" 
                                                   class="btn btn-danger" 
                                                   title="Delete"
                                                   onclick="return confirm('Are you sure you want to delete this document?')">
                                                   Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?= date('Y') ?> Employee Management System</p>
    </footer>
    
    <?php
    // Helper function to format file size
    function formatFileSize($bytes) {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    // Helper function to get file type icon
    function getFileTypeIcon($filetype) {
        $icons = [
            'application/pdf' => 'PDF',
            'application/msword' => 'DOC',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
            'image/jpeg' => 'JPG',
            'image/png' => 'PNG',
            'text/plain' => 'TXT'
        ];
        
        return $icons[$filetype] ?? 'FILE';
    }
    ?>
</body>
</html>