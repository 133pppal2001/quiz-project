<?php
$pdo = new PDO("mysql:host=localhost;dbname=quizdb","root","");

// read form values
$subject = $_POST['subject'];
$question = $_POST['question'];
$a = $_POST['option_a'];
$b = $_POST['option_b'];
$c = $_POST['option_c'];
$d = $_POST['option_d'];
$ans = $_POST['answer'];

$sql = "INSERT INTO quiz_questions (subject, question, option_a, option_b, option_c, option_d, answer)
        VALUES (?,?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$subject,$question,$a,$b,$c,$d,$ans]);

echo "Question Uploaded!";
?>
