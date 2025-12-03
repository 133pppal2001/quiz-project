<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb", "root", "");
$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM questions WHERE id=?");
$stmt->execute([$id]);

header("Location: admin-panel.php");
?>
