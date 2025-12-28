<?php
require 'db.php';

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$s = $stmt->fetch();
if (!$s) die("Not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);
    header("Location: index.php?msg=Student+updated+successfully");
    exit;
}
?>

<form method="POST">
<input name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
<input name="email" type="email" value="<?= htmlspecialchars($s['email']) ?>" required>
<input name="course" value="<?= htmlspecialchars($s['course']) ?>" required>
<button>Update</button>
</form>
