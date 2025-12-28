<?php
require 'db.php';

$msg = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO students (name,email,course) VALUES (?,?,?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    ]);
    header("Location: index.php?msg=Student+added+successfully");
    exit;
}

$students = $pdo->query("SELECT * FROM students")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<style>
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #805b5bff;padding:6px}
th{background:yellowgreen}
tr:hover{background:#f2f2f2}
#msg{font-weight:bold}
</style>

</head>

<body>

<h3>Add Student</h3>
<form method="POST">
<input name="name" placeholder="Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="course" placeholder="Course" required>
<button>Add</button>
</form>

<hr>

<table>
<tr>
<th>#</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
</tr>

<?php $i = 1; foreach ($students as $s): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($s['name']) ?></td>
<td><?= htmlspecialchars($s['email']) ?></td>
<td><?= htmlspecialchars($s['course']) ?></td>
<td>
<a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
<a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<div id="msg"><?= htmlspecialchars($msg) ?></div>

<script>
if (document.getElementById('msg').innerText !== '') {
    document.getElementById('msg').scrollIntoView();
}
</script>

</body>
</html>
