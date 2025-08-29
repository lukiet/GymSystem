<?php session_start();
include 'include/config.php';
if (strlen($_SESSION['adminid']==0)) { header('location:logout.php'); } 
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $mobile = $_POST['mobile'] ?? '';
  $bio = $_POST['bio'] ?? '';
  $stmt = $dbh->prepare("INSERT INTO tbltrainer (name,email,mobile,bio) VALUES (:name,:email,:mobile,:bio)");
  $stmt->execute([':name'=>$name,':email'=>$email,':mobile'=>$mobile,':bio'=>$bio]);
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
  <label>Bio</label><textarea name="bio"></textarea>
  <button type="submit">Add</button>
</form>
</main>
<?php include 'include/footer.php'; ?>
</body></html>
