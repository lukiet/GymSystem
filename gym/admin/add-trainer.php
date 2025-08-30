<?php session_start();
include 'include/config.php';
if (strlen($_SESSION['adminid']==0)) { header('location:logout.php'); } 
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $mobile = trim($_POST['mobile'] ?? '');
  $bio = trim($_POST['bio'] ?? '');
  $password = $_POST['password'] ?? '';
  $hash = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
  $stmt = $dbh->prepare("INSERT INTO tbltrainer (name,email,mobile,password,bio) VALUES (:name,:email,:mobile,:password,:bio)");
  $stmt->execute([':name'=>$name,':email'=>$email,':mobile'=>$mobile,':password'=>$hash,':bio'=>$bio]);
  $msg = 'Trainer added.';
}
?>
<!DOCTYPE html>
<html><head><title>Add Trainer</title></head><body>
<?php include 'include/header.php'; include 'include/sidebar.php'; ?>
<main class="app-content"><h2>Add Trainer</h2>
<?php if($msg) echo '<div class="succWrap">'.htmlspecialchars($msg).'</div>'; ?>
<form method="post">
  <label>Name</label><input name="name" required>
  <label>Email</label><input name="email" type="email">
  <label>Mobile</label><input name="mobile">
  <label>Password</label><input name="password" type="password">
  <label>Bio</label><textarea name="bio"></textarea>
  <button type="submit">Add</button>
</form>
</main>
<?php include 'include/footer.php'; ?>
</body></html>
