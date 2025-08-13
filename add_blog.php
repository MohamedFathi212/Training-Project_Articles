<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_new_name = basename($image_name);
        $target_file = $target_dir . $image_new_name;

        if (move_uploaded_file($image_tmp, $target_file)) {
            $sql = "INSERT INTO articles (title, content, image, is_active)  
                    VALUES ('$title', '$content', '$image_new_name', '$is_active')";

            if ($conn->query($sql) === TRUE) {
                header("Location: view_blogs.php");
            } else {
                echo "error in saving data:"  . $conn->error;
            }
        } else {
            echo "error in uploading image.";
        }
    } else {
        echo "Please select an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><b>Add Blog</b></title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
    }
    form {
        background: white;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 400px;
    }
    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
    }
    input[type="text"], textarea, input[type="file"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    input[type="checkbox"] {
        margin-top: 8px;
    }
    button {
        background-color: #007bff;
        color: white;
        padding: 10px;
        border: none;
        width: 100%;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }
    button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <label>Article Title:</label>
    <input type="text" name="title" required>

    <label>Content:</label>
    <textarea name="content" required></textarea>

    <label>Image:</label>
    <input type="file" name="image" required>

    <label>Active:</label>
    <input type="checkbox" name="is_active">

    <button type="submit">Add Blog</button>
    <br><br>
    <button><a style="text-decoration: none; color: white;" href="view_blogs.php">View All Blogs</a></button>

</form>
</body>
</html>
