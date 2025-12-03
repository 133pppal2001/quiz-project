<?php
require_once "db.php";

$exam = $_GET['exam'];
$subject = $_GET['subject'];

$stmt = $pdo->prepare("SELECT * FROM quiz_questions 
                       WHERE exam=? AND subject=? 
                       ORDER BY RAND() 
                       LIMIT 10");

$stmt->execute([$exam, $subject]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
