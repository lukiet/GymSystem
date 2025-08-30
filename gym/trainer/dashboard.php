<?php
session_start();
require_once __DIR__ . '/../include/config.php';
if (!isset($_SESSION['trainer_id'])) header('Location: login.php');
$trainerId = $_SESSION['trainer_id'];
$stmt = $dbh->prepare('SELECT id,name,email,mobile,bio,create_date FROM tbltrainer WHERE id=:id');
$stmt->execute([':id'=>$trainerId]);
$trainer = $stmt->fetch(PDO::FETCH_OBJ);
?>
<!doctype html>
<html>
<head><title>Trainer Dashboard</title></head>
<body>
<h1>Welcome, <?php echo htmlspecialchars($trainer->name ?? 'Trainer'); ?></h1>
<p>Email: <?php echo htmlspecialchars($trainer->email ?? ''); ?></p>
<p>Mobile: <?php echo htmlspecialchars($trainer->mobile ?? ''); ?></p>
<p>Bio: <?php echo nl2br(htmlspecialchars($trainer->bio ?? '')); ?></p>
<p><a href="logout.php">Logout</a></p>
</body>
</html>
