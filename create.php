<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['save']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    if(mysqli_query($conn,$sql))
    {
        echo "Post Added Successfully";
    }
}
?>

<h2>Add New Post</h2>

<form method="post">

Title:
<input type="text" name="title" required>
<br><br>

Content:
<br>
<textarea name="content" rows="5" cols="40" required></textarea>
<br><br>

<button type="submit" name="save">
Save Post
</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>