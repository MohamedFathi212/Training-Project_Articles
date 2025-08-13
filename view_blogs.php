<?php
include 'db.php';
session_start();

// $active_articles = $conn->query("SELECT title FROM articles WHERE is_active = 1");

$all_articles = $conn->query("SELECT * FROM articles");


?>

<div style="background: #f0f0f0; padding: 10px; margin-bottom: 40px; max-width: 900px; margin: auto; display: flex; justify-content: space-between; align-items: center;">
    <a href="add_blog.php"
        style="display: inline-block; padding: 8px 20px; background-color: #2196F3; 
        color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
        Add New Blog
    </a>

    <a href="logout.php"
        style="display: inline-block; padding: 8px 20px; background-color: #f44336; 
        color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
        Logout
    </a>

</div>

<div style="max-width: 900px; margin: auto; margin-top: 20px;">


    <table border="3" cellpadding="15" cellspacing="0"
        style="border-collapse: collapse; width: 100%; text-align: center;">
        <thead style="background-color: #ddd;">
            <tr>
                <th><b>Title</b></th>
                <th><b>Content</b></th>
                <th><b>Image</b></th>
                <th><b>Status</b></th>
                <th><b>Actions</b></th>
            </tr>
        </thead>
        <tbody>

            <?php while ($row = $all_articles->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td style="text-align: left;"><?php echo nl2br(htmlspecialchars($row['content'])); ?></td>
                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                            alt="Article Image"
                            style="max-width: 150px; height: auto;">
                    </td>
                    <td><?php echo ($row['is_active'] == 1) ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <a href="update_blog.php?id=<?php echo $row['id']; ?>"
                            style="display: inline-block; padding: 6px 12px; background-color: #4CAF50; 
                            color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                            Edit
                        </a>
                        <a href="delete_blog.php?id=<?php echo $row['id']; ?>"
                            style="display: inline-block; padding: 6px 12px; background-color: #f44336; 
                            color: white; text-decoration: none; border-radius: 5px; font-size: 14px; margin-left: 5px;">
                            Delete
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>
        </tbody>

    </table>
    <?php if ($all_articles->num_rows == 0) :
        echo "<p style='text-align: center;'><b>No Articles found </b></p>";
    endif;
    ?>
</div>