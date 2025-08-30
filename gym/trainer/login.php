<?php
session_start();
require_once __DIR__ . '/../include/config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $dbh->prepare('SELECT id,password FROM tbltrainer WHERE email = :email LIMIT 1');
    $stmt->execute([':email'=>$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['password'] && password_verify($password, $row['password'])) {
        $_SESSION['trainer_id'] = $row['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head><title>Trainer Login</title></head>
<body>
<?php if(!empty($error)) echo '<div class="errorWrap">'.htmlspecialchars($error).'</div>'; ?>
<form method="post">
  <label>Email</label><input name="email" required>
  <label>Password</label><input name="password" type="password" required>
  <button type="submit">Login</button>
</form>
</body>
</html>
