<?php
// Vulnerable LFI endpoint
if (!isset($_GET['file']) && !isset($_GET['path']) && !isset($_GET['document'])) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Bad Request', 'message' => 'Missing required parameter']);
    exit;
}

$file = $_GET['file'] ?? $_GET['path'] ?? $_GET['document'] ?? '';

if (empty($file)) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Bad Request', 'message' => 'Parameter value cannot be empty']);
    exit;
}

// Vulnerable: No sanitization or path traversal protection
$filepath = $file;

// Check if file exists and is readable
if (file_exists($filepath) && is_readable($filepath)) {
    http_response_code(200);
    
    // Determine content type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $filepath);
    finfo_close($finfo);
    
    header("Content-Type: $mime");
    
    // Read and output file contents
    readfile($filepath);
    exit;
} else {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Not Found', 'message' => 'File does not exist or is not readable']);
    exit;
}
?>

