<?php
session_start();
include "conn.php";

/* =========================
   SUBMIT QUESTION
========================= */
if (isset($_POST['post_question'])) {

    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login first');</script>";
    } else {

        $user_id = $_SESSION['user_id'];
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);

        $sql = "INSERT INTO questions (user_id, title, description)
                VALUES ('$user_id', '$title', '$description')";

        mysqli_query($conn, $sql);

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Ajira Q&A System</title>
    <link rel="stylesheet" href="style.css?v=20260609">
</head>
<body>

<header>
    <div class="logo">Ajira Q&A</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="ask_question.php">Ask Question</a>

        <?php if(isset($_SESSION['user_id'])) { ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } ?>
    </nav>
</header>

<section class="hero">
    <h1>Welcome to Ajira Question & Answer System</h1>
    <p>Ask questions, get answers, share knowledge easily.</p>

    <!-- 🔍 SEARCH -->
    <form method="GET" action="index.php">
        <input type="text" name="search" placeholder="Search questions..." required>
        <button type="submit">Search</button>
    </form>
</section>

<!-- 🟢 ASK QUESTION FORM -->
<section class="ask-form">

<?php if(isset($_SESSION['user_id'])) { ?>

    <h2>Ask a Question</h2>

    <form method="POST">
        <input type="text" name="title" placeholder="Question title" required><br><br>

        <textarea name="description" placeholder="Describe your question..." required></textarea><br><br>

        <button type="submit" name="post_question">Submit Question</button>
    </form>

<?php } else { ?>

    <p style="color:red; text-align:center;">
        Please <a href="login.php">login</a> to ask a question.
    </p>

<?php } ?>

</section>

<section class="questions">
    <h2>Latest Questions</h2>

<?php
/* =========================
   SEARCH + FETCH QUESTIONS
========================= */

if (isset($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT questions.*, users.username 
            FROM questions 
            JOIN users ON questions.user_id = users.id 
            WHERE questions.title LIKE '%$search%' 
            ORDER BY questions.id DESC";

} else {

    $sql = "SELECT questions.*, users.username 
            FROM questions 
            JOIN users ON questions.user_id = users.id 
            ORDER BY questions.id DESC";
}

$result = mysqli_query($conn, $sql);

/* =========================
   DISPLAY QUESTIONS
========================= */
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="question-box">

    <h3>
        <a href="question.php?id=<?php echo $row['id']; ?>">
            <?php echo $row['title']; ?>
        </a>
    </h3>

    <p><?php echo $row['description']; ?></p>

    <small>Asked by: <?php echo $row['username']; ?></small>

</div>

<?php
    }

} else {
    echo "<p>No questions found.</p>";
}
?>

</section>

<footer>
    <p>© 2026 Ajira-ANANIA KEFA</p>
</footer>

</body>
</html>