<?php 
require 'includes/db.php';

// $id = $_SESSION['id'];
global $pdo;
$sql = "SELECT * FROM images";


$sql .= " ORDER BY uploaded_at DESC";
$images = $pdo->prepare($sql);
$images->execute();
$images->fetch(); 

?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="gallery"> 
    <a href="upload.php">upload</a>
    <?php foreach ($images as $image): ?> 
    <div class="gallery-item"> 
        <img src="uploads/<?= htmlspecialchars($image['filename']) ?>" width="200"> 
        <p><?= htmlspecialchars($image['caption'] ?? $image['filename']) ?></p> 
        <p><?= htmlspecialchars($image['date'] ?? $image['uploaded_at']) ?></p>
        <a href="edit.php?id=<?= $image['id'] ?>">Edit</a> 
        <a href="delete.php?id=<?= $image['id'] ?>" onclick="return confirm('Delete this image?')">Delete</a> 
    </div> 
    <?php endforeach; ?> 
</div>
</body>
</html>