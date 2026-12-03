<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// photo_uploader.php - Single & Multi-File Photo Uploader

// 1. Create upload folder if it doesn't exist
$uploadFolder = "uploads/";
if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0755, true);
}

$message = "";
$error = "";

// 2. Handle File Deletion
if (isset($_GET["delete"])) {
    $fileToDelete = basename($_GET["delete"]);
    $path = $uploadFolder . $fileToDelete;
    if (file_exists($path)) {
        unlink($path); // Deletes the file from disk!
        $message = "Photo removed successfully.";
    }
}

// 3. Handle MULTI-FILE Upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["my_photos"])) {
    $files = $_FILES["my_photos"];
    $totalFiles = count($files["name"]);
    $uploadedCount = 0;

    $allowedTypes = ["image/jpeg", "image/png", "image/webp"];

    for ($i = 0; $i < $totalFiles; $i++) {
        // Check if a file was selected and has no errors
        if ($files["error"][$i] === UPLOAD_ERR_OK) {
            $tmpPath = $files["tmp_name"][$i];
            $originalName = $files["name"][$i];
            $fileType = mime_content_type($tmpPath); // Safely checks file type

            // Validate type & size (max 2MB = 2 * 1024 * 1024 bytes)
            if (in_array($fileType, $allowedTypes) && $files["size"][$i] <= 2097152) {
                // Give it a safe unique name
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $newName = "photo_" . time() . "_" . $i . "." . $extension;
                
                // Move file from temporary storage to uploads/
                if (move_uploaded_file($tmpPath, $uploadFolder . $newName)) {
                    $uploadedCount++;
                }
            } else {
                $error = "Some files were skipped because they were not images or were larger than 2MB.";
            }
        }
    }

    if ($uploadedCount > 0) {
        $message = "Successfully uploaded {$uploadedCount} photo(s)!";
    }
}

// Read all photos currently in the uploads/ folder
$allPhotos = is_dir($uploadFolder) ? array_diff(scandir($uploadFolder), [".", ".."]) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Multi-Photo Uploader</title>
  <style>
    body { font-family: sans-serif; background: #0f172a; color: #f8fafc; padding: 40px; }
    .box { max-width: 600px; margin: 0 auto; background: #1e293b; border-radius: 10px; padding: 25px; border: 1px solid #334155; }
    h2 { color: #8b9cff; margin-top: 0; }
    .gallery { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 20px; }
    .gallery-card { background: #0f172a; border-radius: 6px; padding: 8px; text-align: center; }
    .gallery-card img { width: 100%; height: 110px; object-fit: cover; border-radius: 4px; }
    .del-btn { display: inline-block; color: #ef4444; font-size: 0.8em; margin-top: 6px; text-decoration: none; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Multi-Photo Gallery Uploader</h2>
    <p style="color: #94a3b8;">Select one or more photos (JPG, PNG, WEBP, max 2MB each):</p>

    <?php if ($message): ?><div style="color:#10b981; margin-bottom:15px;"><?= $message ?></div><?php endif; ?>
    <?php if ($error): ?><div style="color:#ef4444; margin-bottom:15px;"><?= $error ?></div><?php endif; ?>

    <!-- Notice enctype="multipart/form-data" -->
    <form action="photo_uploader.php" method="POST" enctype="multipart/form-data">
      <!-- Notice name="my_photos[]" and multiple -->
      <input type="file" name="my_photos[]" multiple accept="image/*" required style="margin-bottom: 15px;"><br>
      <button type="submit" style="padding: 10px 20px; background: #8b9cff; color: #000; font-weight: bold; border: none; border-radius: 4px; cursor: pointer;">Upload Photos &rarr;</button>
    </form>

    <h3 style="margin-top: 35px; border-top: 1px solid #334155; padding-top: 20px;">Uploaded Photo Gallery</h3>
    <?php if (empty($allPhotos)): ?>
      <p style="color: #64748b; font-style: italic;">No photos uploaded yet.</p>
    <?php else: ?>
      <div class="gallery">
        <?php foreach ($allPhotos as $photo): ?>
          <div class="gallery-card">
            <img src="uploads/<?= htmlspecialchars($photo) ?>" alt="Uploaded">
            <a href="photo_uploader.php?delete=<?= urlencode($photo) ?>" class="del-btn" onclick="return confirm('Delete this photo?');">&times; Delete</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>