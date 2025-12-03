<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb", "root", "");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sql = "INSERT INTO questions (question, option_a, option_b, option_c, option_d, correct_option)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['question'],
        $_POST['option_a'],
        $_POST['option_b'],
        $_POST['option_c'],
        $_POST['option_d'],
        $_POST['correct_option']
    ]);

    header("Location: admin-panel.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
</head>
<body>

<h2>Add Question</h2>

<form method="POST">
    <label>Question:</label><br>
    <textarea name="question" required></textarea><br><br>

    <label>Option A:</label><br>
    <input type="text" name="option_a" required><br><br>

    <label>Option B:</label><br>
    <input type="text" name="option_b" required><br><br>

    <label>Option C:</label><br>
    <input type="text" name="option_c" required><br><br>

    <label>Option D:</label><br>
    <input type="text" name="option_d" required><br><br>

    <label>Correct Option (A/B/C/D):</label><br>
    <input type="text" name="correct_option" required><br><br>

    <button type="submit">Add Question</button>
</form>

</body>
</html>
