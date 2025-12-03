<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb", "root", "");

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM questions WHERE id=?");
$stmt->execute([$id]);
$q = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sql = "UPDATE questions SET question=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=? WHERE id=?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['question'],
        $_POST['option_a'],
        $_POST['option_b'],
        $_POST['option_c'],
        $_POST['option_d'],
        $_POST['correct_option'],
        $id
    ]);

    header("Location: admin-panel.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
</head>
<body>

<h2>Edit Question</h2>

<form method="POST">
    <label>Question:</label><br>
    <textarea name="question" required><?= $q['question'] ?></textarea><br><br>

    <label>Option A:</label><br>
    <input type="text" name="option_a" value="<?= $q['option_a'] ?>"><br><br>

    <label>Option B:</label><br>
    <input type="text" name="option_b" value="<?= $q['option_b'] ?>"><br><br>

    <label>Option C:</label><br>
    <input type="text" name="option_c" value="<?= $q['option_c'] ?>"><br><br>

    <label>Option D:</label><br>
    <input type="text" name="option_d" value="<?= $q['option_d'] ?>"><br><br>

    <label>Correct Option:</label><br>
    <input type="text" name="correct_option" value="<?= $q['correct_option'] ?>"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
