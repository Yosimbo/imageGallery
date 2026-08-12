<?php 
require 'includes/db.php'; 
 
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0); 
 
$stmt = $pdo->prepare('SELECT * FROM images WHERE id = ?'); 
$stmt->execute([$id]); 
$image = $stmt->fetch(); 
 
if (!$image) { 
    die('Image not found.'); 
} 
 
$errors = []; 
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $caption = trim($_POST['caption'] ?? ''); 
    $newFilename = $image['filename']; // keep existing by default 
 
    $fileWasUploaded = $_FILES['newImage']['error'] === UPLOAD_ERR_OK; 
 
    if ($fileWasUploaded) { 
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']; 
        $maxSize = 2 * 1024 * 1024; 
        $tmpName = $_FILES['newImage']['tmp_name']; 
        $mimeType = mime_content_type($tmpName); 
        $size = $_FILES['newImage']['size']; 
 
        if (!in_array($mimeType, $allowedTypes)) { 
            $errors[] = 'Invalid file type.'; 
        } elseif ($size > $maxSize) { 
            $errors[] = 'File too large.'; 
        } else { 
            $extension = pathinfo($_FILES['newImage']['name'], PATHINFO_EXTENSION); 
            $newFilename = uniqid('img_', true) . '.' . $extension; 
 
            if (move_uploaded_file($tmpName, 'uploads/' . $newFilename)) { 
                // remove the old file now that the new one is safely saved 
                $oldPath = 'uploads/' . $image['filename']; 
                if (file_exists($oldPath)) { 
                    unlink($oldPath); 
                } 
            } else { 
                $errors[] = 'Failed to save new image.'; 
                $newFilename = $image['filename']; 
            } 
        } 
    } 
 
    if (empty($errors)) { 
        $stmt = $pdo->prepare('UPDATE images SET caption = ?, filename = ? WHERE id = ?'); 
        $stmt->execute([$caption, $newFilename, $id]); 
        header('Location: index.php'); 
        exit; 
    } 
} 
?> 
<!DOCTYPE html> 
<html> 
<head>
    <title>Edit Image</title>
    <link rel="stylesheet" href="style.css">
</head> 

<body> 
    <h1>Edit Image</h1> 
 
    <?php foreach ($errors as $error): ?> 
        <p style="color:red;"><?= htmlspecialchars($error) ?></p> 
    <?php endforeach; ?> 
 
    <img src="uploads/<?= htmlspecialchars($image['filename']) ?>" width="200"><br> 
 
    <form action="edit.php" method="POST" enctype="multipart/form-data"> 
        <input type="hidden" name="id" value="<?= $image['id'] ?>"> 
 
        <label>Caption:</label> 
        <input type="text" name="caption" value="<?= htmlspecialchars($image['caption'] ?? '') ?>"> 
 
        <label>Replace image (optional):</label> 
        <input type="file" name="newImage" accept="image/*"> 
 
        <button type="submit">Save Changes</button> 
    </form> 
 
    <p><a href="index.php">Back to gallery</a></p> 
</body> 
</html> 