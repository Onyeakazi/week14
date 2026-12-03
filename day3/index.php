<?php
    // 1. Checking & Creating Directories
    if (!is_dir("logs")) {
        mkdir("logs", 0755, true); // Creates the folder if it doesn't exist
    }

    // 2. Writing to a file (FILE_APPEND adds to the end instead of overwriting!)
    // $entry = date("Y-m-d H:i:s") . " - User visited homepage\n";
    // file_put_contents("logs/visits.txt", $entry, FILE_APPEND);

    // 3. Reading an entire file
    // if (file_exists("logs/visits.txt")) {
    //     $contents = file_get_contents("logs/visits.txt");
    //     echo nl2br(htmlspecialchars($contents)); // nl2br() turns \n into <br>
    // }

    // 4. Listing files in a folder & deleting a file
    // $files = array_diff(scandir("logs"), [".", ".."]); // Strips . and .. entries
    // unlink("logs/old_file.txt"); // Permanently deletes a file from disk
    // echo $files;




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="upload_avatar.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required>
        <button type="submit">Upload Avatar</button>
    </form>
</body>
</html>