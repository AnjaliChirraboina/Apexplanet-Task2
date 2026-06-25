<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM posts");
?>

<h2>All Posts</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['content']; ?></td>
    <td><?php echo $row['created_at']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">
            Edit
        </a>

        |

        <a href="delete.php?id=<?php echo $row['id']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php
}
?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>