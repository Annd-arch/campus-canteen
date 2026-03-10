<form action="upload_file.php" method="post" enctype="multipart/form-data">
    <label for="file">Filename:</label>
    <input type="file" name="file" id="file"><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
// Tampilkan error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Hanya jalankan jika form sudah submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $allowedExts = array("gif", "jpeg", "jpg", "png");
    $uploadDir = "upload/";

    // Buat folder jika belum ada
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $fileTmp = $_FILES["file"]["tmp_name"];
    $fileSize = $_FILES["file"]["size"];
    $fileError = $_FILES["file"]["error"];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileType = $_FILES["file"]["type"];

    // Validasi jenis dan ukuran file
    if ((($fileType == "image/gif") || ($fileType == "image/jpeg") || ($fileType == "image/jpg") || ($fileType == "image/pjpeg") || ($fileType == "image/x-png") || ($fileType == "image/png"))
        && ($fileSize < 2 * 1024 * 1024)
        && in_array($fileExt, $allowedExts)) {

        if ($fileError > 0) {
            echo "Error: " . $fileError . "<br>";
        } else {
            echo "Upload: " . htmlspecialchars($fileName) . "<br>";
            echo "Type: " . htmlspecialchars($fileType) . "<br>";
            echo "Size: " . round($fileSize / 1024, 2) . " kB<br>";
            echo "Temp file: " . htmlspecialchars($fileTmp) . "<br>";

            $destination = $uploadDir . $fileName;

            if (file_exists($destination)) {
                echo "File " . htmlspecialchars($fileName) . " already exists.";
            } else {
                move_uploaded_file($fileTmp, $destination);
                echo "Stored in: " . $destination;
                echo "<br><br><img src='" . $destination . "' alt='Uploaded Image' style='max-width:300px;'>";
            }
        }
    } else {
        echo "Invalid file. File harus berupa gambar (JPG, JPEG, PNG, GIF) dan ukurannya < 2MB.";
    }
} else {
    echo "Tidak ada file yang diupload.";
}
?>
