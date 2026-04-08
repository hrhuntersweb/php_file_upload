<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['image'];

    $fileName = time() . $file['name'];
    $tmpName = $file['tmp_name'];

    $uploadPath = "uploads/" . $fileName;

    if (move_uploaded_file($tmpName, $uploadPath)) {
        $stmt = $conn->prepare("insert into imagetest (image) values (?)");
        $stmt->bind_param("s", $fileName);
        $stmt->execute();

        header("location:index.php?upload_msg=image uploaded successfully!");
    } else echo "upload failed";
}
