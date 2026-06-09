<?php
include "conn.php";
session_start();

if (!isset($_GET['id'])) {
    die("Question ID missing!");
}

$id = $_GET['id'];

// get question
$sql = "SELECT q.*, u.username 
        FROM questions q 
        JOIN users u ON q.user_id = u.id 
        WHERE q.id='$id'";

$result = mysqli_query($conn, $sql);
$question = mysqli_fetch_assoc($result);
?>

<h2><?php echo $question['title']; ?></h2>
<p><?php echo $question['description']; ?></p>
<small>Asked by: <?php echo $question['username']; ?></small>

<hr>

<h3>Answers</h3>

<?php
$ans = mysqli_query($conn, "SELECT a.*, u.username 
                            FROM answers a 
                            JOIN users u ON a.user_id = u.id 
                            WHERE a.question_id='$id'
                            ORDER BY a.id DESC");

while ($row = mysqli_fetch_assoc($ans)) {
    echo "<p><b>".$row['username'].":</b> ".$row['answer']."</p><hr>";
}
?>

<hr>

<h3>Write Answer</h3>

<form method="POST">
    <textarea name="answer" required></textarea><br><br>
    <button type="submit" name="send">Submit Answer</button>
</form>

<?php
if (isset($_POST['send'])) {

    $user_id = $_SESSION['user_id'];
    $answer = mysqli_real_escape_string($conn, $_POST['answer']);

    $sql = "INSERT INTO answers (question_id, user_id, answer)
            VALUES ('$id', '$user_id', '$answer')";

    mysqli_query($conn, $sql);

    header("Refresh:0");
}
?>

<?php
session_start();
include "conn.php";

if (!isset($_GET['id'])) {
    die("Question ID missing");
}

$question_id = $_GET['id'];

/* =========================
   GET QUESTION
========================= */
$q = "SELECT q.*, u.username 
      FROM questions q 
      JOIN users u ON q.user_id = u.id 
      WHERE q.id='$question_id'";

$q_result = mysqli_query($conn, $q);
$question = mysqli_fetch_assoc($q_result);

/* =========================
   SUBMIT ANSWER
========================= */
if (isset($_POST['send_answer'])) {

    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Login first');</script>";
    } else {

        $user_id = $_SESSION['user_id'];
        $answer = mysqli_real_escape_string($conn, $_POST['answer']);

        $sql = "INSERT INTO answers (question_id, user_id, answer)
                VALUES ('$question_id', '$user_id', '$answer')";

        mysqli_query($conn, $sql);

        header("Location: question.php?id=$question_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question</title>
</head>
<body>

<h2><?php echo $question['title']; ?></h2>
<p><?php echo $question['description']; ?></p>
<small>Asked by: <?php echo $question['username']; ?></small>

<hr>

<h3>Answers</h3>

<?php
$a = "SELECT a.*, u.username 
      FROM answers a 
      JOIN users u ON a.user_id = u.id 
      WHERE a.question_id='$question_id'
      ORDER BY a.id DESC";

$result = mysqli_query($conn, $a);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>
                <b>".$row['username']."</b><br>
                ".$row['answer']."
              </div>";
    }

} else {
    echo "No answers yet.";
}
?>

<hr>

<h3>Write Answer</h3>

<form method="POST">
    <textarea name="answer" required></textarea><br><br>
    <button type="submit" name="send_answer">Submit Answer</button>
</form>

</body>
</html>