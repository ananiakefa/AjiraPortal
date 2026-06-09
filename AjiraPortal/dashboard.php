<?php
session_start();
include "conn.php";

/* check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* get user's questions */
$sql = "SELECT * FROM questions 
        WHERE user_id='$user_id' 
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard</title>
    <link rel="stylesheet" href="style.css?v=20260609">
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>

<a href="index.php">Home</a> |
<a href="ask_question.php">Ask Question</a> |
<a href="logout.php">Logout</a>

<hr>

<h3>My Questions</h3>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <h4><?php echo $row['title']; ?></h4>
    <p><?php echo $row['description']; ?></p>
</div>

<?php
    }

} else {
    echo "You have not posted any questions yet.";
}
?>

</body>
</html>