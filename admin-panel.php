<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb", "root", "");

$stmt = $pdo->query("SELECT * FROM questions");
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #ccc; padding: 8px; }
        a { padding: 6px 12px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px; }
        .del { background: red; }
    </style>
</head>
<body>

<h2>Quiz Admin Panel</h2>
<a href="add-question.php">➕ Add New Question</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Question</th>
    <th>Actions</th>
</tr>

<?php foreach ($questions as $q): ?>
<tr>
    <td><?= $q['id'] ?></td>
    <td><?= $q['question'] ?></td>
    <td>
        <a href="edit-question.php?id=<?= $q['id'] ?>">✏ Edit</a>
        <a class="del" href="delete-question.php?id=<?= $q['id'] ?>">🗑 Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
