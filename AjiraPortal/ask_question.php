<?php
session_start();
include "conn.php";

// hakikisha user amelogin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ask Question</title>
    <link rel="stylesheet" href="style.css?v=20260609">
</head>
<body>

<h2>Ask a Question</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Question Title" required><br><br>
    <textarea name="description" placeholder="Explain your question..." required></textarea><br><br>
    <button type="submit" name="post">Post Question</button>
</form>

<?php
if (isset($_POST['post'])) {

    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO questions (user_id, title, description)
            VALUES ('$user_id', '$title', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Question posted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>