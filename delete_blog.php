<?php 
include 'db.php';

$id = $_GET['id'];

$img = $conn->query("SELECT image FROM articles WHERE id=$id")->fetch_assoc()['image'];
if ($img && file_exists("uploads/$img")) {
    unlink("uploads/$img");
}

$conn->query("DELETE FROM articles WHERE id=$id");

header("Location: view_blogs.php");

?>
