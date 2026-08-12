<?php 
require 'includes/db.php'; 
if (isset($_GET['id'])) { 
    $id = (int) $_GET['id']; 
    $stmt = $pdo->prepare('SELECT filename FROM images WHERE id = ?'); 
    $stmt->execute([$id]); 
    $image = $stmt->fetch(); 
    if ($image) { 
        $path = 'uploads/' . $image['filename']; 
        if (file_exists($path)) { 
            unlink($path); 
        } 
        $stmt = $pdo->prepare('DELETE FROM images WHERE id = ?'); 
        $stmt->execute([$id]); 
    } 
} 
header('Location: index.php'); 
exit; 