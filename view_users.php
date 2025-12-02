<?php
include 'session.php';
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){
    header('Location: login.php'); exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>View Users</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Users</h2>
<p><a href="dashboard.php">Dashboard</a></p>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
<?php foreach($users as $u): ?>
<tr>
<td><?=$u['id']?></td>
<td><?=htmlspecialchars($u['name'])?></td>
<td><?=htmlspecialchars($u['email'])?></td>
<td><?=htmlspecialchars($u['role'])?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
