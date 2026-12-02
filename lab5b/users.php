<?php
include 'auth.php';
include 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>

<h2>Users List</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($_SESSION['name']); ?>
</p>

<table border="1" cellpadding="8">

    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row['matric']); ?></td>

        <td><?php echo htmlspecialchars($row['name']); ?></td>

        <td><?php echo htmlspecialchars($row['role']); ?></td>

        <td>
            <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                Update
            </a>

            |

            <form method="POST" action="delete.php" style="display:inline;">
                <input type="hidden" name="matric"
                    value="<?php echo htmlspecialchars($row['matric']); ?>">

                <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this user?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

<br>
<a href="logout.php">Logout</a>

<link rel="stylesheet" href="style.css">

</body>
</html>
