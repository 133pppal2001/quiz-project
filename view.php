<?php
require_once "db.php";

$class = "Class 12"; // change if you want other class

$stmt = $pdo->prepare("SELECT id, chapter_title, LEFT(content, 200) as snippet FROM book_content WHERE class_level = ? ORDER BY id ASC");
$stmt->execute([$class]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>View <?php echo htmlspecialchars($class); ?></title></head>
<body>
  <h1>Uploaded content for <?php echo htmlspecialchars($class); ?></h1>
  <p><a href="index.html">&larr; Upload another</a></p>
  <?php if (empty($rows)): ?>
    <p>No entries found.</p>
  <?php else: ?>
    <ul>
    <?php foreach ($rows as $r): ?>
      <li>
        <strong><?php echo htmlspecialchars($r['chapter_title']); ?></strong>
        <div style="white-space:pre-wrap;"><?php echo htmlspecialchars($r['snippet']); ?>...</div>
        <p><a href="detail.php?id=<?php echo $r['id']; ?>">Read more</a></p>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>
