<?php 
include 'db.php';
$id = $_GET['id'];
$sql = "SELECT * FROM articles WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$title = $row['title'];
$content = $row['content'];
$is_active = $row['is_active'];



if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $is_active = $_POST['is_active'];

    $sql = "UPDATE articles SET title = '$title', content = '$content', is_active = $is_active WHERE id = $id";
    $result = $conn->query($sql);

    if($result){
        header("Location: view_blogs.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Blog</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            background: #fff;
            margin: auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            height: 120px;
        }
        .radio-group {
            margin-top: 5px;
        }
        input[type="radio"] {
            margin-right: 5px;
        }
        .btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            margin-top: 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #45a049;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2196F3;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Blog</h2>

    <form action="update_blog.php?id=<?php echo $id; ?>" method="post">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>

        <label>Content:</label>
        <textarea name="content" required><?php echo htmlspecialchars($content); ?></textarea>

        <label>Status:</label>
        <div class="radio-group">
            <input type="radio" name="is_active" value="1" <?php if($is_active == 1) echo 'checked'; ?>> Active
            <input type="radio" name="is_active" value="0" <?php if($is_active == 0) echo 'checked'; ?>> Inactive
        </div>

        <input type="submit" name="update" value="Update" class="btn">
        <a href="view_blogs.php" class="back-link"> Back to Blogs</a>
    </form>
</div>

</body>
</html>
