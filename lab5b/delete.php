<?php
include 'auth.php';
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST['matric'];

    $sql = "DELETE FROM users WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

header("Location: users.php");
exit();
?>
