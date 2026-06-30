<?php
include '../config/config.php';

class UploadHandler {
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    private $maxSize = 5 * 1024 * 1024; 
    private $uploadDir = '../assets/uploads/';
    
    public function handleUpload($file, $prefix = '') {
        try {
            // Check for errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Upload error: ' . $file['error']);
            }
            
            // Check file size
            if ($file['size'] > $this->maxSize) {
                throw new Exception('File too large. Maximum size is 5MB.');
            }
            
            // Check file type
            $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($fileExtension, $this->allowedTypes)) {
                throw new Exception('Invalid file type. Allowed types: ' . implode(', ', $this->allowedTypes));
            }
            
            // Generate unique filename
            $filename = $prefix . time() . '_' . uniqid() . '.' . $fileExtension;
            $filepath = $this->uploadDir . $filename;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                return $filename;
            } else {
                throw new Exception('Failed to move uploaded file.');
            }
        } catch (Exception $e) {
            error_log('Upload error: ' . $e->getMessage());
            return false;
        }
    }
    
    public function deleteFile($filename) {
        if ($filename && file_exists($this->uploadDir . $filename)) {
            return unlink($this->uploadDir . $filename);
        }
        return false;
    }
    
    public function validateImage($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return 'Upload error: ' . $file['error'];
        }
        
        if ($file['size'] > $this->maxSize) {
            return 'File too large. Maximum size is 5MB.';
        }
        
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $this->allowedTypes)) {
            return 'Invalid file type. Allowed types: ' . implode(', ', $this->allowedTypes);
        }
        
        return true;
    }
}

// Create global upload handler instance
$uploadHandler = new UploadHandler();
?>