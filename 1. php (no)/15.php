<form action="upload_file.php" method="post" enctype="multipart/form-data">
    <label for="file">Filename:</label>
    <input type="file" name="file" id="file"><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
$allowedExts = array("gif", "jpeg", "jpg", "png");
$maxSize = 20000; // dalam byte (20 KB)

if (isset($_FILES["file"])) {
    $temp = explode(".", $_FILES["file"]["name"]);
    $extension = strtolower(end($temp)); // Pastikan ekstensi lowercase

    // Validasi tipe MIME dan ekstensi serta ukuran file
    if (
        (
            ($_FILES["file"]["type"] == "image/gif") ||
            ($_FILES["file"]["type"] == "image/jpeg") ||
            ($_FILES["file"]["type"] == "image/pjpeg") ||
            ($_FILES["file"]["type"] == "image/x-png") ||
            ($_FILES["file"]["type"] == "image/png")
        )
        && ($_FILES["file"]["size"] < $maxSize)
        && in_array($extension, $allowedExts)
    ) {
        // Cek error
        if ($_FILES["file"]["error"] > 0) {
            echo "Error: " . $_FILES["file"]["error"] . "<br>";
        } else {
            echo "Upload: " . htmlspecialchars($_FILES["file"]["name"]) . "<br>";
            echo "Type: " . $_FILES["file"]["type"] . "<br>";
            echo "Size: " . round($_FILES["file"]["size"] / 1024, 2) . " kB<br>";
            echo "Stored in temporary: " . $_FILES["file"]["tmp_name"] . "<br>";

            // Simpan file ke folder "uploads"
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir); // buat folder jika belum ada
            }

            $newFilePath = $uploadDir . basename($_FILES["file"]["name"]);
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $newFilePath)) {
                echo "File successfully uploaded to: $newFilePath";
            } else {
                echo "Failed to move uploaded file.";
            }
        }
    } else {
        echo "Invalid file. Please upload only GIF, JPG, JPEG, or PNG files under 20 KB.";
    }
} else {
    echo "No file uploaded.";
}
?>
