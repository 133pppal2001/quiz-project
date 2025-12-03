<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "DB Connection failed"]));
}

$subject = $_GET["subject"] ?? "";

$sql = "SELECT id, question, option_a, option_b, option_c, option_d, correct_option 
        FROM questions 
        WHERE subject = ? 
        ORDER BY RAND() 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $subject);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];

while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

echo json_encode($questions);
?>
