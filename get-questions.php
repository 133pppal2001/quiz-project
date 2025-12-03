<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb", "root", "");

$stmt = $pdo->query("SELECT * FROM questions ORDER BY RAND()");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
