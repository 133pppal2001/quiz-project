<?php
// upload-questions.php
require_once "db.php";

function respond($msg) {
    echo "<p>$msg</p>";
    echo "<p><a href='upload-questions.html'>&larr; Back to upload</a></p>";
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'single') {
    // Single question insert
    $class_level = trim($_POST['class_level'] ?? null);
    $subject     = trim($_POST['subject'] ?? '');
    $question    = trim($_POST['question'] ?? '');
    $a = trim($_POST['option_a'] ?? '');
    $b = trim($_POST['option_b'] ?? '');
    $c = trim($_POST['option_c'] ?? '');
    $d = trim($_POST['option_d'] ?? '');
    $ans = strtoupper(trim($_POST['answer'] ?? ''));

    if ($subject === '' || $question === '' || !$a || !$b || !$c || !$d || !in_array($ans, ['A','B','C','D'])) {
        respond("Missing or invalid fields. Make sure all are filled and answer is A/B/C/D.");
    }

    $stmt = $pdo->prepare("INSERT INTO quiz_questions (class_level, subject, question, option_a, option_b, option_c, option_d, answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$class_level, $subject, $question, $a, $b, $c, $d, $ans]);

    respond("Single question uploaded successfully.");

} elseif ($action === 'csv') {
    // CSV bulk upload
    if (!isset($_FILES['csvfile']) || $_FILES['csvfile']['error'] !== UPLOAD_ERR_OK) {
        respond("CSV upload failed or no file provided.");
    }

    $default_subject = trim($_POST['default_subject'] ?? '');

    $tmp = $_FILES['csvfile']['tmp_name'];
    $handle = fopen($tmp, "r");
    if ($handle === false) respond("Failed to open uploaded CSV.");

    // Read first row as header to decide whether to skip it
    $first = fgetcsv($handle);
    // If header contains "question" or "option_a" etc, we'll skip header
    $hasHeader = false;
    if ($first !== false) {
        $lower = array_map('strtolower', $first);
        if (in_array('question', $lower) || in_array('option_a', $lower) || in_array('subject', $lower)) {
            $hasHeader = true;
        } else {
            // not a header, rewind to first row data
            rewind($handle);
        }
    }

    $inserted = 0;
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO quiz_questions (class_level, subject, question, option_a, option_b, option_c, option_d, answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    while (($row = fgetcsv($handle)) !== false) {
        // Normalize row to expected columns
        // Expected order: class_level,subject,question,option_a,option_b,option_c,option_d,answer
        // If the CSV has fewer columns, skip that row
        if (count($row) < 8) {
            continue;
        }

        $class_level = trim($row[0]);
        $subj = trim($row[1]) ?: $default_subject;
        $question = trim($row[2]);
        $a = trim($row[3]);
        $b = trim($row[4]);
        $c = trim($row[5]);
        $d = trim($row[6]);
        $ans = strtoupper(trim($row[7]));

        if ($subj === '' || $question === '' || $a === '' || $b === '' || $c === '' || $d === '' || !in_array($ans, ['A','B','C','D'])) {
            // Skip invalid row silently (or you can collect errors)
            continue;
        }

        $stmt->execute([$class_level, $subj, $question, $a, $b, $c, $d, $ans]);
        $inserted++;
    }

    $pdo->commit();
    fclose($handle);

    respond("CSV upload complete. Inserted rows: $inserted");

} else {
    respond("Unknown action.");
}
