<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="insert.php" method="post" enctype="multipart/form-data">
        <input type="file" name="image">
        <button type="submit">Upload</button>
    </form>

    <?php
    if (isset($_GET['upload_msg'])) {
        echo "<h4>" . $_GET['upload_msg'] . "</h4>";
    }
    ?>

    <hr>

    <div class="grid">
        <?php
        $result = $conn->query("select * from imagetest");
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        foreach ($rows as $row) {
            echo "<img src='uploads/" . $row['image'] . "'>";
        }
        ?>
    </div>
</body>

</html>

<style>
    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .grid img {
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    h4 {
        color: green;
    }
</style>