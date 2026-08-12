<?php
require 'includes/db.php'; 
 
$messages = []; 
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['images'])) { 
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']; 
    $maxSize = 2 * 1024 * 1024; 
    $uploadDir = 'uploads/'; 
 
    foreach ($_FILES['images']['name'] as $index => $originalName) { 
        $tmpName = $_FILES['images']['tmp_name'][$index]; 
        $error   = $_FILES['images']['error'][$index]; 
        $size    = $_FILES['images']['size'][$index]; 
 
        if ($error !== UPLOAD_ERR_OK) { 
            $messages[] = "Skipped $originalName (upload error $error)"; 
            continue; 
        } 
 
        $mimeType = mime_content_type($tmpName); 
        if (!in_array($mimeType, $allowedTypes)) { 
            $messages[] = "Skipped $originalName (invalid file type)"; 
            continue; 
        } 
 
        if ($size > $maxSize) { 
            $messages[] = "Skipped $originalName (too large)"; 
            continue; 
        } 
 
        $extension = pathinfo($originalName, PATHINFO_EXTENSION); 
        $safeName = uniqid('img_', true) . '.' . $extension; 
        $destination = $uploadDir . $safeName; 
 
        if (move_uploaded_file($tmpName, $destination)) { 
            $stmt = $pdo->prepare('INSERT INTO images (filename, caption) VALUES (?, ?)'); 
            $stmt->execute([$safeName, null]); 
            $messages[] = "Uploaded $originalName successfully"; 
        } else { 
            $messages[] = "Failed to save $originalName"; 
        } 
    } 
} 
?> 
<!DOCTYPE html> 
<html> 
<head><title>Upload Images</title></head> 
<body> 
    <h1>Upload Images</h1> 
 
    <?php foreach ($messages as $msg): ?> 
        <p><?= htmlspecialchars($msg) ?></p> 
    <?php endforeach; ?> 
 
    <form action="upload.php" method="POST" enctype="multipart/form-data"> 
        <input type="file" name="images[]" multiple accept="image/*"> 
        <button type="submit">Upload</button> 
    </form> 
 
    <p><a href="index.php">Back to gallery</a></p> 
</body> 
</html>