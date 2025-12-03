<?php
require "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM book_content WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['chapter_title']; ?></title>
</head>
<body>

<h1><?php echo $data['chapter_title']; ?></h1>

<pre style="white-space:pre-wrap; font-size:16px;">
<?php echo htmlspecialchars($data['content']); ?>
</pre>

<br>
<a href="view.php">Back</a>

</body>
</html>
