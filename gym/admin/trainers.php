<?php session_start();
include 'include/config.php';
if (strlen($_SESSION['adminid']==0)) { header('location:logout.php'); }
$stmt = $dbh->query('SELECT id,name,email,mobile,create_date FROM tbltrainer ORDER BY create_date DESC');
$trainers = $stmt->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html><head><title>Trainers</title></head><body>
<?php include 'include/header.php'; include 'include/sidebar.php'; ?>
<main class="app-content">
<h2>Trainers</h2>
<a href="add-trainer.php">Add Trainer</a>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Added</th></tr>
<?php foreach($trainers as $t): ?>
  <tr>
    <td><?php echo $t->id;?></td>
    <td><?php echo htmlspecialchars($t->name);?></td>
    <td><?php echo htmlspecialchars($t->email);?></td>
    <td><?php echo htmlspecialchars($t->mobile);?></td>
    <td><?php echo $t->create_date;?></td>
  </tr>
<?php endforeach; ?>
</table>
</main>
<?php include 'include/footer.php'; ?>
</body></html>
